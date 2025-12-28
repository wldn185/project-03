// 쇼핑
var swiper = new Swiper(".mySwiper", {
  slidesPerView: "auto",
  spaceBetween: 10,
  freeMode:true,
  centeredSlides: false,
});
// 리뷰
var swiper2 = new Swiper(".mySwiper2", {
  slidesPerView: 1,
  spaceBetween: 30,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});

// 제이쿼리 
$(document).ready(function(){
  // 찜하기
  let i = 0;
  $('i.bi-heart').on('click',function(){
      if(i==0){
          $(this).attr('class','bi-heart-fill');
          i++;
      }else if(i==1){
          $(this).attr('class','bi-heart');
          i--;
      }

  });

  // 전체메뉴
  const menu = $('.bi-list')
  const can = $('.bi-x-lg');
  const a_gnb = $('.a_gnb');
  menu.on('click', function(){
    a_gnb.animate({
      'left':'0',
    }, 500);
  });
  can.on('click', function(){
    a_gnb.animate({
      'left':'100%',
    }, 500);
  });

  // 하단내비
  const plus = $('.f_more_btn');
  const f_gnb2 = $('.f_gnb2');
  plus.on('click', function(){
    // alert('dafds');
    if(i==0){
      $(this).animate({
        rotate:'45deg',
      }, 500);
      f_gnb2.animate({
        'top':'-170px',
      }, 500);
      i=1;
    }else if(i==1){
      $(this).animate({
        rotate:'-90deg',
      }, 500);
      f_gnb2.animate({
        'top':'-25px',
      }, 500);
      i=0;
    }
  });

  // 탑버튼
  const t_btn = $('.t_btn');
  $(window).scroll(function(){
    let scrollT = $(this).scrollTop();
    if(scrollT <= 100){
      // alert('ddd');
      t_btn.stop().fadeOut();
    }else{
      t_btn.stop().fadeIn();
    }
  });
});