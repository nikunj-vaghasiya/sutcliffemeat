<?php
namespace Digital\Suppliers\Observer;

use Digital\Suppliers\Api\Data\SuppliersInterface;
use Digital\Suppliers\Helper\RedundantImageChecker;
use Digital\Suppliers\Model\ImageField;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * @event digital_suppliers_delete_commit_after
 * @event digital_suppliers_save_commit_after
 */
class CheckImageUploaded implements ObserverInterface
{
    /**
     * @var RedundantImageChecker
     */
    private $redundantImageChecker;

    /**
     * CheckingImageUploaded constructor.
     *
     * @param RedundantImageChecker $redundantImageChecker
     */
    public function __construct(
        RedundantImageChecker $redundantImageChecker
    ) {
        $this->redundantImageChecker = $redundantImageChecker;
    }

    /**
     * Dispatch event
     *
     * @param Observer $observer
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function execute(Observer $observer)
    {
        $suppliers = $observer->getEvent()->getData('suppliers');
        if ($suppliers && $suppliers instanceof SuppliersInterface) {
            foreach (ImageField::getField() as $field) {
                $this->redundantImageChecker->process($suppliers->getOrigData($field));
            }
        }
    }
}
