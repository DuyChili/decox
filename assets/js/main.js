var App = {
  scrollHeader: function () {
    function toggleHeaderScrolled() {
      if (jQuery(window).scrollTop() > 100) {
        jQuery('#header_site').addClass('scrolled');
      } else {
        jQuery('#header_site').removeClass('scrolled');
      }
    }
    // Gọi khi vừa load trang
    toggleHeaderScrolled();
    // Gọi mỗi khi scroll
    jQuery(window).on('scroll', function () {
      toggleHeaderScrolled();
    });
  },
  sliderInit: function () {
    if (jQuery('.featured_cate').length) {
      var splide = new Splide('.featured_cate', {
        type: 'loop',
        perPage: 1,
        autoWidth: true,
        autoScroll: {
          speed: 0.5,
        },
        arrows: true,
        pagination: false,
        breakpoints: {
          991: {
            perPage: 1,
          },
        }
      });
      splide.mount(window.splide.Extensions);
    }
    jQuery('.slider_podcast').slick({
      dots: false,
      infinite: true,
      speed: 1500,
      arrows: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      variableWidth: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.podcast__arrows .prev_arrow',
      nextArrow: '.podcast__arrows .next_arrow',
    });
    jQuery('.slider_design').slick({
      dots: false,
      infinite: true,
      speed: 1500,
      arrows: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      variableWidth: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.design__arrows .prev_arrow',
      nextArrow: '.design__arrows .next_arrow',
    });
    jQuery('.slider_events').slick({
      dots: false,
      infinite: true,
      speed: 1500,
      arrows: true,
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.event__arrows .prev_arrow',
      nextArrow: '.event__arrows .next_arrow',
      responsive: [
        {
          breakpoint: 991,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
          }
        },
      ]
    });
    jQuery('.slider_explore').slick({
      dots: false,
      infinite: true,
      speed: 1500,
      arrows: true,
      rows: 2,
      slidesPerRow: 5,
      autoplay: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.explore__arrows .prev_arrow',
      nextArrow: '.explore__arrows .next_arrow',
      responsive: [
        {
          breakpoint: 991,
          settings: {
            rows: 2,
            slidesPerRow: 2,
          }
        },
      ]
    });
    jQuery('.slider_partner').slick({
      dots: false,
      infinite: true,
      speed: 1500,
      arrows: true,
      rows: 2,
      slidesPerRow: 6,
      autoplay: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.partner__arrows .prev_arrow',
      nextArrow: '.partner__arrows .next_arrow',
      responsive: [
        {
          breakpoint: 991,
          settings: {
            rows: 2,
            slidesPerRow: 2,
          }
        },
      ]
    });
    jQuery('.project_slider').slick({
      dots: true,
      infinite: false,
      speed: 1500,
      arrows: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 5000,
      pauseOnFocus: false,
      pauseOnHover: false,
      prevArrow: '.project__arrows .prev_arrow',
      nextArrow: '.project__arrows .next_arrow',
    });
  },
  menuMobile: function () {
    jQuery('.hamburger_btn').click(function (e) {
      e.preventDefault();
      jQuery('.hamburger-icon').toggleClass('open');
      jQuery('#menu_mobile').toggleClass('open');
      jQuery('.overlay_menu').toggleClass('is-active');
    });
    jQuery('.overlay_menu').click(function () {
      jQuery('.hamburger-icon').removeClass('open');
      jQuery('#menu_mobile').removeClass('open');
      jQuery('.overlay_menu').removeClass('is-active');
    });
    jQuery('#menu_mobile .menu_site li.menu-item-has-children').click(function (e) {
      e.stopPropagation();
      jQuery(this).toggleClass('show_submenu');
      jQuery(this).find('>.sub-menu').stop().slideToggle('fast');
    });
  },
};
jQuery(document).ready(function () {
  App.scrollHeader();
  App.sliderInit();
  App.menuMobile();
  Fancybox.bind("[data-fancybox]", {
    // Your custom options
  });


});