<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Cutstype;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCutstypeFactory;

class Delete extends \Magento\Backend\App\Action
{
    protected $meatcutsCutstypeFactory;
    public function __construct(
        Context $context,
        MeatcutsCutstypeFactory $meatcutsCutstypeFactory,
    ) {
        parent::__construct($context);
        $this->meatcutsCutstypeFactory = $meatcutsCutstypeFactory;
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
            $model = $this->meatcutsCutstypeFactory->create();
            try {
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The Cutstype has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while deleted the Cutstype.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
            }
        }

        return $resultRedirect->setPath('*/*/');
    }
}
