<?php

namespace Digital\Contactus\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\App\Filesystem\DirectoryList;

class ExportExcel extends \Magento\Backend\App\Action
{
    /**
     * @var _fileFactory
     */
    protected $_fileFactory;

    /**
     * Export Excel Data
     */
    public function execute()
    {
        /*@codingStandardsIgnoreStart*/
        $this->_view->loadLayout(false);
        /*@codingStandardsIgnoreEnd*/
        $fileName = 'contactus.xml';
        $exportBlock = $this->_view->getLayout()
            ->createBlock(\Digital\Contactus\Block\Adminhtml\Contactus\Export::class);
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $this->_fileFactory = $objectManager
            ->create(\Magento\Framework\App\Response\Http\FileFactory::class);
        return $this->_fileFactory->create(
            $fileName,
            $exportBlock->getExcelFile(),
            DirectoryList::VAR_DIR
        );
    }
}
