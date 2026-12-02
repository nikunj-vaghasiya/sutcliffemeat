<?php
namespace Digital\Deliverydays\Controller\Adminhtml\deliverydays;

use Magento\Backend\App\Action;

/**
 * Class Mass
 */
class MassDelete extends \Magento\Backend\App\Action
{
    /**
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        $itemIds = $this->getRequest()->getParam('deliverydays');
        if (!is_array($itemIds) || empty($itemIds)) {
            $this->messageManager->addError(__('Please select item(s).'));
        } else {
            try {
                foreach ($itemIds as $itemId) {
                    $post = $this->_objectManager->get(\Digital\Deliverydays\Model\Deliverydays::class)->load($itemId);
                    $post->delete();
                }
                $this->messageManager->addSuccess(
                    __('A total of %1 record(s) have been deleted.', count($itemIds))
                );
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
            }
        }
        return $this->resultRedirectFactory->create()->setPath('deliverydays/*/index');
    }
}
