/**
 * Extend Magento Catalog product provider
 */

define([], function () {
    'use strict';

    var mixin = {

        /**
         * Add return if checkout is undefined
         */
        getIdentifiers: function () {
            if (typeof window.checkout === 'undefined') return;

            return this._super();
        }

    };

    return function (target) {
        return target.extend(mixin);
    };
});
