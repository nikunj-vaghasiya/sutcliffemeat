<?php
namespace Digital\Competitionentrie\Block\Adminhtml\Competitionentrie;

/**
 * Adminhtml Contactus grid
 */
class Export extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Digital\Competitionentrie\Model\ResourceModel\Competitionentrie\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @var \Digital\Competitionentrie\Model\Competitionentrie
     */
    protected $_contactus;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Magento\Config\Model\Config\Source\Yesno $booleanOptions
     * @param \Digital\Contactus\Model\Contactus $contactus
     * @param \Digital\Contactus\Model\ResourceModel\Contactus\CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Magento\Config\Model\Config\Source\Yesno $booleanOptions,
        \Digital\Competitionentrie\Model\Competitionentrie $contactus,
        \Digital\Competitionentrie\Model\ResourceModel\Competitionentrie\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        $this->booleanOptions = $booleanOptions;
        $this->_competitionentrie = $competitionentrie;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Contact Grid
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('competitionentrieGrid');
        $this->setDefaultSort('competitionentrie_id');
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
        /* @var $collection \Digital\Competitionentrie\Model\ResourceModel\Competitionentrie\Collection */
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
        $this->addColumn('competitionentrie_id', [
            'header' => __('ID'),
            'index' => 'competitionentrie_id',
        ]);

        $this->addColumn('name', ['header' => __('Name'), 'index' => 'name']);
        $this->addColumn('email', ['header' => __('Email'), 'index' => 'email']);
        $this->addColumn('phone', ['header' => __('Phone'), 'index' => 'phone']);
        $this->addColumn('message', ['header' => __('Message'), 'index' => 'message']);
        $this->addColumn(
            'stores',
            [
                'header' => __('Store Views'),
                'index' => 'stores',
                'type' => 'store',
                'store_all' => true,
                'store_view' => true,
                'renderer' => \Digital\Competitionentrie\Block\Adminhtml\Competitionentrie\Grid\Column\Renderer\Store::class,
            ]
        );
        return parent::_prepareColumns();
    }

    /**
     * Prepare columns
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('entity_id');
        $this->getMassactionBlock()->setFormFieldName('competitionentrie_id');
        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('competitionentrie/*/massDelete'),
                'confirm' => __('Are you sure?'),
            ]
        );
        return $this;
    }

    /**
     * Row click url
     *
     * @param \Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
        return $this->getUrl('*/*/edit', ['competitionentrie_id' => $row->getId()]);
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
