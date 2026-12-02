define([
    "uiComponent",
    'jquery',
    'mage/url'
], function (
    Component,
    $,
    url
) {
    'use strict';

    return Component.extend({
        initialize: function () {
            this._super();

            var self = this;

            $(document).on('change', "[name='postcode']", function () {
                var postcode = this.value;

                var cityDropdown = $("[name='city']");
                cityDropdown.empty();
                cityDropdown.append('<option value="">Please select suburb</option>');  // Default message

                $('#same_day_no').remove();

                $('body').trigger('processStart');

                if (postcode.length > 0) {
                    $.ajax({
                        url: url.build('dynamicsuburb/index/city'), 
                        data: { postcode: postcode }, 
                        type: 'GET',
                        success: function (response) {
                            $('body').trigger('processStop');
                            if (response.city && response.cities && response.cities.length > 0) {
                                $("[name='city']").val(response.city);
                                $.each(response.cities, function (index, city) {
                                    var option = $('<option></option>')
                                        .val(city.value) 
                                        .text(city.label); 
                                    cityDropdown.append(option);
                                });

                                // sessionStorage.setItem('selectedCity', 'Please select suburb');
                                // sessionStorage.setItem('availableCities', JSON.stringify(response.cities));
                                sessionStorage.setItem('availableCities', JSON.stringify(response.cities));

                                $('#same_day_no').remove();
                            } else {
                                cityDropdown.empty();
                                cityDropdown.append('<option value="">Please select suburb</option>');  // Default message

                                var noDeliveryMessage = '<div class="same-day-no del-msg" id="same_day_no">' +
                                    '<p>Sorry, unfortunately we don’t currently deliver to your suburb.</p>' +
                                    '<p>Check our <a href="' + url.build('store-locator') + '">store locations</a> to see which store is closest to you.</p>' +
                                    '</div>';

                                // Insert the message after the city dropdown
                                cityDropdown.after(noDeliveryMessage);
                            }
                        },
                        error: function () {
                            $('body').trigger('processStop');
                            cityDropdown.empty();
                        }
                    });
                } else {
                    $('body').trigger('processStop');
                    $('#same_day_no').remove();
                }
            });

            $(document).ready(function () {

                console.log("Checking sessionStorage...");

                var storedCity = sessionStorage.getItem('selectedCity');
                var storedCities = sessionStorage.getItem('availableCities');

                console.log("Stored City: ", storedCity);
                console.log("Stored Cities: ", storedCities);

                // ---------- REPLACED YOUR setTimeout WITH THIS ----------
                function waitForCityDropdown(callback) {
                    var interval = setInterval(function () {
                        var cityDropdown = $("[name='city']");
                        if (cityDropdown.length > 0) {
                            clearInterval(interval);
                            callback(cityDropdown);
                        }
                    }, 200);
                }

                waitForCityDropdown(function (cityDropdown) {
                    if (storedCities) {

                        console.log("Populating dropdown...");
                        var cities = JSON.parse(storedCities);

                        cityDropdown.empty();
                        cityDropdown.append('<option value="">Please select suburb</option>');

                        $.each(cities, function (index, city) {
                            console.log("Appending city: ", city.label);
                            var option = $('<option></option>')
                                .val(city.value)
                                .text(city.label);
                            cityDropdown.append(option);
                        });

                        cityDropdown.val(storedCity).change();

                        setTimeout(function () {
                            cityDropdown.trigger('change');
                        }, 100);
                    }
                });
                // --------------------------------------------------------

                $(document).on('change', "[name='city']", function () {
                    var selectedCity = $(this).val();
                    console.log("City changed to: ", selectedCity);
                    sessionStorage.setItem('selectedCity', selectedCity);
                });

            });
        },
    });
});
