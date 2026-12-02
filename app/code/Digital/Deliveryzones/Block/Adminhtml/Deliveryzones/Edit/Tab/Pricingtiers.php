<?php

namespace Digital\Deliveryzones\Block\Adminhtml\Deliveryzones\Edit\Tab;

use Magento\Cms\Model\Wysiwyg\Config;
use Magento\Backend\Block\Widget\Grid\Extended;
use Magento\Backend\Block\Widget\Tab\TabInterface;
use Magento\Backend\Helper\Data;

class Pricingtiers extends Extended implements TabInterface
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
        Data $backendHelper,
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
        $this->_wysiwygConfig = $wysiwygConfig;
        $this->_status = $status;
        parent::__construct($context, $backendHelper, $data, $registry, $formFactory);
        $this->setTemplate('Digital_Deliveryzones::deliveryzones/pricingtiers.phtml');
    }

    /**
     * Prepare label for tab
     *
     * @return \Magento\Framework\Phrase
     */

    public function getTabLabel()
    {
        return __('Pricing Tiers');
    }

    /**
     * Prepare title for tab
     *
     * @return \Magento\Framework\Phrase
     */

    public function getTabTitle()
    {
        return __('Pricing Tiers');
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

    /**
     * @return string
     */
    public function getTabUrl()
    {
        return $this->getUrl('deliveryzones/deliveryzones/pricingtiers', ['_current' => true]);
    }

    /**
     * @return string
     */
    public function getTabClass()
    {
        return 'ajax only';
    }
}
