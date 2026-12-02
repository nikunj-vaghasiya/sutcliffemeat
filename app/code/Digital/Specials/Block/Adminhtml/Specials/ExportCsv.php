<?php
namespace Digital\Specials\Block\Adminhtml\Specials;

class ExportCsv extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Digital\Specials\Model\specialsFactory
     */
    protected $_specialsFactory;
    
    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Digital\Specials\Model\specialsFactory $specialsFactory
     * @param \Digital\Specials\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Digital\Specials\Model\SpecialsFactory $SpecialsFactory,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_specialsFactory = $SpecialsFactory;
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
        $this->setDefaultSort('specials_id');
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
        $collection = $this->_specialsFactory->create()->getCollection();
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
            'specials_id',
            [
                'header' => __('ID'),
                'type' => 'number',
                'index' => 'specials_id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
            ]
        );

        $this->addColumn(
            'name',
            [
                'header' => __('Specials Name'),
                'index' => 'name',
            ]
        );

        $this->addColumn(
            'content',
            [
                'header' => __('Description'),
                'index' => 'content',
            ]
        );
        
        $this->addColumn(
            'submitter_name',
            [
                'header' => __('Submitter Name'),
                'index' => 'submitter_name',
            ]
        );
        
        $this->addColumn(
            'submitter_place',
            [
                'header' => __('Specials Place'),
                'index' => 'submitter_place',
            ]
        );
        
        $this->addColumn(
            'sortorder',
            [
                'header' => __('Sortorder'),
                'index' => 'sortorder',
            ]
        );
                              
        $this->addColumn(
            'status',
            [
                'header' => __('Status'),
                'index' => 'status',
                'type' => 'options',
                'options' => \Digital\Specials\Model\Status::getOptionArray()
            ]
        );
        
        $this->addExportType($this->getUrl('specials/*/exportCsv', ['_current' => true]), __('CSV'));
        $this->addExportType($this->getUrl('specials/*/exportExcel', ['_current' => true]), __('Excel XML'));

        $block = $this->getLayout()->getBlock('grid.bottom.links');
        if ($block) {
            $this->setChild('grid.bottom.links', $block);
        }

        return parent::_prepareColumns();
    }
}
