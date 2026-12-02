<?php
namespace Digital\Careerprocess\Setup;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class InstallSchema implements InstallSchemaInterface
{

    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();
        $tableName = $installer->getTable('digital_careerprogress');

        if (!$installer->tableExists('digital_careerprogress')) {
            $table = $installer->getConnection()
                ->newTable($tableName)
                ->addColumn(
                    'id',
                    Table::TYPE_INTEGER,
                    null,
                    [
                        'identity' => true,
                        'unsigned' => true,
                        'nullable' => false,
                        'primary' => true
                    ],
                    'ID'
                ) ->addColumn(
                    'title',
                    Table::TYPE_TEXT,
                    255,
                    array(
                        'nullable'  => false,
                    ),
                    'Title'
                ) ->addColumn(
                    'short_description',
                    Table::TYPE_TEXT,
                    1000,                    
                    array(
                        'nullable'  => false,
                    ),
                    'Short Description'
                ) 
                ->addColumn(
                    'description',
                    Table::TYPE_TEXT, 
                    1000,                   
                    array(
                        'nullable'  => false,
                    ),
                    'Description'
                )->addColumn(
                    'sort_order',
                    Table::TYPE_INTEGER,
                    null,
                    [],
                    'Sort Order'
                )->addColumn(
                    'status',
                    Table::TYPE_INTEGER,
                    null,
                    [],
                    'Status'
                )->addColumn(
                    'created_at',
                    \Magento\Framework\DB\Ddl\Table::TYPE_TIMESTAMP,
                    null,
                    ['nullable' => false, 'default' => \Magento\Framework\DB\Ddl\Table::TIMESTAMP_INIT],
                    'Created At'
                );
            $installer->getConnection()->createTable($table);
        }
        $installer->endSetup();
    }
}
