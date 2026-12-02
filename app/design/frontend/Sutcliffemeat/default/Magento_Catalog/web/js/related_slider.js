define(['jquery','swiperjs','domReady!'], function($, Swiper){
"use strict";
    return function(config, formElement) {
        var swiper = new Swiper('.related-swiper', {
            slidesPerView: 5,
            slidesPerColumn: 3,
            navigation: {
                nextEl: '.related-swiper-next',
                prevEl: '.related-swiper-prev',
            },
            breakpoints: {
              1537: {
                slidesPerView: 5,
                slidesPerColumn: 3,
              },
              1367: {
                slidesPerView: 5,
                slidesPerColumn: 3,
              },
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