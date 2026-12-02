<?php

namespace Digital\Deliveryzones\Controller\Index;



use Magento\Store\Model\ScopeInterface;

use Magento\Framework\App\Action\Context;

use Magento\Framework\Controller\ResultFactory;

use Magento\Framework\View\Result\PageFactory;



class Post extends \Magento\Framework\App\Action\Action

{

    protected $resultFactory;

    protected $resultJsonFactory;

    protected $_resourceconnection;



    public function __construct(

        Context $context,

        \Magento\Framework\Controller\ResultFactory $resultFactory,

        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,

        \Magento\Framework\App\ResourceConnection $_resourceconnection

    ) {

        parent::__construct($context);

        $this->resultFactory = $resultFactory;

        $this->resultJsonFactory = $resultJsonFactory;

        $this->_resourceconnection = $_resourceconnection;

    }

    public function execute()

    {

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        $response = [];

        $days_text = '';

        $shipping_text = '';

        $postcode = trim($this->getRequest()->getParam('postcode'));



        if ($postcode!= '') {

                $resource = $this->_resourceconnection;

                $readConnection = $resource->getConnection('core_read');

                $query_get_zone = "SELECT * FROM `digital_deliveryzones_postcode` WHERE `postcode` = '".$postcode."' LIMIT 1";

                $results_get_zone = $readConnection->fetchAll($query_get_zone);

            if (count($results_get_zone)>0) {

                    foreach ($results_get_zone as $data) {

                        $days_ids = '';
                        $zone_name = '';

                        $deliveryzones_id = $data['zone_id'];
                        $query_zones_data = "SELECT * FROM `digital_deliveryzones` WHERE `status` = 1 AND `deliveryzones_id` = '".$deliveryzones_id."' LIMIT 1";
                        $results_zones_data = $readConnection->fetchAll($query_zones_data);
                        if (count($results_get_zone)>0) {
                            if(isset($results_zones_data['0']['delivery_days']))
                            {
                                $days_ids = rtrim($results_zones_data['0']['delivery_days'], ',');
                            }
                            if(isset($results_zones_data['0']['name']))
                            {
                                $zone_name = $results_zones_data['0']['name'];
                            } 
                        }

                        if($days_ids != '')
                        {

                            $query_get_days = "SELECT * FROM `digital_deliverydays` WHERE `deliverydays_id` IN (".$days_ids.")";

                            $results_get_days = $readConnection->fetchAll($query_get_days);

                            if (count($results_get_days)>0) {

                                $days_text.= '<strong>'.$zone_name.'</strong> - ';

                                $days_text.= 'Every ';

                                foreach ($results_get_days as $day) {

                                    $days_text.= $day['name'].', ';

                                }

                                $days_text = rtrim(trim($days_text), ',');



                            }

                        }



                    $query_get_tierprice = "SELECT * FROM `digital_deliveryzones_tierprice` WHERE `zone_id` = '".$deliveryzones_id."' ";
                    $data_array = $readConnection->fetchAll($query_get_tierprice);
                    if (count($data_array)>0)
                    {
                        foreach ($data_array as $post_item)
                        {

                            if($post_item['cartvalue'] == '0')

                                    {

                                        if(isset($data_array['1']['cartvalue']))

                                        {

                                            $shipping_text.= '<p>$'.$post_item['price'].' for all orders under $'.$data_array['1']['cartvalue'].'</p>';

                                        }

                                    }

                                    else

                                    {

                                            $shipping_text.= '<p>$'.$post_item['price'].' for all orders over $'.$post_item['cartvalue'].'</p>';

                                    }

                        }
                    }



                    }

                

                

                $response = [

                    'status' => 'success',

                    'delivery_text' => $days_text,

                    'shipping_text' => $shipping_text,

                ];

            } else {

                $response = [

                'status' => 'error',

                ];

            }

            

        } else {

            $response = [

                    'status' => 'error',

                ];

        }

        

            $resultJson = $this->resultJsonFactory->create();

            return $resultJson->setData($response);

    }

}

