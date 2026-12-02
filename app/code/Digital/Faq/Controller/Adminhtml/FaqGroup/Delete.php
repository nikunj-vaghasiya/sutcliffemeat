<?php
namespace Digital\Faq\Controller\Adminhtml\FaqGroup;

use Digital\Faq\Model\FaqGroupRepository;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;

class Delete extends FaqGroup
{
    /**
     * @var FaqGroupRepository
     */
    protected $faqGroupRepository;

    /**
     * Delete constructor.
     * @param Context $context
     * @param FaqGroupRepository $faqGroupRepository
     */
    public function __construct(
        Context $context,
        FaqGroupRepository $faqGroupRepository
    ) {
        $this->faqGroupRepository = $faqGroupRepository;
        parent::__construct($context);
    }

    /**
     * Delete action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = $this->getRequest()->getParam('faqgroup_id');
        if ($id) {
            try {
                $this->faqGroupRepository->deleteById($id);
                $this->messageManager->addSuccessMessage(__('The FAQ Group has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['faqgroup_id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find a Faq Group to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}
