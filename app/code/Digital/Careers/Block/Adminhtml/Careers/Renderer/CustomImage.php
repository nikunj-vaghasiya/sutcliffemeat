<?php
namespace Digital\Careers\Block\Adminhtml\Careers\Renderer;

use Magento\Framework\UrlInterface;

class CustomImage extends \Magento\Framework\Data\Form\Element\AbstractElement
{
    /**
     * @var UrlInterface
     */
    protected $_urlBuilder;

    protected $_isFileType = false;

    /**
     * @param \Magento\Framework\Data\Form\Element\Factory $factoryElement
     * @param \Magento\Framework\Data\Form\Element\CollectionFactory $factoryCollection
     * @param \Magento\Framework\Escaper $escaper
     * @param UrlInterface $urlBuilder
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\Data\Form\Element\Factory $factoryElement,
        \Magento\Framework\Data\Form\Element\CollectionFactory $factoryCollection,
        \Magento\Framework\Escaper $escaper,
        UrlInterface $urlBuilder,
        \Magento\Framework\View\Asset\Repository $assetRepository,
        $data = []
    ) {
        $this->_urlBuilder = $urlBuilder;
        $this->_assetRepository = $assetRepository;
        parent::__construct($factoryElement, $factoryCollection, $escaper, $data);
        $this->setType('file');
    }

    /**
     * Return element html code
     *
     * @return string
     */
    public function getElementHtml()
    {
        $html = '';

        if ((string)$this->getValue()) {
            $url = $this->_getUrl();

            if (!preg_match("/^http\:\/\/|https\:\/\//", $url)) {
                $url = $this->_urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA]) . $url;
            }

            $imageUrl = $this->_getImageUrl($url);
            $html =  '<a href="' . $url . '"';
            if($this->_isFileType){
                $html .= ' target="_blank">';
            }else{
                $html .= ' onclick="imagePreview(\'' . $this->getHtmlId() . '_image\'); return false;" ' . $this->_getUiId('link') . '>';    
            }
            $html .= '<img src="' .
                $imageUrl .
                '" id="' .
                $this->getHtmlId() .
                '_image" title="' .
                $this->getValue() .
                '"' .
                ' alt="' .
                $this->getValue() .
                '" height="32" width="32" class="small-image-preview v-middle"  ' .
                $this->_getUiId() .
                ' />' .
                '</a> ';
        }
        $this->setClass('input-file');
        /*$html .= parent::getElementHtml();
        $html .= $this->_getDeleteCheckbox();*/

        return $html;
    }

    /**
     * Return html code of delete checkbox element
     *
     * @return string
     */
    protected function _getDeleteCheckbox()
    {
        $html = '';
        if ($this->getValue()) {
            $label = (string)new \Magento\Framework\Phrase('Delete Image');
            $html .= '<span class="delete-image">';
            $html .= '<input type="checkbox"' .
                ' name="' .
                parent::getName() .
                '[delete]" value="1" class="checkbox"' .
                ' id="' .
                $this->getHtmlId() .
                '_delete"' .
                ($this->getDisabled() ? ' disabled="disabled"' : '') .
                '/>';
            $html .= '<label for="' .
                $this->getHtmlId() .
                '_delete"' .
                ($this->getDisabled() ? ' class="disabled"' : '') .
                '> ' .
                $label .
                '</label>';
            $html .= $this->_getHiddenInput();
            $html .= '</span>';
        }

        return $html;
    }

    /**
     * Return html code of hidden element
     *
     * @return string
     */
    protected function _getHiddenInput()
    {
        return '<input type="hidden" name="' . parent::getName() . '[value]" value="' . $this->getValue() . '" />';
    }

    /**
     * Get image preview url
     *
     * @return string
     */
    protected function _getUrl()
    {
        return $this->getValue();
    }

    /**
     * Get file indication url
     *
     * @return string
     */
    protected function _getImageUrl($url)
    {
        $mediaUrl = $this->_urlBuilder->getBaseUrl(['_type' => UrlInterface::URL_TYPE_MEDIA]);
        $fileExtension = pathinfo($url,PATHINFO_EXTENSION);
        switch ($fileExtension) {
            case 'doc':
                $url = $this->_assetRepository->getUrl('Digital_Careers::images/doc.png');
                $this->_isFileType = true;
                break;
            case 'pdf':
                $url = $this->_assetRepository->getUrl('Digital_Careers::images/pdf.png');
                $this->_isFileType = true;
                break;
            case 'docx':
                $url = $this->_assetRepository->getUrl('Digital_Careers::images/docx.png');
                $this->_isFileType = true;
                break;
            case 'xls':
                $url = $this->_assetRepository->getUrl('Digital_Careers::images/xls.png');
                $this->_isFileType = true;
                break;
            default:
                $url = $url;
                break;
        }
        return $url;
    }

    /**
     * Return name
     *
     * @return string
     */
    public function getName()
    {
        return $this->getData('name');
    }
}
