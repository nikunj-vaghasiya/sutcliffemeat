<?php
namespace Digital\Deliveryzones\Model;

class Deliverydays
{    
    public static function getOptionArray()
    {
        $delivery_days = array();

        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $deliverydaysCollection = $objectManager->get('\Digital\Deliverydays\Model\ResourceModel\Deliverydays\Collection');
        $deliverydaysCollection->addFieldToFilter('status', \Digital\Deliverydays\Model\Status::STATUS_ENABLED);
        $deliverydaysCollection->setOrder('main_table.sortorder', 'ASC');
        if(count($deliverydaysCollection) > 0)
        {
            foreach ($deliverydaysCollection as $item) {
                $day_item = array();
                $day_item['value'] = $item['deliverydays_id'];
                $day_item['label'] = $item['name'];

                $delivery_days[] = $day_item;
            }
        }
        return $delivery_days;
    }
}
