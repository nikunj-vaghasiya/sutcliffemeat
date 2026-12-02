require([
    'jquery',
    'jquery/ui',
    'mage/translate',
    'mage/validation',
    'prototype'
], function (jQuery) {
    window.shippingDescrController = {
        updateShippingDescription: function (formId) {
            var form = jQuery('#' + formId);

            form.validate({
                errorClass: 'mage-error'
            });

            if (!form.valid()) {
                return;
            }

            new Ajax.Request($(formId).action, {
                parameters: Form.serialize($(formId), true),
                loaderArea: 'body',
                onCreate: function () {
                    jQuery('body').trigger('processStart');
                },
                onComplete: function () {
                    jQuery('body').trigger('processStop');
                },
                onSuccess: function (response) {
                    if(response.responseJSON.redirect) {
                        window.location.href = response.responseJSON.redirect;
                    } else {
                        window.location.reload();
                    }
                }
            });
        }
    }
});