<?php
namespace Digital\Dynamicsuburb\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Digital\Deliveryzones\Model\ResourceModel\Deliveryzonespostcode\CollectionFactory as DeliveryzonesPostcodeCollectionFactory;

class City extends Action
{
    protected $resultJsonFactory;
    protected $deliveryzonesPostcodeCollectionFactory;

    public function __construct(
        Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        DeliveryzonesPostcodeCollectionFactory $deliveryzonesPostcodeCollectionFactory
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->deliveryzonesPostcodeCollectionFactory = $deliveryzonesPostcodeCollectionFactory;
    }

    public function execute()
    {
        $postcode = $this->getRequest()->getParam('postcode');

        if (!$postcode) {
            $result = $this->resultJsonFactory->create();
            return $result->setData(['error' => 'Postcode is required']);
        }

        // Get the collection of suburbs based on the postcode
        $collection = $this->deliveryzonesPostcodeCollectionFactory->create();
        $collection->addFieldToFilter('postcode', $postcode);

        // Check if we found any results
        if ($collection->getSize() === 0) {
            $result = $this->resultJsonFactory->create();
            return $result->setData([
                'city' => null,  // No city found, set as null
                'cities' => []   // Empty cities array
            ]);
        }

        // Prepare the cities array for the response
        $cities = [];
        foreach ($collection as $item) {
            $cities[] = [
                'value' => $item->getSuburb(),
                'label' => $item->getSuburb()
            ];
        }
        
        $cities = array_map("unserialize", array_unique(array_map("serialize", $cities)));
        // Return the response as JSON
        $result = $this->resultJsonFactory->create();
        return $result->setData([
            'city' => isset($cities[0]) ? $cities[0]['label'] : null,
            'cities' => $cities
        ]);
    }
}
