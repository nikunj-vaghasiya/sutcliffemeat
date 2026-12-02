<?php
/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Quick View for Magento 2
 */

namespace Amasty\Quickview\Plugin\Product\Category;

class View extends \Amasty\Quickview\Plugin\AbstractQuickView
{
    /**
     * @param \Magento\Catalog\Block\Product\ListProduct $subject
     * @param string $result
     *
     * @return string
     */
    public function afterToHtml(
        \Magento\Catalog\Block\Product\ListProduct $subject,
        $result
    ) {
        $this->addQuickViewBlock($result);

        return  $result;
    }
}
