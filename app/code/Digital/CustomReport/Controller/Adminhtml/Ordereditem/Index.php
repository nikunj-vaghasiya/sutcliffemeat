<?php
namespace Digital\CustomReport\Controller\Adminhtml\Ordereditem;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Backend\App\Action
{
    protected $resultPageFactory;
    protected $resultJsonFactory;
    protected $objectManager;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        \Magento\Framework\ObjectManagerInterface $objectmanager,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->objectManager = $objectmanager;
    }

    public function execute()
    {
        $post = $this->getRequest()->getPostValue();

        // Render page if no POST
        if (!$post) {
            $resultPage = $this->resultPageFactory->create();
            $resultPage->setActiveMenu('Digital_CustomReport::ordereditem');
            $resultPage->addBreadcrumb(__('Digital'), __('Digital'));
            $resultPage->addBreadcrumb(__('Pick List'), __('Pick List'));
            $resultPage->getConfig()->getTitle()->prepend(__('Pick List'));
            return $resultPage;
        }

        // AJAX request
        $resultJson = $this->resultJsonFactory->create();
        $layout = $this->_view->getLayout();
        $blockObj = $layout->createBlock(\Digital\CustomReport\Block\Orders::class);

        // Inputs (expecting d/m/Y for front-end)
        $dateFromInput = trim($post['date_from'] ?? '');
        $dateToInput = trim($post['date_to'] ?? '');
        $postcode = trim($post['postcode'] ?? '');
        $singleShippingInput = trim($post['shipping_description_date'] ?? '');

        // Build base orders collection (no created_at filtering here — shipping-date range will be applied below)
        $orders = $blockObj->getOrderCollection()
            ->addFieldToFilter('status', ['nin' => ['canceled','pending_payment','closed','complete']]);

        // Postcode filter (unchanged)
        if ($postcode) {
            $shippingAddressCollection = $this->objectManager
                ->create(\Magento\Sales\Model\ResourceModel\Order\Address\Collection::class)
                ->addFieldToFilter('address_type', 'shipping')
                ->addFieldToFilter('postcode', ['like' => "%{$postcode}%"]);

            $orderIds = $shippingAddressCollection->getColumnValues('parent_id');
            if (!empty($orderIds)) {
                $orders->addFieldToFilter('entity_id', ['in' => $orderIds]);
            } else {
                // no results safe
                $orders->addFieldToFilter('entity_id', ['in' => [-1]]);
            }
        }

        /**
         * SHIPPING DESCRIPTION DATE LOGIC
         * - shipping description contains a date in format d-m-Y (e.g. 05-12-2025)
         * - front-end inputs are in d/m/Y (e.g. 05/12/2025)
         * - we'll parse inputs into DateTime objects and compare using timestamps for correct chronological checks
         */

        // Prepare date objects (null if not provided or invalid)
        $fromDateObj = null;
        $toDateObj = null;
        $singleShipDateObj = null;

        if ($dateFromInput) {
            $d = \DateTime::createFromFormat('d/m/Y', $dateFromInput);
            if ($d) {
                // start of day
                $fromDateObj = (clone $d)->setTime(0, 0, 0);
            }
        }
        if ($dateToInput) {
            $d = \DateTime::createFromFormat('d/m/Y', $dateToInput);
            if ($d) {
                // end of day
                $toDateObj = (clone $d)->setTime(23, 59, 59);
            }
        }
        if ($singleShippingInput) {
            $d = \DateTime::createFromFormat('d/m/Y', $singleShippingInput);
            if ($d) {
                $singleShipDateObj = (clone $d)->setTime(0, 0, 0);
            }
        }

        // If any shipping-related filter provided, scan shipping description dates and build matching entity IDs
        if ($singleShipDateObj || $fromDateObj || $toDateObj) {
            $matchingOrderIds = [];

            // safe clone + clear loaded data so we can iterate without reusing loaded collection state
            $checkCollection = clone $orders;
            $checkCollection->clear();

            foreach ($checkCollection as $orderModel) {
                $desc = $orderModel->getShippingDescription() ?? '';

                // match first occurrence of dd-mm-YYYY
                if (!preg_match('/\b(\d{2}-\d{2}-\d{4})\b/', $desc, $m)) {
                    continue;
                }

                $shipDescStr = $m[1]; // e.g. 05-12-2025
                $shipDescDt = \DateTime::createFromFormat('d-m-Y', $shipDescStr);
                if (!$shipDescDt) {
                    continue;
                }

                // Build start/end of that shipping date for safe comparisons
                $shipStart = (clone $shipDescDt)->setTime(0, 0, 0);
                $shipEnd   = (clone $shipDescDt)->setTime(23, 59, 59);

                // Exact match check (if single shipping date provided)
                $matchExact = true;
                if ($singleShipDateObj) {
                    $matchExact = ($shipDescDt->format('Y-m-d') === $singleShipDateObj->format('Y-m-d'));
                }

                // Range check (if from/to provided)
                $matchRange = true;
                if ($fromDateObj && ($shipEnd < $fromDateObj)) {
                    $matchRange = false;
                }
                if ($toDateObj && ($shipStart > $toDateObj)) {
                    $matchRange = false;
                }

                if ($matchExact && $matchRange) {
                    $matchingOrderIds[] = $orderModel->getId();
                }
            }

            if (!empty($matchingOrderIds)) {
                $orders->addFieldToFilter('entity_id', ['in' => $matchingOrderIds]);
            } else {
                // ensure no results if none matched
                $orders->addFieldToFilter('entity_id', ['in' => [-1]]);
            }
        }

        // Final ordering
        $orders->setOrder('created_at', 'desc');

        // If no orders — return early
        if (!$orders->getSize()) {
            return $resultJson->setData([
                'reportdata' => '<tr><td colspan="13">We could not find any records.</td></tr>',
                'success' => true
            ]);
        }

        // Build flat item list and aggregate by SKU
        $flatItems = [];
        foreach ($orders as $orderRow) {
            $order = $this->objectManager->create(\Magento\Sales\Model\Order::class)->load($orderRow->getId());
            foreach ($order->getAllVisibleItems() as $item) {
                $sku = $item->getSku();
                $name = $item->getName();

                $qty = $item->getQtyToInvoice() ?: $item->getQtyOrdered();
                $qty = (float)$qty;

                // defensive weight retrieval
                $weight = 0;
                try {
                    $product = $item->getProduct();
                    $weight = ($product && is_numeric($product->getWeight())) ? (float)$product->getWeight() : 0;
                } catch (\Throwable $e) {
                    $weight = 0;
                }

                $flatItems[] = [$name, $qty, $sku, $weight];
            }
        }

        if (empty($flatItems)) {
            return $resultJson->setData([
                'reportdata' => '<tr><td colspan="13">No records found.</td></tr>',
                'success' => true
            ]);
        }

        usort($flatItems, function ($a, $b) {
            return strnatcasecmp($a[2], $b[2]);
        });

        $grouped = [];
        foreach ($flatItems as $it) {
            [$name, $qty, $sku, $weight] = $it;
            if (!isset($grouped[$sku])) {
                $grouped[$sku] = ['name' => $name, 'qty' => 0, 'weight' => $weight];
            }
            $grouped[$sku]['qty'] += $qty;
        }

        // Build HTML
        $output = '';
        foreach ($grouped as $sku => $row) {
            $totalWeight = $row['qty'] * $row['weight'];
            $totalWeightFormatted = $totalWeight > 0 ? number_format($totalWeight, 2) . " kg" : '-';

            $output .= "<tr>
                <td>{$sku}</td>
                <td>{$row['name']}</td>
                <td>{$row['qty']}</td>
                <td>{$totalWeightFormatted}</td>
            </tr>";
        }

        return $resultJson->setData([
            'reportdata' => $output,
            'success' => true
        ]);
    }
}
