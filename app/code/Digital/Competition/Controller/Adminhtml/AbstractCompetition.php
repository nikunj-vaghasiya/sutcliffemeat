<?php
namespace Digital\Competition\Controller\Adminhtml;

use Digital\Competition\Api\Data\CompetitionInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;

/**
 * Class AbstractCompetition
 *
 * @package Digital\Competition\Controller\Adminhtml
 */
abstract class AbstractCompetition extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /* @codingStandardsIgnoreStart */
    const ADMIN_RESOURCE = 'Digital_Competition::competition';
    /* @codingStandardsIgnoreEnd */

    /**
     * Get Coreregistry
     *
     * @var Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var CompetitionInterfaceFactory
     */
    protected $competitionFactory;

    /**
     * AbstractCompetition constructor.
     *
     * @param Context                $context
     * @param Registry               $coreRegistry
     * @param CompetitionInterfaceFactory  $competitionFactory
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        CompetitionInterfaceFactory $competitionFactory
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->competitionFactory = $competitionFactory;
    }

    /**
     * Init action
     *
     * @return $this
     */

    /* @codingStandardsIgnoreStart */
    protected function _initAction()
    {
        $this->_view->loadLayout();
        $this->_setActiveMenu(
            'Digital_Competition::manager'
        )->_addBreadcrumb(
            __('Manage Competition'),
            __('Manage Competition')
        );
        return $this;
    }
    /* @codingStandardsIgnoreEnd */
}
