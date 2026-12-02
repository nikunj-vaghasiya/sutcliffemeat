<?php
namespace Digital\Deliveryzones\Setup;

use Magento\Framework\Setup\UpgradeSchemaInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\DB\Ddl\Table;

class UpgradeSchema implements UpgradeSchemaInterface
{
    public function upgrade(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();


        if (version_compare($context->getVersion(), '1.0.1', '<')) {
            $setup->getConnection()->addColumn(
                $setup->getTable('digital_deliveryzones'),
                'pre_order_dates',
                [
                    'type' => Table::TYPE_TEXT,
                    'length' => 500,
                    'nullable' => true,
                    'comment' => 'Pre Order Dates'
                ]
            );
        }

        // if (version_compare($context->getVersion(), '1.0.2', '<')) {
        //     $setup->getConnection()->addColumn(
        //         $setup->getTable('digital_deliveryzones'),
        //         'courier_company',
        //         [
        //             'type' => Table::TYPE_TEXT,
        //             'length' => 255,
        //             'nullable' => true,
        //             'comment' => 'Courier Company'
        //         ]
        //     );
        // }

        $setup->endSetup();
    }
}
