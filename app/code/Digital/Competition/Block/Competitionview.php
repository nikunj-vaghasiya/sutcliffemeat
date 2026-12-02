<?php
namespace Digital\Competition\Block;

use Digital\Competition\Model\ResourceModel\Competition\CollectionFactory as CompetitionCollectionFactory;
use Digital\Competition\Model\CompetitionFactory;
use Magento\Framework\View\Element\Template as Template;

class Competitionview extends Template
{
    /**
     * @var CompetitionCollectionFactory
     */
    protected $competitionCollectionFactory = null;

    /**
     * @var Collection
     */
    protected $competitionCollection;
    protected $templateProcessor;

    /**
     * AbstractSlider constructor.
     *
     * @param Template\Context        $context
     * @param CompetitionCollectionFactory  $competitionCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Competitionhelper         $competitionHelper
     * @param array                   $data
     */
    public function __construct(
        Template\Context $context,
        CompetitionCollectionFactory $competitionCollectionFactory,
        CompetitionFactory $competitionFactory,
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Competition\Helper\Data $competitionHelper,
        \Magento\Widget\Model\Template\Filter $templateProcessor,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->competitionCollectionFactory = $competitionCollectionFactory;
        $this->competitionFactory = $competitionFactory;
        $this->baseHelper = $baseHelper;
        $this->competitionHelper = $competitionHelper;
        $this->templateProcessor = $templateProcessor;
    }

    protected function _prepareLayout() {
        $data = $this->getCompetition();

        $this->pageConfig->getTitle()->set(__($data->getSeoTitle()));
        $this->pageConfig->setDescription(__($data->getSeoDescription()));
        $this->pageConfig->setKeywords(__($data->getSeoKeyword()));
        $this->getLayout()->getBlock('page.main.title')->setPageTitle($data->getName());
        
        return parent::_prepareLayout();
    }

    public function getCompetition()
    {
        $id = $this->getRequest()->getParam("id");
        $collection = $this->competitionFactory->create()->load($id);
        
        return $collection;
    }

    /**
     * Get competition collection
     *
     * @return boolean|Collection
     */
    public function getCompetitionCollection()
    {
        $viewCollection = $this->competitionCollectionFactory ->create();
        $viewCollection->addFieldToSelect('*')->addFieldToFilter("competition_id", $this->getCompetitionId());
        return $viewCollection;
    }

    /**
     * Get Competition ID
     *
     * @return int
     */
    public function getCompetitionId()
    {
        return $this->getRequest()->getParam('id');
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getBaseHelper()
    {
        return $this->baseHelper;
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getCompetitionHelper()
    {
        return $this->competitionHelper;
    }

    public function filterOutputHtml($string) 
    {
        return $this->templateProcessor->filter($string);
    }

    public function pageBanner($image) {
        return $this->getCompetitionCollection();
    }
}
