<?php
namespace Digital\Deliverydays\Block\Adminhtml\Deliverydays;

class ExportCsv extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Digital\Deliverydays\Model\deliverydaysFactory
     */
    protected $_deliverydaysFactory;
    
    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Digital\Deliverydays\Model\deliverydaysFactory $deliverydaysFactory
     * @param \Digital\Deliverydays\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Digital\Deliverydays\Model\DeliverydaysFactory $DeliverydaysFactory,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_deliverydaysFactory = $DeliverydaysFactory;
        $this->moduleManager = $moduleManager;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('postGrid');
        $this->setDefaultSort('deliverydays_id');
        $this->setDefaultDir('DESC');
        $this->setSaveParametersInSession(true);
        $this->setUseAjax(false);
        $this->setVarNameFilter('post_filter');
    }

    /**
     *
     * @return $this
     */
    protected function _prepareCollection()
    {
        $collection = $this->_deliverydaysFactory->create()->getCollection();
        $this->setCollection($collection);

        parent::_prepareCollection();

        return $this;
    }

    /**
     *
     * @return $this
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function _prepareColumns()
    {
        $this->addColumn(
            'deliverydays_id',
            [
                'header' => __('ID'),
                'type' => 'number',
                'index' => 'deliverydays_id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
            ]
        );

        $this->addColumn(
            'name',
            [
                'header' => __('Day Name'),
                'index' => 'name',
            ]
        );
        
        $this->addColumn(
            'sortorder',
            [
                'header' => __('Sort Order'),
                'index' => 'sortorder',
            ]
        );
                              
        $this->addColumn(
            'status',
            [
                'header' => __('Status'),
                'index' => 'status',
                'type' => 'options',
                'options' => \Digital\Deliverydays\Model\Status::getOptionArray()
            ]
        );
        
        $this->addExportType($this->getUrl('deliverydays/*/exportCsv', ['_current' => true]), __('CSV'));
        $this->addExportType($this->getUrl('deliverydays/*/exportExcel', ['_current' => true]), __('Excel XML'));

        $block = $this->getLayout()->getBlock('grid.bottom.links');
        if ($block) {
            $this->setChild('grid.bottom.links', $block);
        }

        return parent::_prepareColumns();
    }
}
