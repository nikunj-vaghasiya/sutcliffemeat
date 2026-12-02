define([
    'Magento_Checkout/js/model/quote',
    'Magento_Ui/js/modal/alert'
], function (quote, alert) {
    'use strict';

    return function (Component) {
        return Component.extend({

            initialize: function () {
                this._super();

                var shippingMethod = quote.shippingMethod();
                var isVirtual = quote.isVirtual();
                var paymentMethod = quote.paymentMethod();

                if (!isVirtual && !shippingMethod && paymentMethod) {
                    console.log('Removing payment because shipping is missing');

                    quote.paymentMethod(null);
                }

                return this;
            },

            selectPaymentMethod: function () {
                console.log("selectPaymentMethod called");
                var shippingMethod = quote.shippingMethod();

                var isVirtual = quote.isVirtual();

                console.log("==============");
                console.log(isVirtual);

                if (isVirtual) {
                    return this._super();
                }

                if (!shippingMethod) {
                    alert({
                        title: 'Shipping Required',
                        content: 'Please select a shipping method before choosing a payment method.'
                    });

                    return false;
                }

                return this._super();
            }
        });
    };
});
