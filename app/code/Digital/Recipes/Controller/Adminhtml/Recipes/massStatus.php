<?php
namespace Digital\Recipes\Controller\Adminhtml\Recipes;

use Digital\Recipes\Api\Data\RecipesInterfaceFactory;
use Digital\Recipes\Controller\Adminhtml\AbstractRecipes;
use Digital\Recipes\Model\ResourceModel\Recipes\CollectionFactory as RecipesCollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Ui\Component\MassAction\Filter;
use Digital\Recipes\Model\ResourceModel\Products\CollectionFactory;

class MassStatus extends AbstractRecipes
{

    /**
     * @var CollectionFactory
     */
    private $recipesCollectionFactory;

    /**
     * @var Filter
     */
    protected $filter;

    /**
     * MassDelete constructor.
     *
     * @param Context                $context
     * @param Registry               $coreRegistry
     * @param RecipesInterfaceFactory  $recipesFactory
     * @param CollectionFactory      $collectionFactory
     * @param Filter                 $filter
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        CollectionFactory $collectionFactory,
        RecipesInterfaceFactory $recipesFactory,
        Filter $filter,
        RecipesCollectionFactory $recipesCollectionFactory
    ) {
        parent::__construct($context, $coreRegistry, $collectionFactory, $recipesFactory, $filter);
        $this->recipesCollectionFactory = $recipesCollectionFactory;
    }

    /**
     * Execute
     *
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface
     * @throws LocalizedException
     */
    public function execute()
    {
        $collections = $this->filter->getCollection($this->recipesCollectionFactory->create());
        $status = $this->getRequest()->getParam('status');
        $totals = 0;
        try {
            /** @var \Digital\Recipes\Model\Recipes $item */
            foreach ($collections as $item) {
                $item->setStatus($status);
                $item->save();
                $totals++;
            }
            $this->messageManager->addSuccessMessage(__('A total of %1 record(s) have been updated.', $totals));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Something went wrong while update the recipes(s).'));
        }

        /** @var \Magento\Framework\Controller\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/');
    }
}
