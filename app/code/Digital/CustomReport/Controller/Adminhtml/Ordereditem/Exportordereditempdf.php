<?php
namespace Digital\CustomReport\Controller\Adminhtml\Ordereditem;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Sales\Model\OrderFactory;
use Magento\Framework\ObjectManagerInterface;
use Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory as AddressCollectionFactory;
use Magento\Backend\Model\UrlInterface;

class Exportordereditempdf extends \Magento\Backend\App\Action
{
    protected $fileFactory;
    protected $timezoneInterface;
    protected $objectManager;
    protected $addressCollectionFactory;
    protected $backendUrl;

    public function __construct(
        Context $context,
        FileFactory $fileFactory,
        TimezoneInterface $timezoneInterface,
        ObjectManagerInterface $objectManager,
        AddressCollectionFactory $addressCollectionFactory,
        UrlInterface $backendUrl
    ) {
        parent::__construct($context);
        $this->fileFactory = $fileFactory;
        $this->timezoneInterface = $timezoneInterface;
        $this->objectManager = $objectManager;
        $this->addressCollectionFactory = $addressCollectionFactory;
        $this->backendUrl = $backendUrl;
    }

    public function execute()
    {
        $post = $this->getRequest()->getParams();

        if (!$post) {
            $this->messageManager->addErrorMessage(__('No data provided.'));
            return $this->_redirect('*/*/');
        }

        $dateFromInput = trim($post['date_from'] ?? '');
        $dateToInput = trim($post['date_to'] ?? '');
        $postcode = trim($post['postcode'] ?? '');
        $singleShippingInput = trim($post['shipping_description_date'] ?? '');
        $block = $this->_view->getLayout()->createBlock(\Digital\CustomReport\Block\Orders::class);
        $orderCollection = $block->getOrderCollection()
            ->addFieldToFilter('status', ['nin' => ['canceled','pending_payment','closed','complete']]);

        if ($postcode) {
            $addressCollection = $this->addressCollectionFactory->create()
                ->addFieldToFilter('address_type', 'shipping')
                ->addFieldToFilter('postcode', ['like' => '%' . $postcode . '%']);
            $orderIds = $addressCollection->getColumnValues('parent_id');
            if ($orderIds) {
                $orderCollection->addFieldToFilter('entity_id', ['in' => $orderIds]);
            } else {
                $orderCollection->addFieldToFilter('entity_id', ['eq' => 0]);
            }
        }

        $formattedFilterDate = '';
        $fromDateObj = null;
        $toDateObj = null;
        $singleShipDateObj = null;

        // SAME FORMAT AS GRID: d/m/Y INPUT
        if (!empty($dateFromInput)) {
            $d = \DateTime::createFromFormat('d/m/Y', $dateFromInput);
            if ($d) {
                $fromDateObj = (clone $d)->setTime(0, 0, 0);
            }
        }

        if (!empty($dateToInput)) {
            $d = \DateTime::createFromFormat('d/m/Y', $dateToInput);
            if ($d) {
                $toDateObj = (clone $d)->setTime(23, 59, 59);
            }
        }

        if (!empty($singleShippingInput)) {
            $d = \DateTime::createFromFormat('d/m/Y', $singleShippingInput);
            if ($d) {
                $singleShipDateObj = (clone $d)->setTime(0, 0, 0);

                // REQUIRED for Delivery Date print in PDF
                $formattedFilterDate = $d->format('d-m-Y');
            }
        }


        if ($singleShipDateObj || $fromDateObj || $toDateObj) {
            $matchingOrderIds = [];

            $checkCollection = clone $orderCollection;
            $checkCollection->clear();

            foreach ($checkCollection as $orderModel) {
                $desc = $orderModel->getShippingDescription() ?? '';

                if (!preg_match('/\b(\d{2}-\d{2}-\d{4})\b/', $desc, $m)) {
                    continue;
                }

                $shipDescStr = $m[1]; // dd-mm-yyyy
                $shipDescDt = \DateTime::createFromFormat('d-m-Y', $shipDescStr);
                if (!$shipDescDt) continue;

                $shipStart = (clone $shipDescDt)->setTime(0,0,0);
                $shipEnd   = (clone $shipDescDt)->setTime(23,59,59);

                $matchExact = true;
                if ($singleShipDateObj) {
                    $matchExact = ($shipDescDt->format('Y-m-d') === $singleShipDateObj->format('Y-m-d'));
                }

                $matchRange = true;
                if ($fromDateObj && ($shipEnd < $fromDateObj)) $matchRange = false;
                if ($toDateObj && ($shipStart > $toDateObj)) $matchRange = false;

                if ($matchExact && $matchRange) {
                    $matchingOrderIds[] = $orderModel->getId();
                }
            }

            if (!empty($matchingOrderIds)) {
                $orderCollection->addFieldToFilter('entity_id', ['in' => $matchingOrderIds]);
            } else {
                $orderCollection->addFieldToFilter('entity_id', ['in' => [-1]]);
            }
        }


        $orderCollection->setOrder('created_at', 'desc');

        $groupedData = [];
        $orderIds = [];
        $categoryCollectionFactory = $this->objectManager->get(\Magento\Catalog\Model\ResourceModel\Category\CollectionFactory::class);
        $productRepository = $this->objectManager->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);

