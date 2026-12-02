<?php
namespace Digital\Faq\Controller\Adminhtml\Faq;

use Digital\Faq\Api\FaqRepositoryInterface;
use Digital\Faq\Model\FaqFactory;
use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;

class Save extends Faq
{
    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var FaqFactory
     */
    protected $faqFactory;

    /**
     * @var FaqRepositoryInterface
     */
    protected $faqRepository;

    /**
     * Save constructor.
     * @param Action\Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param FaqFactory $faqFactory
     * @param FaqRepositoryInterface $faqRepository
     */
    public function __construct(
        Action\Context $context,
        DataPersistorInterface $dataPersistor,
        FaqFactory $faqFactory,
        FaqRepositoryInterface $faqRepository
    ) {
        $this->dataPersistor = $dataPersistor;
        $this->faqFactory = $faqFactory;
        $this->faqRepository = $faqRepository;
        parent::__construct($context);
    }

    /**
     * Save action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data = $this->getRequest()->getPostValue()) {
            $model = $this->faqFactory->create();
            try {
                if ($id = (int) $this->getRequest()->getParam('faq_id')) {
                    $model = $this->faqRepository->getById($id);
                    if ($id != $model->getFaqId()) {
                        $this->messageManager->addErrorMessage(__('This FAQ no longer exists.'));
                        return $resultRedirect->setPath('*/*/');
                    }
                }

                $data = $this->_filterFaqData($data);
                $model->addData($data);
                $this->faqRepository->save($model);
                $this->messageManager->addSuccessMessage(__('You saved the FAQ.'));
                $this->dataPersistor->clear('digital_faq_faq');

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['faq_id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the FAQ.'));
            }

            $this->dataPersistor->set('digital_faq_faq', $data);
            return $resultRedirect->setPath('*/*/edit', ['faq_id' => $this->getRequest()->getParam('faq_id')]);
        }
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Filter faq data
     *
     * @param mixed $data
     * @return mixed
     */
    protected function _filterFaqData($data)
    {
        if (isset($data['group']) && is_array($data['group'])) {
            $data['group'] = implode(',', $data['group']);
        } elseif (empty($data['group'])) {
            $data['group'] = '';
        }

        if (isset($data['customer_group']) && is_array($data['customer_group'])) {
            $data['customer_group'] = implode(',', $data['customer_group']);
        }

        if (isset($data['cms_page_ids'])) {
            if (is_array($data['cms_page_ids']) && !empty(array_filter($data['cms_page_ids']))) {
                $data['cms_page_ids'] = implode(',', array_filter($data['cms_page_ids']));
            } else {
                $data['cms_page_ids'] = null;
            }
        }

        // --- NEW: category IDs ---
        if (isset($data['category_ids'])) {
            if (is_array($data['category_ids']) && !empty(array_filter($data['category_ids']))) {
                $data['category_ids'] = implode(',', array_filter($data['category_ids']));
            } else {
                $data['category_ids'] = null;
            }
        }

        if (isset($data['route_handles'])) {
            $data['route_handles'] = trim($data['route_handles']) ?: null;
        }
        /*$stores = $data['storeview'];
        if (isset($stores)) {
        $store = implode(',', $data['storeview']);
        $data['storeview'] = $store;
        }*/
        return $data;
    }
}
