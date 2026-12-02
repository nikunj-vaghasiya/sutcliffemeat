<?php
namespace Digital\Competition\Block;

use Digital\Competition\Model\ResourceModel\Competition\CollectionFactory as CompetitionCollectionFactory;
use Magento\Framework\View\Element\Template as Template;

abstract class AbstractCompetition extends Template
{
    /**
     * @var CompetitionCollectionFactory
     */
    protected $competitionCollectionFactory;

    /**
     * @var Collection
     */
    protected $competitionCollection;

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
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Competition\Helper\Data $competitionHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->competitionCollectionFactory = $competitionCollectionFactory;
        $this->baseHelper = $baseHelper;
        $this->competitionHelper = $competitionHelper;
    }

    /**
     * Get competition collection
     *
     * @return boolean|Collection
     */
    public function getCompetitionCollection()
    {

        if ($this->competitionCollection === null) {
            $competitionCollection = $this->competitionCollectionFactory->create();
            $competitionCollection->addActiveStatusFilter();
            $this->competitionCollection = $competitionCollection;
        }


        return $this->competitionCollection;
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
}
