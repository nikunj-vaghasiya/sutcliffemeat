define(['jquery'], function ($) {
    'use strict';
    
    return function (config, element) {
        $(element).on('click', function () {
            var action = config.action;
            var input = $(this).parent().find("input.qty");
            var currentValue = parseFloat(input.val()) || 1;
            var newValue = action === "+" ? currentValue + 1 : Math.max(1, currentValue - 1);

            input.val(newValue).trigger('change');
        });
    };
});
