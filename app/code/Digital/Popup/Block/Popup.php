<?php
namespace Digital\Popup\Block;

use Digital\Base\Helper\Data as baseHelper;
use Digital\Popup\Block\AbstractPopup;
use Digital\Popup\Helper\Data as popupHelper;
use Digital\Popup\Model\ResourceModel\Popup\CollectionFactory as PopupCollectionFactory;
use Magento\Framework\View\Element\Template as Template;
use Magento\Framework\Stdlib\DateTime\DateTime;

class Popup extends AbstractPopup
{
    /**
     * Slider constructor.
     *
     * @param Template\Context        $context
     * @param PopupCollectionFactory  $popupCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Popuphelper             $popupHelper
     * @param array                   $data
     */

    /* @codingStandardsIgnoreStart */
    public function __construct(
        Template\Context $context,
        PopupCollectionFactory $popupCollectionFactory,
        DateTime $date,
        baseHelper $baseHelper,
        popupHelper $popupHelper,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $popupCollectionFactory,
            $date,
            $baseHelper,
            $popupHelper,
            $data
        );
    }
    /* @codingStandardsIgnoreEnd */
}
