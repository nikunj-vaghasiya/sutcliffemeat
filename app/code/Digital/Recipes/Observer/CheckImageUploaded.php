<?php
namespace Digital\Recipes\Observer;

use Digital\Recipes\Api\Data\RecipesInterface;
use Digital\Recipes\Helper\RedundantImageChecker;
use Digital\Recipes\Model\ImageField;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * @event digital_recipes_delete_commit_after
 * @event digital_recipes_save_commit_after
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
        $recipes = $observer->getEvent()->getData('recipes');
        if ($recipes && $recipes instanceof RecipesInterface) {
            foreach (ImageField::getField() as $field) {
                $this->redundantImageChecker->process($recipes->getOrigData($field));
            }
        }
    }
}
