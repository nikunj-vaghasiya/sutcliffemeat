<?php

namespace Digital\Deliveryzones\Setup;

use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class InstallSchema implements InstallSchemaInterface
{
    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();
        $table  = $installer->getConnection()
            ->newTable($installer->getTable('digital_deliveryzones'))
            ->addColumn(
                'deliveryzones_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                null,
                ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                'Deliveryzones Id'
            )->addColumn(
                'name',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Deliveryzones Name'
            )->addColumn(
                'delivery_days',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Delivery Days'
            )->addColumn(
                'start_time',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Start Time'
            )->addColumn(
                'end_time',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'End Time'
            )->addColumn(
                'cutoff_time',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Cutoff Time'
            )->addColumn(
                'lead_time',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Lead Time'
            )->addColumn(
                'freeshipping_level',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Free Shipping Level'
            )->addColumn(
                'allow_next_day_delivery',
                \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                10,
                ['nullable' => false, 'default' => '2'],
                'Allow Next Day Delivery'
            )->addColumn(
                'status',
                \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                10,
                ['nullable' => false, 'default' => '1'],
                'Status'
            )->addColumn(
                'blockout_dates',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                500,
                ['default' => null],
                'Blockout Dates'
            )->addColumn(
                'allowed_dates',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                500,
                ['default' => null],
                'Allowed Dates'
            );
        $installer->getConnection()->createTable($table);



        $table  = $installer->getConnection()
            ->newTable($installer->getTable('digital_deliveryzones_tierprice'))
            ->addColumn(
                'tierprice_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                null,
                ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                'tierprice Id'
            )->addColumn(
                'zone_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                10,
                ['nullable' => true, 'unsigned' => true],
                'deliveryzones_id of digital_deliveryzones table'
            )->addColumn(
                'cartvalue',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'cartvalue'
            )->addColumn(
                'price',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'price'
            )->addIndex(
                $installer->getIdxName('digital_deliveryzones', ['deliveryzones_id']),
                ['zone_id']
            )->addForeignKey(
                $installer->getFkName(
                    'digital_deliveryzones_tierprice',
                    'zone_id',
                    'digital_deliveryzones',
                    'deliveryzones_id'
                ),
                'zone_id',
                $installer->getTable('digital_deliveryzones'),
                'deliveryzones_id',
                \Magento\Framework\DB\Ddl\Table::ACTION_CASCADE
        );            
        $installer->getConnection()->createTable($table);


        $table  = $installer->getConnection()
            ->newTable($installer->getTable('digital_deliveryzones_postcode'))
            ->addColumn(
                'postcode_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                null,
                ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                'postcode Id'
            )->addColumn(
                'zone_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                10,
                ['nullable' => true, 'unsigned' => true],
                'deliveryzones_id of digital_deliveryzones table'
            )->addColumn(
                'suburb',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'suburb'
            )->addColumn(
                'postcode',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                20,
                ['default' => null],
                'postcode'
            )->addIndex(
                $installer->getIdxName('digital_deliveryzones', ['deliveryzones_id']),
                ['zone_id']
            )->addForeignKey(
                $installer->getFkName(
                    'digital_deliveryzones_postcode',
                    'zone_id',
                    'digital_deliveryzones',
                    'deliveryzones_id'
                ),
                'zone_id',
                $installer->getTable('digital_deliveryzones'),
                'deliveryzones_id',
                \Magento\Framework\DB\Ddl\Table::ACTION_CASCADE
        );            
        $installer->getConnection()->createTable($table);




        $installer->endSetup();

    }

}

