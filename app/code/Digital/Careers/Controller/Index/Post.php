<?php
namespace Digital\Careers\Controller\Index;

use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\File\Uploader;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;

class Post extends \Magento\Framework\App\Action\Action
{
    /**
     * Careers Post Data Controller
     *
     * @param Context $context
     * @param Careers $careersFactory
     * @param Data $helper
     * @param Data $baseHelper
     * @param DataPersistorInterface $dataPersistor
     * @param Email $emailHelper
     */
    protected $careersFactory;
    protected $helper;
    protected $baseHelper;
    protected $dataPersistor;
    protected $emailHelper;
    protected $fileUploaderFactory;
    protected $directoryList;
    protected $fileSystem;
    protected $_storeManager;

    public function __construct(
        Context $context,
        Filesystem $fileSystem,
        DirectoryList $directoryList,
        \Digital\Careers\Model\CareersFactory $careersFactory,
        \Digital\Careers\Helper\Data $helper,
        \Digital\Base\Helper\Data $baseHelper,
        DataPersistorInterface $dataPersistor,
        \Digital\Careers\Helper\Email $emailHelper,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
         $this->fileSystem = $fileSystem;
        $this->directoryList = $directoryList;
        $this->careersFactory = $careersFactory;
        $this->helper = $helper;
        $this->baseHelper = $baseHelper;
        $this->dataPersistor = $dataPersistor;
        $this->emailHelper = $emailHelper;
        $this->_storeManager = $storeManager;
    }

