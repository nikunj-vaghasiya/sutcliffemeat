<?php

namespace Digital\Deliveryzones\Model\Carrier;

use Magento\Quote\Model\Quote\Address\RateRequest;

use Magento\Shipping\Model\Rate\Result;

class Shipping extends \Magento\Shipping\Model\Carrier\AbstractCarrier implements \Magento\Shipping\Model\Carrier\CarrierInterface
{
    /**
     * @var string
     */
    protected $_code = "digitalshipping";

    /**
     * @var \Magento\Shipping\Model\Rate\ResultFactory
     */
    protected $_rateResultFactory;

    /**
     * @var \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory
     */
    protected $_rateMethodFactory;

    protected $_resourceconnection;

    protected $productFactory;

    /**
     * Shipping constructor.
     *
     * @param \Magento\Framework\App\Config\ScopeConfigInterface          $scopeConfig
     * @param \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory  $rateErrorFactory
     * @param \Psr\Log\LoggerInterface                                    $logger
     * @param \Magento\Shipping\Model\Rate\ResultFactory                  $rateResultFactory
     * @param \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory
     * @param array                                                       $data
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory,
        \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory,
        \Magento\Framework\App\ResourceConnection $_resourceconnection,
        \Magento\Catalog\Model\ProductFactory $productFactory,
        \Magento\Checkout\Model\Cart $cart,
        array $data = []
    ) {
        $this->_rateResultFactory = $rateResultFactory;
        $this->_rateMethodFactory = $rateMethodFactory;
        $this->_resourceconnection = $_resourceconnection;
        $this->productFactory = $productFactory;
        $this->cart = $cart;
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
    }

    /**
     * get allowed methods
     *
     * @return array
     */
    public function getAllowedMethods()
    {
        return [$this->_code => $this->getConfigData("name")];
    }

    /**
     *
     * @return float
     */
    private function getShippingPrice()
    {
        $configPrice = $this->getConfigData("price");
        $shippingPrice = $this->getFinalPriceWithHandlingFee($configPrice);
        return $shippingPrice;
    }

    /**
     *
     * @param RateRequest $request
     * @return bool|Result
     */

    public function getconfigValue()
    {
        return $this->getConfigFlag("active");
    }

    public function CheckPostcode($postcode,$suburb)
    {
        $table_data = [];
        $resource = $this->_resourceconnection;
        $readConnection = $resource->getConnection('core_read');
        //$query_get_zone = "SELECT * FROM `digital_deliveryzones_postcode` WHERE `postcode` = '".$postcode."' LIMIT 1";
        $query_get_zone = "SELECT * FROM `digital_deliveryzones_postcode` WHERE `postcode` = '".$postcode."' AND `suburb` = '".$suburb."' LIMIT 1";
        $results_get_zone = $readConnection->fetchAll($query_get_zone);
        if (count($results_get_zone)>0) {
            $table_data = $results_get_zone[0];
        }
        return $table_data;

    }

    public function getDeliveryZoneData($zone_id)
    {
        $table_data_zone = [];
        $resource = $this->_resourceconnection;
        $readConnection = $resource->getConnection('core_read');
        $query = "SELECT * FROM `digital_deliveryzones` WHERE `status` = 1 AND `deliveryzones_id` = '".$zone_id."' LIMIT 1";
        $results = $readConnection->fetchAll($query);
        if (count($results)>0) {
            $table_data_zone = $results[0];
        }
        return $table_data_zone;

    }

    public function getDeliveryDayData($days_ids)
    {
        $table_days = [];
        $resource = $this->_resourceconnection;
        $readConnection = $resource->getConnection('core_read');
        $query = "SELECT * FROM `digital_deliverydays` WHERE `deliverydays_id` IN (".$days_ids.")";
        $results = $readConnection->fetchAll($query);
        if (count($results)>0) {
            foreach ($results as $day)
            {
                $table_days[] = $day['name'];
            }
        }
        return $table_days;

    }

    public function getShippingTierPrice($zone_id, $minSubtotal)
    {
        $table_data_price = [];
        $resource = $this->_resourceconnection;
        $readConnection = $resource->getConnection('core_read');
        $query = "SELECT * FROM `digital_deliveryzones_tierprice` WHERE `zone_id` = '".$zone_id."'";
        $results = $readConnection->fetchAll($query);
        if (count($results)>0) {
            if(is_array($results))
            {
                array_multisort(array_column($results, 'cartvalue'), SORT_DESC, $results);
            }

            foreach ($results as $price_data)
            {
                if($price_data['cartvalue'] == '0')
                {
                    if(isset($results['1']['cartvalue']) && $minSubtotal < $results['1']['cartvalue'])
                    {
                        return $price_data['price'];
                    }
                }
                else
                {
                    
                    if($minSubtotal >= $price_data['cartvalue'])
                    {
                        return $price_data['price'];
                    }
                }
                
            }
        }

    }

