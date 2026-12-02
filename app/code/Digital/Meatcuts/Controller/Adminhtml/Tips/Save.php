<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Tips;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCookingTipsFactory;
use Digital\Meatcuts\Model\MeatcutsCookingTips\ImageUploader;

class Save extends \Magento\Backend\App\Action
{
    protected $_coreRegistry;
    protected $meatcutsCookingTipsFactory;
    protected $imageUploader;

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        MeatcutsCookingTipsFactory $meatcutsCookingTipsFactory,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->meatcutsCookingTipsFactory = $meatcutsCookingTipsFactory;
        $this->imageUploader = $imageUploader;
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
            $model = $this->meatcutsCookingTipsFactory->create();
            if (!empty($data['tips_id'])) {
                $model->load($data['tips_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Cooking Tips Id: %1.', $data['tips_id']));
                }
            } else {
              unset($data['tips_id']);
            }

            $data = $this->_filterImageData($data);
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Cooking Tips has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the Cooking Tips.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $this->getRequest()->getParam('id')]);
            }
        }
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Filter faq group data
     *
     * @param array $rawData
     * @return array
     */
    protected function _filterImageData(array $rawData)
    {
        $data = $rawData;
        if (isset($data['image'][0]['name'])) {
            if (isset($data['image'][0]['type']) && isset($data['image'][0]['tmp_name'])) {
                $this->imageUploader->moveFileFromTmp($data['image'][0]['name']);
            }
            $data['image'] = $data['image'][0]['name'];
        } else {
            $data['image'] = null;
        }

        return $data;
    }
}
