<?php
namespace Digital\Careerprocess\Setup;

use Magento\Framework\Setup\UpgradeSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class UpgradeSchema implements UpgradeSchemaInterface{
	public function upgrade(SchemaSetupInterface $setup, ModuleContextInterface $context){
		if (version_compare($context->getVersion(), '1.0.2') < 0) {
			$setup->startSetup();
			$setup->getConnection()->addColumn(
			$setup->getTable('digital_careerprogress'),
			'store_view',
			['type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
			'length' => '255',
			'nullable' => false,
			'after'	=> 'status',
			'comment' => 'Store View']);
			$setup->endSetup();
		}
		$installer = $setup;
       	$installer->startSetup();
       	if (version_compare($context->getVersion(), '1.0.6', '<')) {
            $this->addDisplayColumns($setup);
        }
	}

	public function addDisplayColumns(SchemaSetupInterface $setup){
		$setup->getConnection()->addColumn(
            $setup->getTable('digital_careerprogress'),
            'display_on',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_INTEGER,
                null,
                'nullable' => false,
                'comment' => 'Display Process on Page'
            ]
        );
	}
}