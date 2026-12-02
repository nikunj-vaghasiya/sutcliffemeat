<?php
namespace Digital\Deliverydays\Setup;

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
            ->newTable($installer->getTable('digital_deliverydays'))
            ->addColumn(
                'deliverydays_id',
                \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                null,
                ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                'Deliverydays Id'
            )
            ->addColumn(
                'name',
                \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                255,
                ['default' => null],
                'Deliverydays Name'
            )->addColumn(
                'sortorder',
                \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                10,
                ['default' => null],
                'Sortorder'
            )->addColumn(
                'status',
                \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                10,
                ['nullable' => false, 'default' => '1'],
                'Status'
            );
        $installer->getConnection()->createTable($table);
        $installer->endSetup();
    }
}
