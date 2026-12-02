<?php
namespace Digital\Deliveryzones\Controller\Adminhtml\deliveryzones;

class Postcodes extends \Magento\Backend\App\Action
{
    public function execute()
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $productCollection = $objectManager->create('Magento\Framework\View\Result\PageFactory');

       return $productCollection->create();
        
    }
}