        $productUrls = [];

        foreach ($orderCollection as $order) {
            $orderIds[] = $order->getIncrementId();
            foreach ($order->getAllItems() as $item) {
                if (in_array($item->getProductType(), ['configurable', 'bundle']) && !$item->getParentItemId()) {
                    continue;
                }

                $product = $item->getProduct();
                if (!$product || !$product->getId()) {
                    try {
                        $product = $productRepository->get($item->getSku());
                    } catch (\Exception $e) {
                        continue;
                    }
                }

                $categoryIds = $product->getCategoryIds();
                $mainCategory = 'Uncategorized';
                $subCategory = '';

                if (!empty($categoryIds)) {
                    $categoryCollection = $categoryCollectionFactory->create()
                        ->addAttributeToSelect('name')
                        ->addFieldToFilter('entity_id', ['in' => $categoryIds]);

                    foreach ($categoryCollection as $cat) {
                        if ($cat->getLevel() == 2) {
                            $mainCategory = $cat->getName();
                        } elseif ($cat->getLevel() == 3) {
                            $subCategory = $cat->getName();
                        }
                    }
                }

                $qty = $item->getQtyToInvoice() ? $item->getQtyToInvoice() : round($item->getQtyOrdered());
                $weight = $product->getWeight() ?: 0;
                $key = $item->getSku() . '|' . $item->getName();

                if (!isset($groupedData[$mainCategory][$subCategory][$key])) {
                    $groupedData[$mainCategory][$subCategory][$key] = [
                        'sku' => $item->getSku(),
                        'name' => $item->getName(),
                        'qty' => 0,
                        'weight' => $weight,
                    ];
                }

                $groupedData[$mainCategory][$subCategory][$key]['qty'] += $qty;

                if (!isset($productUrls[$item->getSku()])) {
                    $url = '';

                    try {
                        $productType = $product->getTypeId();
                        $parentIds = [];

                        if ($productType === 'simple') {
                            $configurable = $this->objectManager->get(\Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable::class);
                            $parentIds = $configurable->getParentIdsByChild($product->getId());

                            if (empty($parentIds)) {
                                $bundle = $this->objectManager->get(\Magento\Bundle\Model\ResourceModel\Selection::class);
                                $parentIds = $bundle->getParentIdsByChild($product->getId());
                            }

                            if (!empty($parentIds)) {
                                $parentProduct = $productRepository->getById($parentIds[0]);
                                if ($parentProduct->getVisibility() > 1 && $parentProduct->getStatus() == \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED) {
                                    $url = $parentProduct->getProductUrl();
                                }
                            }
                        }

                        if (empty($url) && $product->getVisibility() > 1 && $product->getStatus() == \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED) {
                            $url = $product->getProductUrl();
                        }

                    } catch (\Exception $e) {
                        $url = '';
                    }

                    $productUrls[$item->getSku()] = $url;
                }
            }
        }

        $html = '<h1>Sutcliffe Meats</h1>';
        $html .= '<p><strong>List of items needed to process ' . count($orderIds) . ' orders.</strong></p>';

        $orderLinks = [];
        foreach ($orderIds as $incrementId) {
            try {
                $order = $this->objectManager->create(\Magento\Sales\Model\Order::class)->loadByIncrementId($incrementId);
                if ($order->getId()) {
                    $adminUrl = $this->backendUrl->getUrl('sales/order/view', ['order_id' => $order->getId()]);
                    $orderLinks[] = '<a href="' . $adminUrl . '" style="color: #000000; text-decoration: none;">#' . $incrementId . '</a>';
                }
            } catch (\Exception $e) {
                $orderLinks[] = '#' . $incrementId;
            }
        }

        $html .= '<p><strong>Orders:</strong> ' . implode(', ', $orderLinks) . '</p>';
        $html .= '<p><strong>Printed on:</strong> ' . $this->timezoneInterface->date()->format('F d, Y \a\t h:i a');

        // if ($formattedFilterDate) {
        //     $deliveryDate = \DateTime::createFromFormat('d-m-Y', $formattedFilterDate);
        //     if ($deliveryDate) {
        //         $html .= ', <strong>Delivery Date:</strong> ' . $deliveryDate->format('F d, Y');
        //     }
        // }

        $from = $this->getRequest()->getParam('date_from');
        $to   = $this->getRequest()->getParam('date_to');

        // $html = '';

        $from = $this->getRequest()->getParam('date_from');
        $to   = $this->getRequest()->getParam('date_to');

