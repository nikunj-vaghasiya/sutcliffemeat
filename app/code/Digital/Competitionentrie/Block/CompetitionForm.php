<?php
namespace Digital\Competitionentrie\Block;

/**
 * Contactus content block
 */
class CompetitionForm extends \Magento\Framework\View\Element\Template
{
    /**
     * @var formKey
     */
    protected $formKey;

    /**
     * @var coreSession
     */
    protected $_coreSession;

    /**
     * Get StoreId
     *
     * @return void
     */
    public function getStoreId()
    {
        return $this->_storeManager->getStore()->getId();
    }

    /**
     * Returns action url for contact form
     *
     * @return string
     */
    public function getFormAction()
    {
        return $this->getUrl('competitionentrie/index/post', ['_secure' => true]);
    }
}
