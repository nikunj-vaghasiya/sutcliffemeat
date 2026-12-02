<?php
namespace Digital\Competitionentrie\Controller\Index;

use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;

class Post extends \Magento\Framework\App\Action\Action
{
    /**
     * Contactus Post Data Controller
     *
     * @param Context $context
     * @param Contactus $contactusFactory
     * @param Data $helper
     * @param Data $baseHelper
     * @param DataPersistorInterface $dataPersistor
     * @param Email $emailHelper
     */
    protected $competitionentrieFactory;
    protected $helper;
    protected $baseHelper;
    protected $dataPersistor;
    protected $emailHelper;

    public function __construct(
        Context $context,
        \Digital\Competitionentrie\Model\CompetitionentrieFactory $competitionentrieFactory,
        \Digital\Competitionentrie\Helper\Data $helper,
        \Digital\Base\Helper\Data $baseHelper,
        DataPersistorInterface $dataPersistor,
        \Digital\Competitionentrie\Helper\Email $emailHelper
    ) {
        parent::__construct($context);
        $this->competitionentrieFactory = $competitionentrieFactory;
        $this->helper = $helper;
        $this->baseHelper = $baseHelper;
        $this->dataPersistor = $dataPersistor;
        $this->emailHelper = $emailHelper;
    }

    /**
     * Execute Method For Saving Form Data
     *
     * @return void
     */
    public function execute()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->resultRedirectFactory->create()->setPath('*/');
        }

        try {
            $params = $this->validatedParams();
            if ($params) {
                $this->dataPersistor->set('competition_entrie', $params);
            }

            $contact = $this->competitionentrieFactory->create();
            $contact->setData($params);
            $contact->setCreatedAt(date('Y-m-d H:i:s'));
            $contact->save();

            /* Email send call */
            $this->sendEmail($params);

            $this->messageManager->addSuccessMessage(__(
                'Your enquiry has been submitted and will be responded to as soon as possible.'
            ));

            $this->dataPersistor->clear('competition_entrie');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage(__($e->getMessage()));
            $this->dataPersistor->set('competition_entrie', $this->getRequest()->getParams());
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__(
                'We can\'t process your request right now. Sorry, that\'s all we know.' . $e->getMessage()
            ));
            $this->dataPersistor->set('competition_entrie', $this->getRequest()->getParams());
        }

        return $this->resultRedirectFactory->create()->setPath('*/');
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
        $toemail = preg_replace('/\s*,\s*/', ',', $this->helper->getRecipientemail() ?? '');
        if (strpos($toemail, ',') !== false) {
            $emails = explode(',', $toemail);
            $toemail = $emails[0];
        }

        $receiverInfo = ['name' => 'Sutcliffe Meat', 'email' => $toemail];
        $senderInfo = $this->helper->getEmailIdentity();
        $customerInfo = ['name' => $postObj->getName(), 'email' => (trim($postObj->getEmail() ?? ''))];

        /*Email to admin*/
        $this->emailHelper->checkAndSend($postObj, $senderInfo, $receiverInfo);
        /*Email to customer*/
        $this->emailHelper->contactMailSendMethodToCustomer($postObj, $senderInfo, $customerInfo);
    }
}
