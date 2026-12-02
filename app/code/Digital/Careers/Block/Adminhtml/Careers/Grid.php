<?php
namespace Digital\Careers\Block\Adminhtml\Careers;

/**
 * Adminhtml Careers grid
 */
class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Digital\Careers\Model\ResourceModel\Careers\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Digital\Careers\Model\ResourceModel\Careers\CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Digital\Careers\Model\ResourceModel\Careers\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Adminhtml Contactus grid
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('careersGrid');
        $this->setDefaultSort('careers_id');
        $this->setDefaultDir('DESC');
        $this->setUseAjax(true);
        $this->setSaveParametersInSession(true);
    }

    /**
     * Prepare collection
     *
     * @return \Magento\Backend\Block\Widget\Grid
     */
    protected function _prepareCollection()
    {
        $collection = $this->_collectionFactory->create();
        /* @var $collection \Digital\Careers\Model\ResourceModel\Careers\Collection */
        $this->setCollection($collection);

        return parent::_prepareCollection();
    }
    /**
     * Prepare columns
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareColumns()
    {
        $this->addColumn('careers_id', [
            'header' => __('ID'),
            'index' => 'careers_id',
        ]);
        $this->addColumn('firstname', ['header' => __('First Name'), 'index' => 'firstname']);
        $this->addColumn('lastname', ['header' => __('Last Name'), 'index' => 'lastname']);
        $this->addColumn('email', ['header' => __('Email'), 'index' => 'email']);
        $this->addColumn('phone', ['header' => __('Phone'), 'index' => 'phone']);
        $this->addColumn('position', ['header' => __('Job Position'), 'index' => 'position']);
        $this->addColumn('address', ['header' => __('Address'), 'index' => 'address']);

       /* $this->addColumn(
            'stores',
            [
                'header' => __('Store Views'),
                'index' => 'stores',
                'type' => 'store',
                'store_all' => true,
                'store_view' => true,
                'renderer' => \Digital\Contactus\Block\Adminhtml\Contactus\Grid\Column\Renderer\Store::class,
                'filter_condition_callback' => [$this, '_filterStoreCondition'],
            ]
        ); */

        
        $this->addColumn('created_at', ['header' => __('Created At'), 'index' => 'created_at']);

        $this->addColumn(
            'action',
            [
                'header' => __('View'),
                'type' => 'action',
                'getter' => 'getId',
                'actions' => [
                    [
                        'caption' => __('View'),
                        'url' => [
                            'base' => '*/*/edit',
                            'params' => ['store' => $this->getRequest()->getParam('store')],
                        ],
                        'field' => 'careers_id',
                    ],
                ],
                'sortable' => false,
                'filter' => false,
                'header_css_class' => 'col-action',
                'column_css_class' => 'col-action',
            ]
        );

        $this->addExportType($this->getUrl('careers/*/exportCsv', ['_current' => true]), __('CSV'));
        $this->addExportType($this->getUrl('careers/*/exportExcel', ['_current' => true]), __('Excel XML'));

        return parent::_prepareColumns();
    }

    /**
     * Prepare Massactions
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('careers_id');
        $this->getMassactionBlock()->setFormFieldName('careers');
        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('careers/*/massDelete'),
                'confirm' => __('Are you sure?'),
            ]
        );
        return $this;
    }

    /**
     * Filter Store Condition
     *
     * @param \Magento\Framework\Data\Collection $collection
     * @param \Magento\Backend\Block\Widget\Grid\Column $column
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    protected function _filterStoreCondition($collection, $column)
    {
        if (!$value = $column->getFilter()->getValue()) {
            return;
        }
        $this->getCollection()->addFieldToFilter('stores', ['finset' => $value]);
    }

    /**
     * Row click url
     *
     * @param \Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
        return $this->getUrl('*/*/edit', ['careers_id' => $row->getId()]);
    }

    /**
     * Get grid url
     *
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('*/*/grid', ['_current' => true]);
    }
}
