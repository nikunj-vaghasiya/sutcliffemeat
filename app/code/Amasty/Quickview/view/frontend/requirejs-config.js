var config = {
    map: {
        '*': {
            'amasty-fancybox' : 'Amasty_Quickview/js/fancybox/jquery.fancybox.min'
        }
    },
    config: {
        mixins: {
            'Magento_Catalog/js/product/view/provider': {
                'Amasty_Quickview/js/product/view/provider': true
            }
        }
    }
};
