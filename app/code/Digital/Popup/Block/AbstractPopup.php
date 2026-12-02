<?php
namespace Digital\Popup\Block;

use Digital\Popup\Model\ResourceModel\Popup\CollectionFactory as PopupCollectionFactory;
use Magento\Framework\View\Element\Template as Template;
use Magento\Framework\Stdlib\DateTime\DateTime;

abstract class AbstractPopup extends Template
{
    /**
     * @var PopupCollectionFactory
     */
    protected $popupCollectionFactory;

    /**
     * @var Collection
     */
    protected $popupCollection;
    protected $date;

    /**
     * AbstractSlider constructor.
     *
     * @param Template\Context        $context
     * @param PopupCollectionFactory  $popupCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Popuphelper         $popupsHelper
     * @param array                   $data
     */
    public function __construct(
        Template\Context $context,
        PopupCollectionFactory $popupCollectionFactory,
        DateTime $date,
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Popup\Helper\Data $popupHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->popupCollectionFactory = $popupCollectionFactory;
        $this->date = $date;
        $this->baseHelper = $baseHelper;
        $this->popupHelper = $popupHelper;
    }

    /**
     * Get popup collection
     *
     * @return boolean|Collection
     */
    public function getPopupCollection()
    {
        if ($this->popupCollection === null) {
            $currentDate = $this->date->gmtDate('Y-m-d');

            $popupCollection = $this->popupCollectionFactory->create();
            $popupCollection->addActiveStatusFilter();
            $popupCollection->setOrder('sort_order', 'ASC');
            $popupCollection->addFieldToFilter('start_date', ['lteq' => $currentDate]);
            $popupCollection->addFieldToFilter(
                ['end_date', 'end_date'], 
                [
                    ['gteq' => $currentDate], // End date is in the future
                    ['null' => true] // OR no end date (ongoing popup)
                ]
            );                                                                    
            $popupCollection->setPageSize(1)->setCurPage(1);

            $this->popupCollection = $popupCollection;
        }
        return $this->popupCollection;
    }

   /*
    protected function _toHtml()
    {
        if ($this->getPopupCollection() && $this->getPopupCollection()->getSize() > 0) {
            return parent::_toHtml();
        }

        return '';
    } */

    /**
     * To Html
     *
     * @return string
     */
    public function getMediaUrl()
    {
        return $this->baseHelper->getMediaPath();
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getPopupHelper()
    {
        return $this->popupHelper;
    }
}
