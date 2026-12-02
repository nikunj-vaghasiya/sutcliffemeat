<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Category;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Backend\App\Action\Context;
use Digital\Meatcuts\Model\MeatcutsCategoryFactory;
use Digital\Meatcuts\Model\MeatcutsCategory\ImageUploader;

class Save extends \Magento\Backend\App\Action
{
    protected $_coreRegistry;
    protected $meatcutsCategoryFactory;
    protected $imageUploader;
    
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        MeatcutsCategoryFactory $meatcutsCategoryFactory,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->meatcutsCategoryFactory = $meatcutsCategoryFactory;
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
            $model = $this->meatcutsCategoryFactory->create();
            if (!empty($data['meatcut_id'])) {
                $model->load($data['meatcut_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Category Id: %1.', $data['meatcut_id']));
                }
            } else {
              unset($data['meatcut_id']);
            }

            $data = $this->_filterCategoryData($data);
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Category has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                echo "<pre>";
                print_r($e->getMessage());
                die();
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the Category.'));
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
    protected function _filterCategoryData(array $rawData)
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

        if (isset($data['cuts_type'])) {
            $data['cuts_type'] = implode(",", $data['cuts_type']);
        } else {
            $data['cuts_type'] = "";
        }

        return $data;
    }
}
