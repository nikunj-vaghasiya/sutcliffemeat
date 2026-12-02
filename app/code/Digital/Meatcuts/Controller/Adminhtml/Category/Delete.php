<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Tips;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCookingTipsFactory;

class Delete extends \Magento\Backend\App\Action
{
    protected $meatcutsCookingTipsFactory;
    public function __construct(
        Context $context,
        MeatcutsCookingTipsFactory $meatcutsCookingTipsFactory,
    ) {
        parent::__construct($context);
        $this->meatcutsCookingTipsFactory = $meatcutsCookingTipsFactory;
    }

    /**
     * Execute
     *
     * @return $this|\Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('id');
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            $model = $this->meatcutsCookingTipsFactory->create();
            try {
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The Cooking Tips has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while deleted the Cooking Tips.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
            }
        }

        return $resultRedirect->setPath('*/*/');
    }
}
