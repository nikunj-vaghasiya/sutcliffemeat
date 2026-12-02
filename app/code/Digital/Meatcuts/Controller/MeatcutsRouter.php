<?php
namespace Digital\Meatcuts\Controller;

use Magento\Framework\App\Action\Forward;
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCuts\CollectionFactory as MeatcutsCutsCollectionFactory;
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCategory\CollectionFactory as MeatcutsCategoryCollectionFactory;

class MeatcutsRouter implements \Magento\Framework\App\RouterInterface
{
    /**
     * @var \Magento\Framework\App\ActionFactory
     */
    protected $actionFactory;

    /**
     * Response
     *
     * @var \Magento\Framework\App\ResponseInterface
     */
    protected $_response;
    protected $meatcutsHelper;
    protected $meatcutsCutsCollectionFactory;
    protected $meatcutsCategoryCollectionFactory;

    /**
     * @param \Magento\Framework\App\ActionFactory $actionFactory
     * @param \Magento\Framework\App\ResponseInterface $response
     */
    public function __construct(
        \Magento\Framework\App\ActionFactory $actionFactory,
        \Magento\Framework\App\ResponseInterface $response,
        \Digital\Meatcuts\Helper\Data $meatcutsHelper,
        MeatcutsCutsCollectionFactory $meatcutsCutsCollectionFactory,
        MeatcutsCategoryCollectionFactory $meatcutsCategoryCollectionFactory
    ) {
        $this->actionFactory = $actionFactory;
        $this->_response = $response;
        $this->meatcutsHelper = $meatcutsHelper;
        $this->meatcutsCutsCollectionFactory = $meatcutsCutsCollectionFactory;
        $this->meatcutsCategoryCollectionFactory = $meatcutsCategoryCollectionFactory;
    }

    /**
     * @param \Magento\Framework\App\RequestInterface $request
     * @return \Magento\Framework\App\ActionInterface|void
     */
    public function match(\Magento\Framework\App\RequestInterface $request)
    {
        $isModuleEnabled = $this->meatcutsHelper->isEnabled();
        if ($isModuleEnabled) {
            $identifier = trim($request->getPathInfo() , '/');
            if ($identifier != "") {
                if ($identifier == 'meat-cuts') {
                    $request->setModuleName('meatcuts')
                        ->setControllerName('index')
                        ->setActionName('index');
                    return $this->actionFactory->create(Forward::class, ['request' => $request]);
                } elseif (strpos($identifier, 'meat_cut') !== false) {
                    $url = str_replace("meat_cut/", "", $identifier);
                    
                    $collection = $this->meatcutsCutsCollectionFactory->create();
                    $collection->addFieldToFilter("url", trim($url, '/'));
                    /*return $this->actionFactory->create(Forward::class, ['request' => $request]);*/
                    if ($collection->getSize() > 0) {
                        $data = $collection->getFirstItem();
                        $params = ['id'=>$data->getCutsId(), "categoryid"=> $data->getCategory()];
                        $request->setModuleName('meatcuts')
                        ->setControllerName('cuts')
                        ->setActionName('view')
                        ->setParams($params);
                        /*->setParam('categoryid', $data->getCategory());*/
                        return $this->actionFactory->create(Forward::class, ['request' => $request]);
                    }
                    return;
                } else {
                    $collection = $this->meatcutsCategoryCollectionFactory->create();
                    $collection->addFieldToFilter("url", trim($identifier, '/'));
                    if ($collection->getSize() > 0) {
                        $data = $collection->getFirstItem();
                        $request->setModuleName('meatcuts')
                        ->setControllerName('index')
                        ->setActionName('view')
                        ->setParam('categoryid', $data->getMeatcutId());
                        return $this->actionFactory->create(Forward::class, ['request' => $request]);
                    }
                    return;
                }
            }
        }
        return null;
    }
}