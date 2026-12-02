<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Cutstype;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCutstypeFactory;

class Save extends \Magento\Backend\App\Action
{
    protected $_coreRegistry;
    protected $meatcutsCutstypeFactory;
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        MeatcutsCutstypeFactory $meatcutsCutstypeFactory,
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->meatcutsCutstypeFactory = $meatcutsCutstypeFactory;
    }

    /**
     * Execute
     *
     * @return $this|\Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface
     * @throws LocalizedException
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            $model = $this->meatcutsCutstypeFactory->create();
            if (!empty($data['cutstype_id'])) {
                $model->load($data['cutstype_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Cutstype Id: %1.', $data['cutstype_id']));
                }
            } else {
              unset($data['cutstype_id']);
            }

            /* tablet image */
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Cutstype has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the Cutstype.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $this->getRequest()->getParam('id')]);
            }
        }
        return $resultRedirect->setPath('*/*/');
    }
}
