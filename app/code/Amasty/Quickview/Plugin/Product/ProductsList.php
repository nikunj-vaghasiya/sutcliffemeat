<?php
/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Quick View for Magento 2
 */

namespace Amasty\Quickview\Plugin\Product;

class ProductsList extends \Amasty\Quickview\Plugin\AbstractQuickView
{
    /**
     * @param \Magento\CatalogWidget\Block\Product\ProductsList $subject
     * @param string $result
     *
     * @return string
     */
    public function afterToHtml(
        \Magento\CatalogWidget\Block\Product\ProductsList $subject,
        $result
    ) {
        $this->addQuickViewBlock($result, 'widget');

        return  $result;
    }
}