    /**
     * Execute Method For Saving Form Data
     *
     * @return void
     */
    public function execute()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->resultRedirectFactory->create()->setPath('*/*/');
        }

        try {
            $params = $this->validatedParams();
            if ($params) {
                $this->dataPersistor->set('careers', $params);
            }

            $contact = $this->careersFactory->create();
            $contact->setData($params);
            $contact->setResume($this->getResumeUrl());
            $contact->setCoverletter($this->getCoverLetterUrl());
            $contact->setCreatedAt(date('Y-m-d H:i:s'));
            $contact->save();

            /* Email send call */
            $this->sendEmail($params);

            $this->messageManager->addSuccessMessage(__(
                'Your enquiry has been submitted and will be responded to as soon as possible.'
            ));

            $this->dataPersistor->clear('careers');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage(__($e->getMessage()));
            $this->dataPersistor->set('careers', $this->getRequest()->getParams());
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__(
                'We can\'t process your request right now. Sorry, that\'s all we know.' . $e->getMessage()
            ));
            $this->dataPersistor->set('careers', $this->getRequest()->getParams());
        }

        return $this->resultRedirectFactory->create()->setPath('*/*/');
    }

    /**
     * Validate Parameters
     *
     * @return array
     * @throws \Exception
     */
    private function validatedParams()
    {
        $request = $this->getRequest();
        if (trim($request->getParam('firstname') ?? '') === '') {
            throw new LocalizedException(__('Enter the First Name and try again.'));
        }
        if (trim($request->getParam('message') ?? '') === '') {
            throw new LocalizedException(__('Enter the comment and try again.'));
        }
        if (false === \strpos($request->getParam('email'), '@')) {
            throw new LocalizedException(__('The email address is invalid. Verify the email address and try again.'));
        }
        if (trim($request->getParam('hideit')) !== '') {
            throw new LocalizedException(__('Sorry, you are not allowed to place contact enquiry. please try later.'));
        }

        if ($request->getParam('g-recaptcha-response') == '') {
                throw new LocalizedException(__('Sorry, you are not allowed to place contact enquiry. please try later.'));
        }


        if ($_FILES['resume']['name']) {
            try {
                // Check for PDF file for resume
                $this->validateFile($_FILES['resume']);
                $uploadDir = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/resume/';
                $this->saveFile('resume', $uploadDir);
                throw new LocalizedException(__('Resume uploaded successfully.'));

                

            } catch (\Exception $e) {
                //throw new LocalizedException(__('Error uploading resume:'));
            }
        }

        if ($_FILES['cover_letter']['name']) {
            try {
                // Check for PDF file for cover letter
                $this->validateFile($_FILES['cover_letter']);
                $uploadDir = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/cover_letter/';
                $this->saveFile('cover_letter', $uploadDir);
                throw new LocalizedException(__('Cover letter uploaded successfully.'));
                
            } catch (\Exception $e) {
                //throw new LocalizedException(__('Error uploading cover letter'));
            }
        }

        /* Validate bad characters */
        $contactDetails = [
            trim($request->getParam('firstname') ?? ''),
            trim($request->getParam('email') ?? ''),
        ];

        if ($this->baseHelper->getBadcharacter($contactDetails)) {
            throw new LocalizedException(
                __('Sorry, you are not allowed to place contact enquiry. please try later.')
            );
        }

        if ($this->baseHelper->isNonEnglishString(trim($request->getParam('firstname') ?? ''))
            || $this->baseHelper->isNonEnglishString(trim($request->getParam('email') ?? ''))
        ) {
            throw new LocalizedException(
                __('Sorry, you are not allowed to place contact enquiry. please try later.')
            );
        }
        /* Validate bad characters */

        return $request->getParams();
    }

    /**
     * Function for Sending Email
     *
     * @param Post $post
     * @return void
     */
    public function sendEmail($post)
    {
        $postObj = new \Magento\Framework\DataObject();
        $postObj->setData($post);
        $resumeFilePath = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/resume/' . $_FILES['resume']['name'];
        $postObj->setData('resume', $resumeFilePath);

        /**/
        $postObj->setData('resume_url', $this->getEmailResumeUrl());
        $postObj->setData('resume_file', $_FILES['resume']['name']);

        if ($this->getCoverLetterUrl() != null) {
                $postObj->setData('cover_letter_url', $this->getEmailCoverLetterUrl());
                $postObj->setData('cover_letter_file', $_FILES['cover_letter']['name']);
            }
        /**/

        $CoverletterFilePath = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/cover_letter/' . $_FILES['cover_letter']['name'];
        $postObj->setData('coverletter', $CoverletterFilePath);
        $toemail = preg_replace('/\s*,\s*/', ',', $this->helper->getRecipientemail() ?? '');
        if (strpos($toemail, ',') !== false) {
            $emails = explode(',', $toemail);
            $toemail = $emails[0];
        }

        $receiverInfo = ['name' => 'Careers Sutcliffe Meats', 'email' => $toemail];
        $senderInfo = ['name' => 'Careers Sutcliffe Meats', 'email' => $toemail];
        $customerInfo = ['name' => $postObj->getName(), 'email' => (trim($postObj->getEmail() ?? ''))];

        /*Email to admin*/
        $this->emailHelper->checkAndSend($postObj, $senderInfo, $receiverInfo);
        /*Email to customer*/
        $this->emailHelper->contactMailSendMethodToCustomer($postObj, $senderInfo, $customerInfo);
    }

    protected function validateFile($file)
    {
        if (isset($file['name']) && $file['name']) {
            $fileInfo = pathinfo($file['name']);
            if ($fileInfo['extension'] !== 'pdf') {
                throw new LocalizedException(__('Only PDF files are allowed.'));
            }
        }
    }

    protected function saveFile($fileInputName, $uploadDir)
    {
        // Create the directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Initialize the file uploader
        $uploader = new Uploader($fileInputName);
        $uploader->setAllowedExtensions(['pdf']);
        $uploader->setAllowRenameFiles(true);
        $uploader->setFilesDispersion(false);
        $result = $uploader->save($uploadDir);
        return 'careers/' . $result['file'];
    } 


     public function getResumeUrl()
    {
        //$resumeFilePath = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/resume/' . $_FILES['resume']['name'];
        //return $resumeFilePath;
        $resumeRelativePath = 'careers/resume/' . $_FILES['resume']['name'];
        return $resumeRelativePath;
    }
    public function getCoverLetterUrl()
    {

        


        if (!empty($_FILES['cover_letter']['name'])) {  // Check if the file name is not empty
    $CoverletterRelativePath = 'careers/cover_letter/' . $_FILES['cover_letter']['name'];
            return $CoverletterRelativePath;
} else {
    return;
}

    }

    public function getEmailResumeUrl()
    {
        //$resumeFilePath = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/resume/' . $_FILES['resume']['name'];
        //return $resumeFilePath;
        $resumeUrl = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . '/careers/resume/' . $_FILES['resume']['name'];
        return $resumeUrl;

    }

    public function getEmailCoverLetterUrl()
    {

        if($_FILES['cover_letter']){
        //$cover_letter = $this->directoryList->getPath(DirectoryList::MEDIA) . '/careers/cover_letter/' . $_FILES['cover_letter']['name'];
        //return $cover_letter;
            $CoverletterRelativePath = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . '/careers/cover_letter/' . $_FILES['cover_letter']['name'];
            return $CoverletterRelativePath;
        }
    }


}
