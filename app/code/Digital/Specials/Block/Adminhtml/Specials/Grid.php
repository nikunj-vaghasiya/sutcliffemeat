<?php
namespace Digital\Specials\Block\Adminhtml\Specials;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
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
     * @var \Digital\Specials\Model\Status
     */
    protected $_status;

    /**
     *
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
        \Digital\Specials\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_specialsFactory = $SpecialsFactory;
        $this->_status = $status;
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
        $this->setUseAjax(true);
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

        /*$this->addColumn(
            'name',
            [
                'header' => __('Specials Name'),
                'index' => 'name',
            ]
        );*/
        
        $this->addColumn(
            'name',
            [
                'header' => __('Name'),
                'index' => 'name',
            ]
        );

        $this->addColumn(
            'image',
            [
                'header' => __('Image'),
                'class' => 'xxx',
                'width' => '50px',
                'index' => 'image',
                'filter' => false,
                'sortable' => false,
                'renderer' => 'Digital\Specials\Block\Adminhtml\Specials\Helper\Renderer\Image',
            ]
        );
        
        
        $this->addColumn(
            'url',
            [
                'header' => __('URL'),
                'index' => 'url',
            ]
        );
        
        $this->addColumn(
            'sortorder',
            [
                'header' => __('Sort Order'),
                'index' => 'sortorder',
                'type' => 'number',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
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

        //$this->addExportType($this->getUrl('specials/*/exportCsv', ['_current' => true]), __('CSV'));
        //$this->addExportType($this->getUrl('specials/*/exportExcel', ['_current' => true]), __('Excel XML'));

        $block = $this->getLayout()->getBlock('grid.bottom.links');
        if ($block) {
            $this->setChild('grid.bottom.links', $block);
        }

        return parent::_prepareColumns();
    }

    /**
     *
     * @return $this
     */
    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('specials_id');
        $this->getMassactionBlock()->setFormFieldName('specials');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('specials/*/massDelete'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('specials/*/massStatus', ['_current' => true]),
                'additional' => [
                    'visibility' => [
                        'name' => 'status',
                        'type' => 'select',
                        'class' => 'required-entry',
                        'label' => __('Status'),
                        'values' => $statuses
                    ]
                ]
            ]
        );

        return $this;
    }

    /**
     *
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('specials/*/grid', ['_current' => true]);
    }

    /**
     *
     * @param \Digital\Specials\Model\specials|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
        
        return $this->getUrl(
            'specials/*/edit',
            ['specials_id' => $row->getId()]
        );
    }
}
