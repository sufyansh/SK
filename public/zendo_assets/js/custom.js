
// preloader
$(window).load(function(){
    $('.preloader').fadeOut(1000); // set duration in brackets    
});

/* HTML document is loaded. DOM is ready. 
-------------------------------------------*/
$(function(){
     let menu = document.querySelector('#menu-icon');
    let navbar = document.querySelector('.nav.navbar-nav.navbar-right');

    menu.onclick = () => {
        navbar.classList.toggle('active');
    };

    window.onscroll = () => {
        navbar.classList.remove('active');
    };
// let header = document.querySelector("header");
// // let menu = document.querySelector("#menu-icon");
// let navbar = document.querySelector(".navbar");

// window.addEventListener("scroll", () => { header.classList.toggle("active", window.scrollY > 0 ); });

// menu.onclick = () => { navbar.classList.toggle("active"); }
// window.onscroll = () => { navbar.classList.remove("active"); }

//   // ------- WOW ANIMATED ------ //
//   wow = new WOW(
//   {
//     mobile: false
//   });
//   wow.init();

  // ------- JQUERY PARALLAX ---- //
  function initParallax() {
    $('#home').parallax("100%", 0.1);
    $('#gallery').parallax("100%", 0.3);
    $('#menu').parallax("100%", 0.2);
    $('#team').parallax("100%", 0.3);
    $('#contact').parallax("100%", 0.1);

  }
  initParallax();

  // HIDE MOBILE MENU AFTER CLIKING ON A LINK
  $('.navbar-collapse a').click(function(){
        $(".navbar-collapse").collapse('hide');
    });

  // NIVO LIGHTBOX
  $('#gallery a').nivoLightbox({
        effect: 'fadeScale',
    });

});

