<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Cuts;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCutsFactory;

class Delete extends \Magento\Backend\App\Action
{
    protected $meatcutsCutsFactory;
    public function __construct(
        Context $context,
        MeatcutsCutsFactory $meatcutsCutsFactory,
    ) {
        parent::__construct($context);
        $this->meatcutsCutsFactory = $meatcutsCutsFactory;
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
            $model = $this->meatcutsCutsFactory->create();
            try {
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The Category has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while deleted the Category.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
            }
        }

        return $resultRedirect->setPath('*/*/');
    }
}
