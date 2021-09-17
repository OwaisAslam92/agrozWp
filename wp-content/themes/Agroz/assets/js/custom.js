var sw = $(window).width();
var sh = $(window).height();

$(window).on('load', function () {
    //scroll window to the top
    $(window).scrollTop(0);

    //loader init
    setTimeout(function () {
        $(".loader-first").fadeOut("slow");
        $('html').removeClass('loadjs');
        //Initiallize Animate On Scroll

    }, 2000);

    //Initiallize Animate On Scroll
    setTimeout(() => {
        AOS.init({
            offset: (jQuery(window).height() * .05)
        });
    }, 3000);

    if ($(document).find('img').hasClass('svg-convert')) {
        $('.svg-convert').svgConvert({
            onComplete: function () { }
        });
    }

});

function fontResizer() {
    var perc = parseInt(sw) / 118.9375;
    $('body').css('font-size', perc);
}

$(window).on('resize orientation', function () {
    sw = $(window).width();
    sh = $(window).height();
    if (sh < 450 && sw > 480 && sw < 820) {
        $('#portrait-warnning').css('display', 'flex');
    } else {
        $('#portrait-warnning').css('display', 'none');
    }

    setTimeout(function () {
        if (sw > 1025) {

            if ((sw < 1400) && (sw > 1300) && (sh > 900)) {

            } else {
                fontResizer();
            }
        }
    }, 1000);
});

$(window).scroll(function () {
    var header1 = $('#header');
    var sticky1 = 0;
    //if (sw < 767) {
    if (window.pageYOffset > sticky1) {
        header1.addClass('sticky');
        // console.log('added')
    } else {
        header1.removeClass('sticky');
    }
    //}
});

function playSound(crunch) {
    document.getElementById(crunch).play();
};

$(document).ready(function () {

    var touchoffset = 0;

    if (sw < 767) {
        touchoffset = 50;
    }
    //zoom effect
    $('.magnify-image').magnify({
        'mobileCloseEvent': 'click',
        // Width of the image displayed inside the magnifying lens
        'magnifiedWidth': null,
        // Height of the image displayed inside the magnifying lens
        'magnifiedHeight': null,

        'touchBottomOffset': touchoffset,
    });



    //close menu
    $(document).click(function () {
        $('html').removeClass('open-menu');
        $('.toggle-menu').removeClass('open');
        $('.right--nav').removeClass('active');
        $('.navigation').removeClass('active');
    });
    //Happiness section slider
    var swiper = new Swiper(".js-happiness", {
        slidesPerView: 3,
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            992: {
                slidesPerView: 2
            },
            767: {
                slidesPerView: 1
            }
        }
    });
    var swiper = new Swiper(".testimonail-slider", {
        slidesPerView: 3,
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            992: {
                slidesPerView: 2
            },
            767: {
                slidesPerView: 1
            }
        }
    });
    //Custom scroller initializer
    $(".scroll-content").mCustomScrollbar({
        theme: "dark",
    });



    //Menu Toggle function
    $('.toggle-menu').click(function (e) {
        e.stopPropagation();
        $('html').toggleClass('open-menu');
        $(this).toggleClass('open');
        $('.right--nav').toggleClass('active');
        $('.navigation').toggleClass('active');
        //Remove sticky header
     // $('header').removeClass('sticky');
    });

});