    public function getArrangeDeliveryDays($request,$delivery_days,$blockout_dates,$allowed_dates,$start_time,$end_time,$shipping_price,$cutoff_time,
        $shipping_lead_time)
    {
        $dates_array = array();
        $blockout_array = array();
        $final_ship_array = array();

        $current_time = date('H:i');
        $tomorrow = strtolower(date('l', strtotime('+1 day')));
        $today = strtolower(date('l'));

        if ($blockout_dates!='') {
            $blockout_array = explode(',', $blockout_dates);
        }

        $allowed_array = array();
        if ($allowed_dates!='') {
            $allowed_array = explode(',', $allowed_dates);
        }

        $final_lead_time = $shipping_lead_time;


        $cutoff_skip = false;
        if ($cutoff_time !== '' && strtotime($current_time) > strtotime($cutoff_time)) {
            $cutoff_skip = true;
            $final_lead_time += 1;
        }


        // echo $cutoff_time;
        // echo '<br>';

        // if ($cutoff_time != '') {
        //     $current_time = date("H:i");
        //     // echo $current_time;die;
        //     if (strtotime($current_time) > strtotime($cutoff_time)) {
        //         $final_lead_time += 1; // shift lead time forward by one day
        //     }
        // }

        $skip_lead_dates = array();
        if ($final_lead_time > 0) {
            for ($x = 1; $x <= $final_lead_time; $x++) {
                $plus_lead_time = '+'.$x.' day';
                $skip_lead_dates[] = date("Y-m-d", strtotime($plus_lead_time));
            }
        }

        $delivery_days = array_map('strtolower', $delivery_days); // Normalize day names
        $dates_array = [];
        $found = 0;
        $target_count = count($delivery_days); // How many delivery dates we want to collect

        $start = new \DateTime('+1 day'); // Skip today
        $interval = new \DateInterval('P1D');

        $days_collected = new \DatePeriod($start, $interval, 60); // Max cap (avoid infinite loop)

        foreach ($days_collected as $date) {
            if ($found >= $target_count) {
                break;
            }

            $current_day = strtolower($date->format('l'));
            $current_date = $date->format('Y-m-d');

            if (
                in_array($current_day, $delivery_days) &&
                !in_array($current_date, $blockout_array ?? []) &&
                !in_array($current_date, $skip_lead_dates ?? [])
            ) {
                $dates_array[] = $current_date;
                $found++;
            }
        }
        
        if (is_array($allowed_array)) {
             $dates_array = array_merge($dates_array, $allowed_array);   
        }

        $dates_array = array_unique($dates_array);
        sort($dates_array);

        foreach ($dates_array as $date_item) {
            if ($date_item != '') {
                $temp_day_arr['date'] = date('d-m-Y', strtotime($date_item));
                $temp_day_arr['day'] = date('D', strtotime($date_item)); /// D = Tue , l = Tuesday
                $temp_day_arr['start_time'] = $this->convertTimetoReadFormat($start_time);
                $temp_day_arr['end_time'] = $this->convertTimetoReadFormat($end_time);
                $temp_day_arr['shipping_price'] = $shipping_price;
                $final_ship_array[] = $temp_day_arr;
            }
        }
        return $final_ship_array;
    }

    public function getPreOrderDeliveryDays(
        $delivery_days,
        $blockout_dates,
        $allowed_dates,
        $start_time,
        $end_time,
        $shipping_price,
        $preOrderDates,
        $shipping_lead_time,
        $cutoff_time,
        $pre_order_dates
    ) {
        $dates_array = [];
        $final_ship_array = [];

        $blockout_array = array_filter(explode(',', $blockout_dates ?? ''));
        $allowed_array = array_filter(explode(',', $allowed_dates ?? ''));
        $manual_preorder_dates = array_filter(explode(',', $pre_order_dates ?? ''));

        if (!empty($manual_preorder_dates)) {
            $dates_array = $manual_preorder_dates;
        } else {
            $maxPreorder = max($preOrderDates);
            $shippingStartDate = date("Y-m-d", strtotime($maxPreorder));

            foreach ($delivery_days as $day) {
                $next_day = 'next ' . strtolower($day);
                $next_date = date('Y-m-d', strtotime($next_day, strtotime($shippingStartDate)));

                if (!in_array($next_date, $blockout_array)) {
                    $dates_array[] = $next_date;
                }
            }

            if (!empty($allowed_array)) {
                $dates_array = array_merge($dates_array, $allowed_array);
            }
        }

        if (!empty($blockout_array)) {
            $dates_array = array_diff($dates_array, $blockout_array);
        }

        $dates_array = array_unique($dates_array);

        $dates_array = array_filter($dates_array, function ($d) {
            return strtotime($d) !== false;
        });

        usort($dates_array, function ($a, $b) {
            return strtotime($a) <=> strtotime($b);
        });

        foreach ($dates_array as $date_item) {
            $final_ship_array[] = [
                'date' => date('d-m-Y', strtotime($date_item)),
                'day' => date('D', strtotime($date_item)),
                'start_time' => $this->convertTimetoReadFormat($start_time),
                'end_time' => $this->convertTimetoReadFormat($end_time),
                'shipping_price' => $shipping_price
            ];
        }

        return $final_ship_array;
    }

