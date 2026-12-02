<?php
namespace Digital\Competition\Observer;

use Digital\Competition\Api\Data\CompetitionInterface;
use Digital\Competition\Helper\RedundantImageChecker;
use Digital\Competition\Model\ImageField;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * @event digital_competition_delete_commit_after
 * @event digital_competition_save_commit_after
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
        $competition = $observer->getEvent()->getData('competition');
        if ($competition && $competition instanceof CompetitionInterface) {
            foreach (ImageField::getField() as $field) {
                $this->redundantImageChecker->process($competition->getOrigData($field));
            }
        }
    }
}
