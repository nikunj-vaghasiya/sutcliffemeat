<?php
namespace Digital\Competitionentrie\Block\Adminhtml\Competitionentrie;

/**
 * Admin Contactus page
 *
 */
class Edit extends \Magento\Backend\Block\Widget\Form\Container
{
    /**
     * Admin Contactus page
     *
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry = null;

    /**
     * @param \Magento\Backend\Block\Widget\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Widget\Context $context,
        \Magento\Framework\Registry $registry,
        array $data = []
    ) {
        $this->_coreRegistry = $registry;
        parent::__construct($context, $data);
    }

    /**
     * Initialize cms page edit block
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_objectId = 'competitionentrie_id';
        $this->_blockGroup = 'Digital_Competitionentrie';
        $this->_controller = 'adminhtml_competitionentrie';

        parent::_construct();
$this->buttonList->remove('delete');
        $this->buttonList->remove('save');
        $this->buttonList->remove('saveandcontinue');
        $this->buttonList->remove('reset');

        if ($this->_isAllowedAction('Digital_Competitionentrie::delete')) {
            $this->buttonList->update('delete', 'label', __('Delete'));
        } else {
            $this->buttonList->remove('delete');
        }
    }

    /**
     * Retrieve text for header element depending on loaded page
     *
     * @return string
     */
    public function getHeaderText()
    {
        if ($this->_coreRegistry->registry('competitionentrie')->getId()) {
            return __("Edit Competition Entry '%1'", $this->escapeHtml(
                $this->_coreRegistry->registry('competitionentrie')->getName()
            ));
        } else {
            return __('New Competition Entry');
        }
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
}