    public function convertTimetoReadFormat($time)
    {
        if($time != '')
        {
            $time24 = $time;
            $timestamp = strtotime($time24);
            return  date("h:i a", $timestamp);
        }
        return;
    }

    public function collectRates(RateRequest $request)
    {
        if (!$this->getConfigFlag("active")) {
            return false;
        }
        date_default_timezone_set("Australia/Sydney");

        /** @var \Magento\Shipping\Model\Rate\Result $result */
        $foundRates = false;

        $shipping_price = '';
        $delivery_days = array();
        $final_dates_array = array();
        $start_time = '';
        $end_time = '';

        $postcode = $request->getDestPostcode();
        $suburb = $request->getDestCity();

        if ($postcode !='' && $suburb !='') {

            $cartItems = $this->cart->getQuote()->getAllVisibleItems();
            $productLeadTimes = [];
            $product_lead_time = 0;
            $isAllPreorder = true;
            $preOrderDates = [];
            $hasPreorder = false;
            $hasNormal = false;
            foreach ($cartItems as $item) {
                $product = $item->getProduct();

                // Handle normal lead_time for delivery calculations
                if ($product->getLeadTime()) {
                    $attr = $product->getResource()->getAttribute('lead_time');
                    if ($attr->usesSource()) {
                        $leadText = $attr->getSource()->getOptionText($product->getLeadTime());
                        $productLeadTimes[] = $leadText;
                    }
                }

                if ($product->getIsPreOrder()) {
                    $hasPreorder = true;
                } else {
                    $hasNormal = true;
                }

                // Check if it's not a pre-order product
                if (!$product->getIsPreOrder()) {
                    $isAllPreorder = false;
                }

                // Collect preorder dates
                if ($product->getPreOrderDate()) {
                    $preOrderDates[] = $product->getPreOrderDate();
                }
            }

            if ($hasPreorder && $hasNormal) {
                // return false;
                $isAllPreorder = true;
            }
            
            if (is_array($productLeadTimes) && count($productLeadTimes) > 0) {
                $product_lead_time = max($productLeadTimes);
            }

            $table_data = $this->CheckPostcode($postcode,$suburb);
            if (count($table_data)>0) {
                $zone_id = trim($table_data['zone_id']);
                if ($zone_id !='') {
                    $zone_data = $this->getDeliveryZoneData($zone_id);
                    if (count($zone_data)>0) {
                        $zone_name = trim($zone_data['name']);
                        $freeshipping_level = trim($zone_data['freeshipping_level']);
                        $cutoff_time = trim($zone_data['cutoff_time']);
                        $shipping_lead_time = trim($zone_data['lead_time']);
                        $start_time = trim($zone_data['start_time']);
                        $end_time = trim($zone_data['end_time']);
                        $days_ids = trim($zone_data['delivery_days']);

                        $blockout_dates = trim($zone_data['blockout_dates'] ?? '');
                        $allowed_dates = trim($zone_data['allowed_dates'] ?? '');
                        $pre_order_dates = trim($zone_data['pre_order_dates'] ?? '');

                        $current_time = date("H").date("i");
                        
                        if ($days_ids!='') {
                            $delivery_days = $this->getDeliveryDayData($days_ids);
                                
                            $minSubtotal = $request->getPackageValueWithDiscount();
                            if($minSubtotal >= $freeshipping_level) {
                                $shipping_price = '0.00'; //over freeshipping_level = free shipping $0.00
                            } else {
                                $shipping_price = $this->getShippingTierPrice($zone_id, $minSubtotal);
                            }

                            if ($product_lead_time != 0 && $product_lead_time) {
                                $shipping_lead_time = $product_lead_time;
                            }

                            if ($isAllPreorder && count($preOrderDates)) {
                                 $final_dates_array = $this->getPreOrderDeliveryDays($delivery_days,$blockout_dates,$allowed_dates,$start_time,$end_time,$shipping_price,$preOrderDates,$shipping_lead_time,$cutoff_time,$pre_order_dates);
                            } else {
                                $final_dates_array = $this->getArrangeDeliveryDays($request,$delivery_days,$blockout_dates,$allowed_dates,$start_time,$end_time,$shipping_price,$cutoff_time,$shipping_lead_time);
                            }
                        }
                    }
                }
            }

            if (is_array($final_dates_array) && count($final_dates_array) > 0) {
                $c = 1;
                $result = $this->_rateResultFactory->create();
                foreach($final_dates_array as $ship_item) {
                    if ($ship_item['shipping_price'] != '') {
                        $method_title = $ship_item['day'].' '.$ship_item['date'].' ('.$ship_item['start_time'] .' - '.$ship_item['end_time'].')';

                        $method = $this->_rateMethodFactory->create();
                        $method->setCarrier($this->_code);
                        $method->setCarrierTitle($this->getConfigData('title'));
                        $method->setMethod($this->_code.'_'.$c);
                        $method->setMethodTitle($method_title);
                        $method->setPrice($ship_item['shipping_price']);
                        $method->setCost($ship_item['shipping_price']);
                        $result->append($method);
                        $c++;
                    }
                }
                
                $foundRates = true;
                return $result;
            }
        }
    }
}