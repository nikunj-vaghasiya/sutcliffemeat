<?php
namespace Digital\Feedback\Block\Adminhtml\Feedback;

/**
 * Adminhtml Feedback grid
 */
class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Digital\Feedback\Model\ResourceModel\Feedback\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Digital\Feedback\Model\ResourceModel\Feedback\CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Digital\Feedback\Model\ResourceModel\Feedback\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Adminhtml Feedback grid
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('feedbackGrid');
        $this->setDefaultSort('feedback_id');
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
        /* @var $collection \Digital\Feedback\Model\ResourceModel\Feedback\Collection */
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
        $this->addColumn('feedback_id', [
            'header' => __('ID'),
            'index' => 'feedback_id',
        ]);
        $this->addColumn('firstname', ['header' => __('Name'), 'index' => 'firstname']);
        $this->addColumn('email', ['header' => __('Email'), 'index' => 'email']);
        $this->addColumn('phone', ['header' => __('Phone'), 'index' => 'phone']);
        $this->addColumn('lastname', ['header' => __('Address'), 'index' => 'lastname']);

       /* $this->addColumn(
            'stores',
            [
                'header' => __('Store Views'),
                'index' => 'stores',
                'type' => 'store',
                'store_all' => true,
                'store_view' => true,
                'renderer' => \Digital\Feedback\Block\Adminhtml\Feedback\Grid\Column\Renderer\Store::class,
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
                        'field' => 'feedback_id',
                    ],
                ],
                'sortable' => false,
                'filter' => false,
                'header_css_class' => 'col-action',
                'column_css_class' => 'col-action',
            ]
        );

        $this->addExportType($this->getUrl('feedback/*/exportCsv', ['_current' => true]), __('CSV'));
        $this->addExportType($this->getUrl('feedback/*/exportExcel', ['_current' => true]), __('Excel XML'));

        return parent::_prepareColumns();
    }

    /**
     * Prepare Massactions
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('feedback_id');
        $this->getMassactionBlock()->setFormFieldName('feedback');
        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('feedback/*/massDelete'),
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
        return $this->getUrl('*/*/edit', ['feedback_id' => $row->getId()]);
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
