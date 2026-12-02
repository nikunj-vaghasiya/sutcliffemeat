<?php
namespace Digital\Competition\Controller\View;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Digital\Competition\Model\EntryFactory;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\DataObjectFactory;
use Digital\Base\Helper\Data;
use Digital\Competition\Helper\Data as Helper;
use Digital\Competition\Helper\Email as EmailHelper;

class Post extends Action
{
    protected $entryFactory;
    protected $uploaderFactory;
    protected $filesystem;
    protected $dataPersistor;
    protected $resourceModel;
    protected $storeManager;
    protected $dataObjectFactory;
    protected $postObj;
    protected $baseHelper;
    protected $helper;
    protected $emailHelper;

    public function __construct(
        Context $context, 
        EntryFactory $entryFactory, 
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem, 
        DataPersistorInterface $dataPersistor,
        StoreManagerInterface $storeManager, 
        DataObjectFactory $dataObjectFactory,
        Data $baseHelper,
        Helper $helper,
        EmailHelper $emailHelper
    )
    {
        $this->entryFactory = $entryFactory;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
        $this->dataPersistor = $dataPersistor;
        $this->storeManager = $storeManager;
        $this->dataObjectFactory = $dataObjectFactory;
        $this->postObj = $this->dataObjectFactory->create();
        $this->baseHelper = $baseHelper;
        $this->helper = $helper;
        $this->emailHelper = $emailHelper;

        parent::__construct($context);
    }

    public function execute() {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        if ($data) {
            try {
                $params = $this->validatedParams();
                if ($params) {
                    $this->dataPersistor->set('competition_entry', $params);
                }
                
                $uploadedImagePath = $this->uploadImageFile('image');

                if ($uploadedImagePath === false) {
                    // uploadImageFile sets error message internally
                    return $this->_redirect($this->getRequest()->getServer('HTTP_REFERER'));
                } elseif ($uploadedImagePath !== null) {
                    // If upload success, set image path to data
                    $params['image'] = $uploadedImagePath;                    
                    $this->dataPersistor->set('image_url', $uploadedImagePath);
                }
                $model = $this->entryFactory->create();
                $model->setData($params);
                $model->save();
                
                /* Email send call */
                $this->sendEmail($params);
                $this->messageManager->addSuccessMessage(__('Your Competition Entry has been submitted.'));
                $this->dataPersistor->clear('competition_entry');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
                $this->dataPersistor->set('competition_entry', $this->getRequest()->getParams()); 
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error saving form data: ' . $e->getMessage()));
                $this->dataPersistor->set('competition_entry', $this->getRequest()->getParams());
                $resultRedirect->setUrl($this->_redirect->getRefererUrl());
                return $this->_redirect($this->getRequest()->getServer('HTTP_REFERER'));
            }
        } else {
            $this->messageManager->addErrorMessage(__('Invalid form data.'));
        }

        return $this->_redirect($this->getRequest()->getServer('HTTP_REFERER'));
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
        
        if (trim($request->getParam('first_name') ?? '') === '') {
            throw new LocalizedException(__('Enter the First Name and try again.'));
        }
        if (false === \strpos($request->getParam('email'), '@')) {
            throw new LocalizedException(__('The email address is invalid. Verify the email address and try again.'));
        }
        if (trim($request->getParam('store') ?? '') === '') {
            throw new LocalizedException(__('Select the Store and try again.'));
        }
        if (trim($request->getParam('answer') ?? '') === '') {
            throw new LocalizedException(__('Enter the answer and try again.'));
        }
        if ($request->getParam('g-recaptcha-response') == '') {
                throw new LocalizedException(__('Sorry, you are not allowed to place contact enquiry. please try later.'));
        }        

        /* Validate bad characters */
        $entryDetails = [
            trim($request->getParam('first_name') ?? ''),
            trim($request->getParam('email') ?? ''),
        ];

        if ($this->baseHelper->getBadcharacter($entryDetails)) {
            throw new LocalizedException(
                __('Sorry, you are not allowed to competition. please try later.')
            );
        }

        if ($this->baseHelper->isNonEnglishString(trim($request->getParam('first_name') ?? ''))
            || $this->baseHelper->isNonEnglishString(trim($request->getParam('email') ?? ''))
        ) {
            throw new LocalizedException(
                __('Sorry, you are not allowed to competition. please try later.')
            );
        }
        /* Validate bad characters */

        return $request->getParams();
    }

    protected function uploadImageFile($fileInputName)
    {
        $image = $this->getRequest()->getFiles($fileInputName);

        if (isset($image['name']) && $image['name']) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            $fileExtension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
                $this->messageManager->addErrorMessage(__('Invalid file type. Only JPG, JPEG, PNG files are allowed.'));
                return false;
            }

            try {
                $uploader = $this->uploaderFactory->create(['fileId' => $fileInputName]);
                $uploader->setAllowedExtensions($allowedExtensions);
                $uploader->setAllowRenameFiles(true);
                $size = $uploader->getFileSize();
                if($size > 2000000) {
                    $error = true;
                    throw new \Magento\Framework\Exception\LocalizedException(__('File size must be less than 2MB.'));
                }

                $mediaDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
                $result = $uploader->save($mediaDirectory->getAbsolutePath('competition-entry'));

                if (!$result) {
                    $this->messageManager->addErrorMessage(__('File upload failed.'));
                    return false;
                }
                $this->getEmailImageUrl($result['file'], 'competition-entry/' . $result['file']);
                return 'competition-entry/' . $result['file'];
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Image upload failed: ' . $e->getMessage()));
                return false;
            }
        }

        // No file was uploaded
        return null;
    }

    public function getEmailImageUrl($imageName, $imageUrl)
    {
        if ($imageUrl) {
            $imageEmailUrl = $this->storeManager->getStore()->getBaseUrl(
                \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
            ) . ltrim($imageUrl, '/');

            $this->postObj->setData('image_name', $imageName);
            $this->postObj->setData('image_url', $imageEmailUrl);
            return $this;
        }

        return null;
    }


    /**
     * Function for Sending Email
     *
     * @param Post $post
     * @return void
     */
    public function sendEmail($post)
    {
        $this->postObj->setData('competition_name', $post['competition_name']);
        $this->postObj->setData('first_name', $post['first_name']);
        $this->postObj->setData('last_name', $post['last_name']);
        $this->postObj->setData('mobile', $post['mobile']);
        $this->postObj->setData('email', $post['email']);
        $this->postObj->setData('store', $post['store']);
        $this->postObj->setData('answer', $post['answer']);

        $toemail = preg_replace('/\s*,\s*/', ',', $this->helper->getRecipientemail() ?? '');
        
        if (strpos($toemail, ',') !== false) {
            $emails = explode(',', $toemail);
            $toemail = $emails[0];
        }

        $receiverInfo = ['name' => 'Competition', 'email' => $toemail];
        $senderInfo = $this->helper->getEmailIdentity();
        $customerInfo = ['name' => $this->postObj->getFirstName(), 'email' => (trim($this->postObj->getEmail() ?? ''))];
         
        /*Email to admin*/
        $this->emailHelper->checkAndSend($this->postObj, $senderInfo, $receiverInfo);
        /*Email to customer*/
        $this->emailHelper->contactMailSendMethodToCustomer($this->postObj, $senderInfo, $customerInfo);
    }
}
