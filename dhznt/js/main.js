//Applying roll-over animation on classes using animation.css
$(function(){
      "use strict"; 
    
      $(".primary-btn, .primary-line-btn, .info-box, .post-item").mouseenter(function(event) {
          $(this).addClass("animated pulse");
      });
      
      $(".primary-btn, .primary-line-btn, .info-box, .post-item").on("webkitAnimationEnd mozAnimationEnd oAnimationEnd animationEnd", function(event) {
          $(this).removeClass("animated pulse");
      });
  });

//AOS launch
$(function(){
    "use strict"; 
    AOS.init();
});
                   
//滚动功能已禁用，因为页面已设置为100vh高度

//Responsive button menu
$(document).ready(function () {
  $('.first-button').on('click', function () {
    $('.animated-icon').toggleClass('open');
  });
});


//Slick Slider
$(document).ready(function(){
    $('.promo-slider').slick({
      dots: true,
      infinite: true,
      arrows: false,
      centerMode: true,
      autoplay: true,
      autoplaySpeed: 2000,
      slidesToShow: 3,
      slidesToScroll: 2,
      
      responsive: [
          {
          breakpoint: 1280,
          settings: {
            arrows: false,
            centerMode: true,
            slidesToShow: 3
          }
        },
        {
          breakpoint: 980,
          settings: {
            arrows: false,
            centerMode: true,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 768,
          settings: {
            arrows: false,
            centerMode: true,
            slidesToShow: 1
          }
        }
      ]
    });
    AOS.refresh();
});

// 设置Bootstrap轮播图每5秒自动跳转
$(document).ready(function() {
    'use strict';
    $('#slide-item').carousel({
        interval: 5000, // 5000毫秒 = 5秒
        pause: 'hover', // 鼠标悬停时暂停
        wrap: true, // 循环播放
        keyboard: true // 支持键盘控制
    });
});


