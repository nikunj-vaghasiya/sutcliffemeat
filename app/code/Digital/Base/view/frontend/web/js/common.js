require(['jquery'], function($) {
	var globalWidthVar = jQuery(window).width(),
        globalHeightVar = jQuery(window).height();

    jQuery(document).ready(function() {
    	var url = window.location.href,
        urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");

    	scrollToTop();
    	addStickyClass();

       /*$(".video-container .video-preview img").click(function(){
            var video = $(this).siblings("#video-player")[0]; // Use siblings() and [0] to get the DOM element
            $(this).hide();
            video.style.display = "block";
            video.play();
        });*/

        /* main page height **************/
            jQuery(window).bind('resize load', function () {
                jQuery('main.page-main').addClass('container_main');
                var get_header = $("header").height();
                var get_footer = $("footer").height();
                var get_inner_banner = $(".category-top-section").height();  
                var get_breadcrumbs = $(".breadcrumbs").height();
                var get_window = $(window).height();
                var get_height = get_window - get_header - get_footer - get_inner_banner - get_breadcrumbs;
                $(".container_main").css("min-height", get_height + 'px');
            });
        /* && main page height **************/    
        $(".products-links .f_links ul li.more-list").each(function(){
            $(".products-links .f_links ul li.more-list").click(function(){
                $(this).toggleClass("active").prevUntil("li.stop").slideToggle();
                if ($(this).hasClass("active")) {
                    $(this).children("a").text("Less -");
                } else {
                    $(this).children("a").text("More +");
                }
            });
        });

        jQuery(".nav-sections-item-content .navigation > ul > li").hover(
            function() {
                jQuery("body").addClass("menu_active");
            },
            function() {
                jQuery("body").removeClass("menu_active");
            }
        );

    	if (globalWidthVar <= 1023) {
            jQuery('.footer_content .footer-menu .f_box h3').click(function() {
                var closest_ele = jQuery(this).closest('.f_box');
                closest_ele.siblings().removeClass('active');
                closest_ele.toggleClass('active');
                closest_ele.siblings().find('.f_links').slideUp();
                closest_ele.find('.f_links').slideToggle();
            });
        }

        /* Footer links Active Class start */
        jQuery(function() {
            jQuery('.header-right .store-links li a').each(function() {
                if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                    jQuery(this).parent('li').addClass('active');
                }
            });

            jQuery('.f_box .f_links li a').each(function() {
                if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                    jQuery(this).parents('li').addClass('active');
                }
            });
        });
        /* Footer links Active Class end */

        /* mega menu start*/
        if(jQuery(window).width() < 1200){
            jQuery('.navigation ul.level0').closest('li.parent').prepend('<span class="level0-ico-corner"></span>');
            jQuery('.navigation ul.level1').closest('li.parent').prepend('<span class="level1-ico-corner"></span>');

            jQuery.each(jQuery(".navigation > ul > li > span.level0-ico-corner"), function(index, value) {
                jQuery(this).bind('click touchend', function(e) {
                    if (jQuery(this).parent("li").children("div").length) {
                        jQuery(this).parent("li").siblings().find(".level0.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").siblings().find(".level0-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").find(".level0.submenu").slideToggle("slow");
                        jQuery(this).toggleClass("ui-state-active");
                        e.stopPropagation();
                        return false;
                    }
                });
            });

            jQuery.each(jQuery(".navigation > ul > li > div > div >  ul > li > span.level1-ico-corner"), function(index, value) {
                jQuery(this).bind('click touchend', function(e) {
                    if (jQuery(this).parent("li").children("div").length) {
                        jQuery(this).parent("li").siblings().find(".level1.submenu").slideUp(500, "swing");
                        jQuery(this).parent("li").siblings().find(".level1-ico-corner").removeClass('ui-state-active');
                        jQuery(this).parent("li").find(".level1.submenu").slideToggle("slow");
                        jQuery(this).toggleClass("ui-state-active");
                        e.stopPropagation();
                        return false;
                    }
                });
            });

            jQuery('.navigation li > a').on('click',function(e) {
                if (jQuery(this).attr('href') != '') {
                    e.preventDefault();
                    window.location.href = jQuery(this).attr('href');
                    e.stopImmediatePropagation();
                    return false;
                }
            });

            jQuery('.navigation .nav-mob-close').on('click', function(){
                jQuery('html').removeClass("nav-open nav-before-open");
                jQuery('.level0-ico-corner').removeClass('ui-state-active');
                jQuery('.level1-ico-corner').removeClass('ui-state-active');
            });
        }
        /* mega menu end */
    });

    function addStickyClass(){
        if(jQuery(window).width() >= 768){
            jQuery(window).scroll(function (event) {
                var headerheight=parseInt(jQuery('header').height());
                if(jQuery(window).scrollTop() > headerheight) {
                    jQuery('body ,header').addClass('header-sticky');
                }else{
                    jQuery('body ,header').removeClass('header-sticky');
                }
            });
        } else{
            if(jQuery(this).scrollTop() > 40){
                jQuery(".header-top-main").addClass('sticky');
            } else {
                jQuery(".header-top-main").removeClass('sticky');
            }
        }
    }

    function scrollToTop() {
        jQuery(window).scroll(function() {
            if (jQuery(this).scrollTop() > 100) {
                jQuery('.back-to-top').fadeIn();
            } else {
                jQuery('.back-to-top').fadeOut();
            }
        });
        if (jQuery(this).scrollTop() > 100) {
            jQuery('.back-to-top').fadeIn();
        } else {
            jQuery('.back-to-top').fadeOut();
        }

        jQuery('.back-to-top').click(function() {
            jQuery('html, body').animate({
                scrollTop: 0
            }, 500);
            return false;
        });
    }

});