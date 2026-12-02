<?php
namespace Digital\CustomReport\Block\Adminhtml;

use Magento\Framework\View\Element\Template;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\UrlInterface;
use Mpdf\Mpdf;

class LabelGenerator extends Template
{
    protected $orderRepository;
    protected $productCollectionFactory;
    protected $urlBuilder;

    public function __construct(
        Template\Context $context,
        OrderRepositoryInterface $orderRepository,
        ProductCollectionFactory $productCollectionFactory,
        UrlInterface $urlBuilder,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->orderRepository = $orderRepository;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->urlBuilder = $urlBuilder;
    }

    public function generateLabels($orderId, Mpdf $mpdf): bool
    {
        try {
            $order = $this->orderRepository->get($orderId);
            $orderIncrementId = $order->getIncrementId();
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return false;
        }

        // $items = array_filter($order->getAllItems(), function ($item) {
        //     return $item->getParentItemId() !== null || !in_array($item->getProductType(), ['bundle', 'configurable']);
        // });


        $items = [];
        foreach ($order->getAllItems() as $item) {
            if (in_array($item->getProductType(), ['configurable', 'bundle']) && !$item->getParentItemId()) {
                continue; // Skip parent configurable or bundle products
            }
            $items[] = $item;
        }


        // echo "<pre>ITEMS:\n";
        // foreach ($items as $item) {
        //     echo "SKU: " . $item->getSku() . ", Name: " . $item->getName() . ", Type: " . $item->getProductType() . ", ParentID: " . $item->getParentItemId() . "\n";
        // }
        // die;


        // $skus = [];
        // foreach ($items as $item) {
        //     $skus[] = $item->getSku();
        // }

        $skus = array_unique(array_map(function ($item) {
            return $item->getSku();
        }, $items));


        $productCollection = $this->productCollectionFactory->create()
            ->addAttributeToSelect(['label', 'name', 'sku', 'no_of_days', 'storage', 'ingredients', 'label_image'])
            ->addFieldToFilter('sku', ['in' => $skus]);

        $productsBySku = [];
        foreach ($productCollection as $product) {
            $productsBySku[$product->getSku()] = $product;
        }
        // $logoUrl = $this->getViewFileUrl('Digital_CustomReport::images/logo.png');
        // $logoPath = BP . '/app/code/Digital/CustomReport/view/adminhtml/web/images/logo.png';
        // $logoUrl = 'file://' . realpath($logoPath);
        $logoUrl = $this->urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA]) . 'custom_report/logo.png';
        // echo $logoUrl;die;


        $headerHtml = '
            <div style="text-align: center;">
                <img src="' . $logoUrl . '"/>
            </div>
            <div style="text-align: center; position: absolute; top: 0; width: 100%; font-weight: bold; font-size: 6pt;margin-top:35px;">
            <strong>#' . $orderIncrementId . '</strong>
            </div>
        ';
        $footerHtml = '
        <div style="text-align: center; position: absolute; bottom: 5mm; width: 100%; font-size: 6pt;">
                34 Amax Ave, Girraween NSW 2145
            </div>
        ';

        // $items = $order->getAllVisibleItems();
        $lastItem = end($items);

        foreach ($items as $item) {
            $product = $productsBySku[$item->getSku()] ?? null;
            if (!$product || !$product->getData('label')) {
                continue;
            }

            $productName = $product->getName();
            $ingredients = strip_tags((string)$product->getData('ingredients'));
            $storage = $product->getData('storage');
            $numberOfDays = $product->getData('no_of_days');
            $qty = (int)$item->getQtyOrdered();

            $imageUrl = $product->getData('label_image') ?
                $this->urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA]) . 'catalog/product' . $product->getData('label_image') :
                '';

            $ingredientsHtml = '';
            if (!empty($ingredients)) {
                $ingredients = strip_tags($ingredients); 
                if (mb_strlen($ingredients) > 600) {
                    $truncated = mb_substr($ingredients, 0, 600);
                    $lastSpace = mb_strrpos($truncated, ' ');
                    if ($lastSpace !== false) {
                        $truncated = mb_substr($truncated, 0, $lastSpace);
                    }
                    $ingredients = $truncated . '...';
                }

                $ingredientsHtml = '
                <div style="margin-top: 1mm; font-size: 5.5pt; line-height: 1.4;">
                    <strong>Ingredients:</strong> ' . nl2br(htmlspecialchars($ingredients)) . '
                </div>';
            }


            $shippingDescription = $order->getShippingDescription();
            preg_match('/(\d{2}-\d{2}-\d{4})/', $shippingDescription, $matches);
            $shippingDate = isset($matches[1]) ? $matches[1] : null;

            $bestBefore = '';
            if ($shippingDate && $numberOfDays) {
                $shippingDateObj = \DateTime::createFromFormat('d-m-Y', $shippingDate);
                if ($shippingDateObj) {
                    $shippingDateObj->modify("+$numberOfDays days");
                    $bestBefore = $shippingDateObj->format('d-m-y');
                }
            }

            $bestBeforeHtml = '';
            if (!empty($bestBefore)) {
                $bestBeforeHtml = '
                <div style="margin-top: 3mm; font-size: 6pt; text-align: center;">
                    <strong>Best Before</strong><br>
                    ' . $bestBefore . '<br>
                    <div style="margin-top: 1mm;">' . htmlspecialchars($storage) . '</div>
                </div>';
            }
            if($imageUrl) {
                $imagehtml = '<div style="text-align: center;margin-top: 5px;">
                            <img src="' . $imageUrl . '" style="max-width: 40mm; max-height: 30mm;"/>
                        </div>';
            } else {
                $imagehtml = '';
            }

            for ($i = 1; $i <= $qty; $i++) {
                $mpdf->AddPage();
                $mpdf->WriteHTML($headerHtml);
                $mpdf->WriteHTML($this->generateLabelHtml($productName, $ingredientsHtml, $imagehtml, $bestBeforeHtml, $footerHtml));
                // $labelHtml = '
                //     <div style="width: 100mm; height: 60mm; font-family: sans-serif; font-size: 8pt; padding: 5mm; box-sizing: border-box; border: 1px solid #000; position: relative;">
                //         <div style="text-align: center; font-size: 8pt; font-weight: bold; margin-top: 6mm;">
                //             <h2 style="margin: 0; font-size: 8pt;">' . htmlspecialchars($productName) . '</h2>
                //         </div>
                //         ' . $ingredientsHtml . '
                //         ' . $imagehtml . '
                //         ' . $bestBeforeHtml . '
                //         ' . $footerHtml . '
                //     </div>';
                // echo $headerHtml;
                // echo $labelHtml;die;
                // $mpdf->WriteHTML($headerHtml);
                // $mpdf->WriteHTML($labelHtml);

                // if ($i < $qty) {
                //     $mpdf->AddPage();
                // }
                $labelsGenerated = true;
            }

            if ($item !== $lastItem) {
                // $mpdf->AddPage(); 
            }
        }

        return $labelsGenerated;
    }
    protected function generateLabelHtml($productName, $ingredientsHtml, $imagehtml, $bestBeforeHtml, $footerHtml)
    {
        return '
            <div style="width: 100mm; height: 60mm; font-family: sans-serif; font-size: 8pt; padding: 5mm; position: relative;">
                <div style="text-align: center; font-size: 8pt; font-weight: bold; margin-top: 2mm;">
                    <h2 style="margin: 0; font-size: 8pt;">' . htmlspecialchars($productName) . '</h2>
                </div>
                ' . $ingredientsHtml . '
                ' . $imagehtml . '
                ' . $bestBeforeHtml . '
                ' . $footerHtml . '
            </div>';
    }
}
