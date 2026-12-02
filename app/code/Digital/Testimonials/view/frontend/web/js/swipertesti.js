define(['jquery','swiperjs','domReady!'], function($, Swiper){
"use strict";
    return function(config, formElement) {
        var swiper = new Swiper('.testimonial-wrapper', {
            slidesPerView: 4,
            slidesPerColumn: 4,
            navigation: {
                nextEl: '.testimonial-next',
                prevEl: '.testimonial-prev',
            },
            breakpoints: {
              1441: {
                slidesPerView: 4,
                slidesPerColumn: 4,
              },
              1024: {
                slidesPerView: 3,
                slidesPerColumn: 4,
              },
              768: {
                slidesPerView: 2,
                slidesPerColumn: 2,
              },
              640: {
                slidesPerView: 1,
                slidesPerColumn: 1,
              },
              320: {
                slidesPerView: 1,
                slidesPerColumn: 1,
              }
            },
        });
    }
});