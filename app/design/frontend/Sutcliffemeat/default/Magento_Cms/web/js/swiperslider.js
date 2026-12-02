define(['jquery','swiperjs','domReady!'], function($, Swiper){
"use strict";
    return function(config, formElement) {
        var swiper = new Swiper('.recipes-swiper', {
            slidesPerView: 4,
            slidesPerColumn: 3,
            navigation: {
                nextEl: '.recipes-next',
                prevEl: '.recipes-prev',
            },
            breakpoints: {
              1024: {
                slidesPerView: 4,
                slidesPerColumn: 3,
              },
              768: {
                slidesPerView: 3,
                slidesPerColumn: 2,
              },
              640: {
                slidesPerView: 2,
                slidesPerColumn: 1,
              },
              320: {
                slidesPerView: 2,
                slidesPerColumn: 1,
              }
            },
        });
    }
});