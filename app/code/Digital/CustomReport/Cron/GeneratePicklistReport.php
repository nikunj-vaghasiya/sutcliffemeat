<?php
namespace Digital\CustomReport\Cron;

use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory as AddressCollectionFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\ObjectManagerInterface;
use Magento\Backend\Model\UrlInterface;

class GeneratePicklistReport
{
    protected $fileFactory;
    protected $timezoneInterface;
    protected $orderCollectionFactory;
    protected $addressCollectionFactory;
    protected $filesystem;
    protected $date;
    protected $objectManager;
    protected $backendUrl;

    public function __construct(
        FileFactory $fileFactory,
        TimezoneInterface $timezoneInterface,
        OrderCollectionFactory $orderCollectionFactory,
        AddressCollectionFactory $addressCollectionFactory,
        Filesystem $filesystem,
        DateTime $date,
        ObjectManagerInterface $objectManager,
        UrlInterface $backendUrl
    ) {
        $this->fileFactory = $fileFactory;
        $this->timezoneInterface = $timezoneInterface;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->addressCollectionFactory = $addressCollectionFactory;
        $this->filesystem = $filesystem;
        $this->date = $date;
        $this->objectManager = $objectManager;
        $this->backendUrl = $backendUrl;
    }

    public function execute()
    {
        $deliveryDate = new \DateTime('tomorrow', new \DateTimeZone($this->timezoneInterface->getConfigTimezone()));
        $formattedDeliveryDate = $deliveryDate->format('d-m-Y');

        $orderCollection = $this->orderCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', ['nin' => ['canceled', 'pending_payment','closed','complete']])
            ->addFieldToFilter('shipping_description', ['like' => '%' . $formattedDeliveryDate . '%']);


        if (!$orderCollection->getSize()) {
            return true;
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
                if (in_array($item->getProductType(), ['configurable', 'bundle', 'downloadable']) && !$item->getParentItemId()) {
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

        if ($formattedDeliveryDate) {
            $deliveryDate = \DateTime::createFromFormat('d-m-Y', $formattedDeliveryDate);
            if ($deliveryDate) {
                $html .= ', <strong>Delivery Date:</strong> ' . $deliveryDate->format('F d, Y');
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

                // Render item rows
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

        $pdf = new \Mpdf\Mpdf();
        $pdf->WriteHTML($html);

        // $today = date('d-m-Y');
        $dateobj = new \DateTime('tomorrow', new \DateTimeZone($this->timezoneInterface->getConfigTimezone()));
        $tommorow = $dateobj->format('d-m-Y');

        // $fileName = 'picklist_' . $tommorow . '_' . date('H-i-s') . '.pdf';
        $fileName = 'picklist_' . $tommorow . '.pdf';
        
        $directory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $reportsDirectory = $directory->getAbsolutePath('reports/'.$tommorow.'/');

        
        if (!$directory->isDirectory($reportsDirectory)) {
            $directory->create($reportsDirectory);
        }

        $filePath = $reportsDirectory . $fileName;
        $pdf->Output($filePath, \Mpdf\Output\Destination::FILE);

        return true;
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
