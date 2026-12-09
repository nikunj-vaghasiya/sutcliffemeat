<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Digital\Base\Block\Theme\Html;
use Magento\Framework\Data\Tree\Node;
use Magento\Framework\Data\Tree\NodeFactory;
use Magento\Framework\Data\TreeFactory;
use Magento\Framework\DataObject;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\View\Element\Template;
/**
 * Html page top menu block
 *
 * @api
 * @since 100.0.2
 */
class Topmenu extends \Magento\Theme\Block\Html\Topmenu{

    const SPECIALS_CATEGORY_ID_NODE = 'category-node-7';

    /**
     * Cache identities
     *
     * @var array
     */
    protected $identities = [];

    /**
     * Top menu data tree
     *
     * @var \Magento\Framework\Data\Tree\Node
     */
    protected $_menu;

    /**
     * @var NodeFactory
     */
    private $nodeFactory;

    /**
     * @var TreeFactory
     */
    private $treeFactory;
    private $baseHelper;

    protected $specialCategory = null;
    /**
     * @param Template\Context $context
     * @param NodeFactory $nodeFactory
     * @param TreeFactory $treeFactory
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        NodeFactory $nodeFactory,
        TreeFactory $treeFactory,
        \Digital\Base\Helper\Data $baseHelper,
        array $data = []
    ) {
        parent::__construct($context, $nodeFactory, $treeFactory, $data);
        $this->nodeFactory = $nodeFactory;
        $this->treeFactory = $treeFactory;
        $this->baseHelper = $baseHelper;
        /*if($this->specialCategory == null) {
            $this->specialCategory = $this->nodeFactory->create(
                [
                    'data' => [
                        'name' => __('Specials'),
                        'id' => 'category-node-specials',
                        'url' => $this->getUrl() . 'special-offers',
                        'has_active' => ($this->getUrl() == $this->getUrl('special-offers')),
                        'is_active' => ($this->getUrl() == $this->getUrl('special-offers')),
                    ],
                    'idField' => 'id',
                    'tree' => $this->treeFactory->create(),
                ]
            );
        }*/
    }

    protected function _getHtml(
        \Magento\Framework\Data\Tree\Node $menuTree,
        $childrenWrapClass,
        $limit,
        array $colBrakes = []
    ) {
        $html = '';

        $children = $menuTree->getChildren();
        $parentLevel = $menuTree->getLevel();
        $childLevel = $parentLevel === null ? 0 : $parentLevel + 1;

        $counter = 1;
        $itemPosition = 1;
        $childrenCount = $children->count();

        $parentPositionClass = $menuTree->getPositionClass();
        $itemPositionClassPrefix = $parentPositionClass ? $parentPositionClass . '-' : 'nav-';
        /** @var \Magento\Framework\Data\Tree\Node $child */
        foreach ($children as $child) {
            /*if($child->getId() == self::SPECIALS_CATEGORY_ID_NODE) {
                $child = $this->specialCategory;
            }*/

            if ($child->getName() == "Rifle Components") {
                $megaMenuClass = "";
            } else {
                $megaMenuClass = "";
            }
            if ($childLevel === 0 && $child->getData('is_parent_active') === false) {
                continue;
            }
            $child->setLevel($childLevel);
            $child->setIsFirst($counter === 1);
            $child->setIsLast($counter === $childrenCount);
            $child->setPositionClass($itemPositionClassPrefix . $counter);
            $outermostClassCode = '';
            $outermostClass = $menuTree->getOutermostClass();

            if ($childLevel == 0 && $outermostClass) {
                $outermostClassCode = ' class="' . $outermostClass . '" ';
                $currentClass = $child->getClass();

                if (empty($currentClass)) {
                    $child->setClass($outermostClass. ' ' . $megaMenuClass);
                } else {
                    $child->setClass($currentClass . ' ' . $outermostClass . ' ' . $megaMenuClass);
                }
            }
            if (is_array($colBrakes) && count($colBrakes) && $colBrakes[$counter]['colbrake']) {
                $html .= '</ul></li><li class="column"><ul>';
            }
            $comingSoon = $this->getComingSoon($child->getId());
            $comingSoonClass = ''; $comingSoonTitle = '';
            /*if($comingSoon == 1 || $childLevel == 1){*/
            if($comingSoon == 1){
                /*if($comingSoon == 1){*/
                    $comingSoonClass = 'coming-soon';
                    $comingSoonTitle = '<sub>Coming Soon</sub>';
                /*}*/
                $href = 'javascript:void(0);';
            }else{
                $href = $child->getUrl();
            }
            $customAttrData = $this->getThumbnailUrl($child->getId());
            $html .= '<li ' . $this->_getRenderedMenuItemAttributes($child) . '>';
            if (($childLevel == 1)) {
            if (isset($customAttrData['image']) && $customAttrData['image'] != '') {
                $html .= '<div class="submenu-img">';
                $html .= '<img loading="lazy" width="70" height="70" decoding="async" src="'.$customAttrData['image'].'" alt="'.$this->escapeHtml($this->getCategoryName($child->getId())).'" title="'.$this->escapeHtml($this->getCategoryName($child->getId())).'">';
                $html .= '</div>';
            }
            }
            $html .= '<a class="level-top'.$comingSoonClass.'" title="'.$child->getName().'" href="' . $href .'" ' . $outermostClassCode . '><span>' . $this->escapeHtml(
                $child->getName()
            ).$comingSoonTitle . '</span></a>' . $this->_addSubMenu(
                $child,
                $childLevel,
                $childrenWrapClass,
                $limit
            ) . '</li>';
            
            $itemPosition++;
            $counter++;
        }
        if (is_array($colBrakes) && count($colBrakes) && $limit) {
            $html = '<li class="column"><ul>' . $html . '</ul></li>';
        }

        return $html;
    }

    protected function _addSubMenu($child, $childLevel, $childrenWrapClass, $limit)
    {
        $html = '';
        if (!$child->hasChildren()) {
            return $html;
        }

        $colStops = [];
        if ($childLevel == 0 && $limit) {
            $colStops = $this->_columnBrake($child->getChildren(), $limit);
        }
        $childCount =  $child->getChildren()->count();
        $nextChildLevel = $childLevel + 1;
        $viewAllText = 'View More';        
        $html .= '<div class="submenu-outer"><div class="submenu-inner cf">';
        $html .= '<ul class="level' . $childLevel . ' ' . $childrenWrapClass . '">';
        $html .= $this->_getHtml($child, $childrenWrapClass, $limit, $colStops); 
        $html .= '</ul>';
        $customAttrData = $this->getImageUrl($child->getId());
        if (($childLevel == 0) && !empty($customAttrData)) {
            /*@codingStandardsIgnoreStart*/
            $html .= '<div class="megamenu-block">';
            if (isset($customAttrData['image']) && $customAttrData['image'] != '') {
                $html .= '<div class="megamenu-img">';
                $html .= '<img loading="lazy" width="412" height="270" decoding="async" src="'.$customAttrData['image'].'" alt="'.$this->escapeHtml($this->getCategoryName($child->getId())).'" title="'.$this->escapeHtml($this->getCategoryName($child->getId())).'">';
                $html .= '</div>';
            }
            if (isset($customAttrData['image_link']) && $customAttrData['image_link'] != '') {
                $html .= '<div class="megamenu-link">';
                $html .= '<a class="action-o secondary" href="'.$customAttrData['image_link'].'" target="_blank" >';
                $html .= '<span class="link-text">Shop Now</span> <span class="link-arrow"></span>';
                $html .= '</a></div>';
            }
            $html .= '</div>';
            /*@codingStandardsIgnoreEnd*/
        }
        $html .= '</div>';
        return $html;
    }

    public function getImageUrl($category_id = '')
    {
        $categoryData = $menuImageUrl = '';
        $catCustomAttrData = [];
        $catCustomAttrData['new_tab'] = false;
        $categoryData = $this->getCategoryData($category_id);
        $image = $categoryData->getThumbnail();
        $menuImageUrl = $categoryData->getImageLink();
        $media_dir = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $baseUrl = $this->_storeManager->getStore()->getBaseUrl();
        
        if ($image) {
             $catCustomAttrData['image'] = $media_dir.'catalog/category/'.$image;
        } else {
             $catCustomAttrData['image'] = $media_dir."catalog/category/no-img-parent-category.png";
        }
        if($menuImageUrl){
            if (strpos($menuImageUrl, 'http') !== false || strpos($menuImageUrl, 'https') !== false) {
                $catCustomAttrData['image_link'] = $categoryData->getImageLink();
                $catCustomAttrData['new_tab'] = true;
            } else {
                $catCustomAttrData['image_link'] = $this->_storeManager->getStore()->getBaseUrl().$menuImageUrl;
                $catCustomAttrData['new_tab'] = false;
            }
        }else {
            $catCustomAttrData['image_link'] = $categoryData->getUrl();
            $catCustomAttrData['new_tab'] = false;
        }
        return $catCustomAttrData;
    }

    public function getThumbnailUrl($category_id = '')
    {
        $categoryData = $menuImageUrl = '';
        $catCustomAttrData = [];
        $catCustomAttrData['new_tab'] = false;
        $categoryData = $this->getCategoryData($category_id);
        $image = $categoryData->getThumbnail();
        $menuImageUrl = $categoryData->getMenuImageLink();
        $media_dir = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $baseUrl = $this->_storeManager->getStore()->getBaseUrl();
        
        if ($image) {
             $catCustomAttrData['image'] = $media_dir."catalog/category/".$image;
        } else {
             $catCustomAttrData['image'] = $media_dir."catalog/category/no-img-child-category.jpg";
        }
        if($menuImageUrl){
            if (strpos($menuImageUrl, 'http') !== false || strpos($menuImageUrl, 'https') !== false) {
                $catCustomAttrData['menu_image_link'] = $categoryData->getMenuImageLink();
                $catCustomAttrData['new_tab'] = true;
            } else {
                $catCustomAttrData['menu_image_link'] = $this->_storeManager->getStore()->getBaseUrl() . $menuImageUrl;
                $catCustomAttrData['new_tab'] = false;
            }
        }else {
            $catCustomAttrData['menu_image_link'] = '';
            $catCustomAttrData['new_tab'] = false;
        }
        return $catCustomAttrData;
    }
    
    public function getCategoryData($category_id = ''){
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $CategoryFactory = $objectManager->get('Magento\Catalog\Model\CategoryFactory');
        $category_id = str_replace('category-node-','',$category_id);
        return $CategoryFactory->create()->load($category_id)->setStore($this->_storeManager->getStore());
    }

    public function getCategoryName($category_id = ''){
        $categoryData = '';
        $categoryData = $this->getCategoryData($category_id);
        return $categoryData->getName();
    }

    
}