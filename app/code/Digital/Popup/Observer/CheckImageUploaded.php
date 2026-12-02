<?php
namespace Digital\Popup\Observer;

use Digital\Popup\Api\Data\PopupInterface;
use Digital\Popup\Helper\RedundantImageChecker;
use Digital\Popup\Model\ImageField;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * @event digital_popup_delete_commit_after
 * @event digital_popup_save_commit_after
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
        $popup = $observer->getEvent()->getData('popup');
        if ($popup && $popup instanceof PopupInterface) {
            foreach (ImageField::getField() as $field) {
                $this->redundantImageChecker->process($popup->getOrigData($field));
            }
        }
    }
}
