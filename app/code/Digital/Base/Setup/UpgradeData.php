<?php

namespace Digital\Base\Setup;

use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Catalog\Model\Category;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;

class UpgradeData implements UpgradeDataInterface
{
    protected $eavSetupFactory;

    public function __construct(
        EavSetupFactory $eavSetupFactory
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function upgrade(
        ModuleDataSetupInterface $setup,
        ModuleContextInterface $context
    ) {
        $eavSetup = $this->eavSetupFactory->create([
            'setup' => $setup
        ]);

        if (version_compare($context->getVersion(), '1.0.1', '<')) {

            $eavSetup->addAttribute(
                Category::ENTITY,
                'dynamic_h1',
                [
                    'type' => 'int',
                    'label' => 'Dynamic H1',
                    'input' => 'boolean',
                    'source' => Boolean::class,
                    'visible' => true,
                    'default' => 0,
                    'required' => false,
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'group' => 'Content',
                    'sort_order' => 121
                ]
            );
        }

        if (version_compare($context->getVersion(), '1.0.2', '<')) {

            $eavSetup->addAttribute(
                Category::ENTITY,
                'category_h1',
                [
                    'type' => 'varchar',
                    'label' => 'Category H1',
                    'input' => 'text',
                    'visible' => true,
                    'required' => false,
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'group' => 'Content',
                    'sort_order' => 122
                ]
            );
        }
    }
}