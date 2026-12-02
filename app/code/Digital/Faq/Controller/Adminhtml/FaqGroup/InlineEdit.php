<?php

namespace Digital\Faq\Controller\Adminhtml\FaqGroup;

use Digital\Faq\Model\FaqGroupRepository;
use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;

class InlineEdit extends Action
{
    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var FaqGroupRepository
     */
    protected $faqGroupRepository;

    /**
     * InlineEdit constructor.
     *
     * @param Action\Context $context
     * @param JsonFactory $jsonFactory
     * @param FaqGroupRepository $faqGroupRepository
     */
    public function __construct(
        Action\Context $context,
        JsonFactory $jsonFactory,
        FaqGroupRepository $faqGroupRepository
    ) {
        $this->jsonFactory = $jsonFactory;
        $this->faqGroupRepository = $faqGroupRepository;
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    public function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Faq::FaqGroup');
    }

    /**
     * Inline edit action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        /** @var Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];

        if ($this->getRequest()->getParam('isAjax')) {
            $postItems = $this->getRequest()->getParam('items', []);
            if (empty($postItems)) {
                $messages[] = __('Please correct the data sent.');
                $error = true;
            } else {
                foreach (array_keys($postItems) as $faqGroupId) {
                    try {
                        /*@codingStandardsIgnoreStart*/
                        $model = $this->faqGroupRepository->getById($faqGroupId);
                        $model->setData(array_merge($model->getData(), $postItems[$faqGroupId]));
                        /*@codingStandardsIgnoreEnd*/
                        $this->faqGroupRepository->save($model);
                    } catch (\Exception $e) {
                        $messages[] = "[Faqgroup ID: {$faqGroupId}]  {$e->getMessage()}";
                        $error = true;
                    }
                }
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error,
        ]);
    }
}
