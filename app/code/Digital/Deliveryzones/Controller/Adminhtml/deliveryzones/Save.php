<?php

namespace Digital\Deliveryzones\Controller\Adminhtml\deliveryzones;



use Magento\Backend\App\Action;

use Magento\Framework\App\Filesystem\DirectoryList;



class Save extends \Magento\Backend\App\Action

{



    /**

     * @param Action\Context $context

     */

    public function __construct(Action\Context $context)

    {

        parent::__construct($context);

    }



    /**

     * Save action

     *

     * @return \Magento\Framework\Controller\ResultInterface

     */

    public function execute()

    {

        $data = $this->getRequest()->getPostValue();



        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */

        $resultRedirect = $this->resultRedirectFactory->create();

        if ($data) {

            $model = $this->_objectManager->create(\Digital\Deliveryzones\Model\Deliveryzones::class);
            $id = $this->getRequest()->getParam('deliveryzones_id');
            if ($id) {
                $model->load($id);
                $model->setCreatedAt(date('Y-m-d H:i:s'));
            }



            $resources = \Magento\Framework\App\ObjectManager::getInstance()->get(\Magento\Framework\App\ResourceConnection::class);                
            $connection = $resources->getConnection();

            /***** Tier Price Save Start *******/
            $main_tierprice_array = array();
            $tcounter = 0;
            if(isset($data['tcounter']))
            {
                $tcounter = trim($data['tcounter']);
            }
            for ($i = 1; $i <= $tcounter; $i++) {
                if (isset($data['cartvalue'.$i]) && isset($data['price'.$i])) {
                    $item_data = array();
                    $item_data['cartvalue'] = trim((string)$data['cartvalue'.$i]);
                    $item_data['price'] = trim((string)$data['price'.$i]);
                    $main_tierprice_array[] = $item_data;
                }
            }
            
            
            if(count($main_tierprice_array) > 0)
            {
                $table_tierprice = $resources->getTableName('digital_deliveryzones_tierprice');
                $where_tierprice = ['zone_id = ?' => (int) $id];
                $connection->delete($table_tierprice, $where_tierprice);

                $price_data = [];
                foreach ($main_tierprice_array as $main_tierprice_item) {
                    $price_data[] = [
                                'zone_id' => (int) $id, 
                                'cartvalue' => $main_tierprice_item['cartvalue'],
                                'price' => $main_tierprice_item['price']
                            ];
                }
                $connection->insertMultiple($table_tierprice, $price_data);
            }
            /***** Tier Price Save End *******/


            /***** Postcodes Save Start *******/
            $main_postcodes_array = array();
            $counter = 0;
            if(isset($data['counter']))
            {
                $counter = trim($data['counter']);
            }
            for ($i = 1; $i <= $counter; $i++) {
                if (isset($data['suburb'.$i]) && isset($data['postcode'.$i])) {
                    $item_data = array();
                    $item_data['suburb'] = trim((string)$data['suburb'.$i]);
                    $item_data['postcode'] = trim((string)$data['postcode'.$i]);
                    $main_postcodes_array[] = $item_data;
                }
            }

            
            
            if(count($main_postcodes_array) > 0)
            {
                $table_postcode = $resources->getTableName('digital_deliveryzones_postcode');
                $where_postcode = ['zone_id = ?' => (int) $id];
                $connection->delete($table_postcode, $where_postcode);

                $postcode_data = [];
                foreach ($main_postcodes_array as $main_postcode_item) {
                    $postcode_data[] = [
                                'zone_id' => (int) $id, 
                                'suburb' => $main_postcode_item['suburb'],
                                'postcode' => $main_postcode_item['postcode']
                            ];
                }
                $connection->insertMultiple($table_postcode, $postcode_data);
            }
            /***** Postcodes Save End *******/



            $data['delivery_days'] = implode(",", $data['delivery_days']);

            $model->setData($data);



            try {

                $model->save();

                $this->messageManager->addSuccess(__('The Delivery zone has been saved.'));

                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setFormData(false);

                if ($this->getRequest()->getParam('back')) {

                    return $resultRedirect->setPath(

                        '*/*/edit',

                        ['deliveryzones_id' => $model->getId(), '_current' => true]

                    );

                }

                return $resultRedirect->setPath('*/*/');

            } catch (\Magento\Framework\Exception\LocalizedException $e) {

                $this->messageManager->addError($e->getMessage());

            } catch (\RuntimeException $e) {

                $this->messageManager->addError($e->getMessage());

            } catch (\Exception $e) {

                $this->messageManager->addException(

                    $e,

                    __('Something went wrong while saving the delivery zone.')

                );

            }



            $this->_getSession()->setFormData($data);

            return $resultRedirect->setPath(

                '*/*/edit',

                ['deliveryzones_id' => $this->getRequest()->getParam('deliveryzones_id')]

            );

        }

        return $resultRedirect->setPath('*/*/');

    }

}