        if (!empty($from) && !empty($to)) {

            $fromObj = \DateTime::createFromFormat('d/m/Y', $from);
            $toObj   = \DateTime::createFromFormat('d/m/Y', $to);

            if ($fromObj && $toObj) {
                $html .= ', <strong>Delivery Date:</strong> '
                    . $fromObj->format('F d, Y')
                    . ' to '
                    . $toObj->format('F d, Y');
            }
        }


        $html .= '</p><br>';
        $html .= '<table cellpadding="6" cellspacing="0" width="100%" style="border-collapse: separate; border-spacing: 0px;">
        <thead>
            <tr>
                <th style="width:15%; background-color:#000000; color:#ffffff; font-weight:bold; border-top: 1px solid #d6d6d6; border-bottom: 1px solid #d6d6d6; border-left: 1px solid #d6d6d6; border-right: 1px solid #d6d6d6;">SKU</th>
                <th style="width:50%; background-color:#000000; color:#ffffff; font-weight:bold; border-top: 1px solid #d6d6d6; border-bottom: 1px solid #d6d6d6; border-left: 1px solid #d6d6d6; border-right: 1px solid #d6d6d6;">Product</th>
                <th style="width:15%; background-color:#000000; color:#ffffff; font-weight:bold; border-top: 1px solid #d6d6d6; border-bottom: 1px solid #d6d6d6; border-left: 1px solid #d6d6d6; border-right: 1px solid #d6d6d6;">Quantity</th>
                <th style="width:20%; background-color:#000000; color:#ffffff; font-weight:bold; border-top: 1px solid #d6d6d6; border-bottom: 1px solid #d6d6d6; border-left: 1px solid #d6d6d6; border-right: 1px solid #d6d6d6;">Total Weight (kg)</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($groupedData as $mainCat => $subCategories) {
            foreach ($subCategories as $subCat => $items) {
                $mainCatUrl = $this->getCategoryUrlByName($mainCat);
                $subCatUrl = $subCat ? $this->getCategoryUrlByName($subCat) : '';

                $categoryLabel = $mainCat;
                if ($mainCatUrl) {
                    $categoryLabel = '<a href="' . $mainCatUrl . '" style="color: #000000; text-decoration: none;">' . $mainCat . '</a>';
                }

                if (!empty($subCat)) {
                    if ($subCatUrl) {
                        $categoryLabel .= ' > <a href="' . $subCatUrl . '" style="color: #000000; text-decoration: none;">' . $subCat . '</a>';
                    } else {
                        $categoryLabel .= ' > ' . $subCat;
                    }
                }

                $html .= '<tr>
                    <td colspan="4" style="background-color:#d6d6d6; font-weight:bold; padding: 8px;">
                        ' . $categoryLabel . '
                    </td>
                </tr>';

                foreach ($items as $item) {
                    $totalWeight = (float) $item['qty'] * (float) $item['weight'];
                    $weightDisplay = $totalWeight > 0 ? number_format($totalWeight, 2) : '0';

                    $productLink = !empty($productUrls[$item['sku']])
                        ? '<a href="' . $productUrls[$item['sku']] . '" style="color: #000000; text-decoration: none;">' . $item['name'] . '</a>'
                        : $item['name'];

                    $html .= '<tr>
                        <td style="width:15%; border: 1px solid #d6d6d6;">' . $item['sku'] . '</td>
                        <td style="width:50%; border: 1px solid #d6d6d6;">' . $productLink . '</td>
                        <td style="width:15%; text-align:center; border: 1px solid #d6d6d6;">' . $item['qty'] . '</td>
                        <td style="width:20%; text-align:center; border: 1px solid #d6d6d6;">' . $weightDisplay . '</td>
                    </tr>';
                }
            }
        }

        $html .= '</tbody></table>';

        if (empty($groupedData)) {
            $html .= '<p>No items found.</p>';
        }

        $pdf = new \Mpdf\Mpdf(['format' => 'A4']);
        $pdf->WriteHTML($html);
        $pdfOutput = $pdf->Output('', 'S');

        $fileName = 'ordered_items_report_' . date('Ymd_His') . '.pdf';

        return $this->fileFactory->create(
            $fileName,
            $pdfOutput,
            \Magento\Framework\App\Filesystem\DirectoryList::VAR_DIR,
            'application/pdf'
        );
    }
    private function getCategoryUrlByName($categoryName)
    {
        try {
            $categoryCollection = $this->objectManager->create(\Magento\Catalog\Model\ResourceModel\Category\Collection::class);
            $category = $categoryCollection->addAttributeToSelect('name')
                ->addAttributeToSelect('url_key')
                ->addAttributeToSelect('url_path')
                ->addAttributeToFilter('name', $categoryName)
                ->getFirstItem();

            if ($category && $category->getId()) {
                return $category->getUrl();
            }
        } catch (\Exception $e) {
            return '';
        }
        return '';
    }
}
