<?php



namespace Digital\Deliveryzones\Block\Adminhtml\Deliveryzones\Edit\Tab;



use Magento\Cms\Model\Wysiwyg\Config;



/**

 * Deliveryzones edit form main tab

 */



class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface

{

    /**

     * @var \Magento\Store\Model\System\Store

     */

    protected $_systemStore;



    /**

     * @var \Digital\Deliveryzones\Model\Status

     */

    protected $_status;



    /**

     * @param \Magento\Backend\Block\Template\Context $context

     * @param \Magento\Framework\Registry $registry

     * @param \Magento\Framework\Data\FormFactory $formFactory

     * @param \Magento\Store\Model\System\Store $systemStore

     * @param array $data

     */



    public function __construct(

        \Magento\Backend\Block\Template\Context $context,

        \Magento\Framework\Registry $registry,

        \Magento\Framework\Data\FormFactory $formFactory,

        \Magento\Store\Model\System\Store $systemStore,

        Config $wysiwygConfig,

        \Digital\Deliveryzones\Model\Status $status,

        array $data = []

    ) {

        $this->_systemStore = $systemStore;

        $this->_wysiwygConfig = $wysiwygConfig;

        $this->_status = $status;

        parent::__construct($context, $registry, $formFactory, $data);

    }



    /**

     * Prepare form

     *

     * @return $this

     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)

     */



    protected function _prepareForm()

    {

        /* @var $model \Digital\Deliveryzones\Model\BlogPosts */

        $model = $this->_coreRegistry->registry('deliveryzones');

        $isElementDisabled = false;



        /** @var \Magento\Framework\Data\Form $form */

        $form = $this->_formFactory->create();



        $form->setHtmlIdPrefix('page_');

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Delivery Zone Information')]);



        if ($model->getId()) {

            $fieldset->addField('deliveryzones_id', 'hidden', ['name' => 'deliveryzones_id']);

        }



        $fieldset->addField(

            'name',

            'text',

            [

                'name' => 'name',

                'label' => __('Zone Name'),

                'title' => __('Zone Name'),

                'required' => true

            ]

        );



        $fieldset->addField(

            'delivery_days',

            'multiselect',

            [

                'label' => __('Delivery Days'),

                'title' => __('Delivery Days'),

                'name' => 'delivery_days',

                'required' => true,

                'note' => 'The day of the week for deliveries to the zone',

                'values' => \Digital\Deliveryzones\Model\Deliverydays::getOptionArray()

            ]

        );



        $fieldset->addField(

            'start_time',

            'text',

            [

                'name' => 'start_time',

                'label' => __('Start Time'),

                'title' => __('Start Time'),

                'note' => 'The approximate time of first delivery in 24 hour format. e.g. 8.00am = 0800',

                'required' => true

            ]

        );



        $fieldset->addField(

            'end_time',

            'text',

            [

                'name' => 'end_time',

                'label' => __('End Time'),

                'title' => __('End Time'),

                'note' => 'Time deliveries stop for the day in 24 hours format e.g. 5.00pm = 1700',

                'required' => true

            ]

        );



        $fieldset->addField(
            'cutoff_time',
            'text',
            [
                'name' => 'cutoff_time',
                'label' => __('Cutoff Time'),
                'title' => __('Cutoff Time'),
                'note' => 'The cutoff time for next day delivery in 24 hours format e.g. 1.00pm = 1300',
                'required' => true
            ]
        );

        $fieldset->addField(
            'lead_time',
            'text',
            [
                'name' => 'lead_time',
                'label' => __('Lead Time'),
                'title' => __('Lead Time'),
                'note' => 'The lead time for Sydney is 1 day, while for other zones, it is 0 days.',
                'required' => true
            ]
        );



        $fieldset->addField(

            'freeshipping_level',

            'text',

            [

                'name' => 'freeshipping_level',

                'label' => __('Freeshipping Level'),

                'title' => __('Freeshipping Level'),

                'note' => 'How much it will take to get freeshipping',

                'required' => true

            ]

        );



        $fieldset->addField(

            'allow_next_day_delivery',

            'select',

            [

                'label' => __('Allow Next Day Delivery'),

                'title' => __('Allow Next Day Delivery'),

                'name' => 'allow_next_day_delivery',

                'note' => 'Enable if you would like to allow next day delivery, if disabled then the Cutoff time will apply to the following day',

                'options' => \Digital\Deliveryzones\Model\Allownextdaydelivery::getOptionArray()

            ]

        );



        $fieldset->addField(

            'status',

            'select',

            [

                'label' => __('Status'),

                'title' => __('Status'),

                'name' => 'status',

                'required' => true,

                'options' => \Digital\Deliveryzones\Model\Status::getOptionArray()

            ]

        );





        $dateFieldset = $form->addFieldset('dates_fieldset', [

            'legend' => __('Blockout Dates/Allowed Dates'),

            'class'  => 'fieldset-wide'

        ]);





        $dateFieldset->addField(

            'blockout_dates',

            'textarea',

            [

                'name' => 'blockout_dates',

                'label' => __('Blockout Dates'),

                'title' => __('Blockout Dates'),

                'note' => 'Comma seperated dates (YYYY-MM-DD). eg: 2025-02-08, 2025-02-25 (Please do not add past dates.)',

                'required' => false

            ]

        );



        $dateFieldset->addField(

            'allowed_dates',

            'textarea',

            [

                'name' => 'allowed_dates',

                'label' => __('Allowed Dates'),

                'title' => __('Allowed Dates'),

                'note' => 'Comma seperated dates (YYYY-MM-DD). eg: 2025-02-08, 2025-02-25 (Please do not add past dates.)',

                'required' => false

            ]

        );

        $dateFieldset->addField(

            'pre_order_dates',

            'textarea',

            [

                'name' => 'pre_order_dates',

                'label' => __('Pre Order Dates'),

                'title' => __('Pre Order Dates'),

                'note' => 'Comma seperated dates (YYYY-MM-DD). eg: 2025-02-08, 2025-02-25 (Please do not add past dates.)',

                'required' => false

            ]

        );





        if (!$model->getId()) {

            $model->setData('is_active', $isElementDisabled ? '0' : '1');

        }



        $form->setValues($model->getData());

        $this->setForm($form);

        return parent::_prepareForm();

    }



    /**

     * Prepare label for tab

     *

     * @return \Magento\Framework\Phrase

     */



    public function getTabLabel()

    {

        return __('Delivery Zone Information');

    }



    /**

     * Prepare title for tab

     *

     * @return \Magento\Framework\Phrase

     */



    public function getTabTitle()

    {

        return __('Delivery Zone Information');

    }



    /**

     * @inheritdoc

     */



    public function canShowTab()

    {

        return true;

    }



    /**

     * @inheritdoc

     */



    public function isHidden()

    {

        return false;

    }



    /**

     * Check permission for passed action

     *

     * @param string $resourceId

     * @return bool

     */



    protected function _isAllowedAction($resourceId)

    {

        return $this->_authorization->isAllowed($resourceId);

    }



    public function getTargetOptionArray()

    {

        return [

                    '_self' => "Self",



                    '_blank' => "New Page",



                    ];

    }

}

