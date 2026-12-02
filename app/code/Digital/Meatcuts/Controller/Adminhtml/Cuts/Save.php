<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Cuts;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCutsFactory;
use Digital\Meatcuts\Model\MeatcutsCuts\ImageUploader;

class Save extends \Magento\Backend\App\Action
{
    protected $_coreRegistry;
    protected $meatcutsCutsFactory;
    protected $imageUploader;

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        MeatcutsCutsFactory $meatcutsCutsFactory,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->meatcutsCutsFactory = $meatcutsCutsFactory;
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
            $model = $this->meatcutsCutsFactory->create();
            if (!empty($data['cuts_id'])) {
                $model->load($data['cuts_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Cuts Id: %1.', $data['cuts_id']));
                }
            } else {
              unset($data['cuts_id']);
            }

            $data = $this->_filterCutsData($data);
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Cuts has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the Cuts.'));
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
    protected function _filterCutsData(array $rawData)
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

        if (is_array($data['cooking_tips']) && isset($data['cooking_tips']) && count($data['cooking_tips']) > 0) {
            $data['cooking_tips'] = implode(",", $data['cooking_tips']);
        } else {
            $data['cooking_tips'] = "";
        }

        return $data;
    }
}
