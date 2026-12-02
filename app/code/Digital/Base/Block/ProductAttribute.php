<?php

namespace Digital\Base\Block;



use Magento\Framework\View\Element\Template;

use Magento\Framework\App\ResourceConnection;

use Magento\Eav\Model\Config;

use Magento\Catalog\Model\ProductFactory;

use Magento\Framework\Registry;



class ProductAttribute extends Template

{

    protected $_resourceConnection;

    protected $_eavConfig;

    protected $storeManager;

    protected $_productFactory;

    protected $_coreRegistry;



    public function __construct(

        Template\Context $context,

        ResourceConnection $resourceConnection,

        \Magento\Store\Model\StoreManagerInterface $storeManager,

        ProductFactory $productFactory,

        Registry $coreRegistry,

        Config $eavConfig,

        array $data = []

    ) {

        $this->_resourceConnection = $resourceConnection;

        $this->_eavConfig = $eavConfig;

        $this->storeManager = $storeManager;

        $this->_productFactory = $productFactory;

        $this->_coreRegistry = $coreRegistry;

        parent::__construct($context, $data);

    }



    public function getCurrentProduct()

    {

        return $this->_coreRegistry->registry('current_product');

    }



    public function getAttributeOptionsData($product, $attributeCode)

    {

        $connection = $this->_resourceConnection->getConnection();

        $tableName = $this->_resourceConnection->getTableName('amasty_amshopby_option_setting');



        $attributeData = $product->getData($attributeCode);

        $optionsData = [];



        if ($attributeData) {

            $attributeValues = explode(',', $attributeData);

            foreach ($attributeValues as $attributeValue) {

                $attributeText = $product->getResource()

                    ->getAttribute($attributeCode)

                    ->getFrontend()

                    ->getOption($attributeValue);

                $select = $connection->select()

                    ->from($tableName)

                    ->where('value = ?', $attributeValue);

                $result = $connection->fetchRow($select);



                if ($result) {

                    $optionsData[] = [

                        'label' => $attributeText,

                        'value' => $attributeValue,

                        'data' => $result,

                    ];

                }

            }



            return $optionsData;

        } else {



            return false;

        }

    }



    public function getMediaUrl() {

        $mediaUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;

    }

}

