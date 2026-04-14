
var currentTab = 0;

    function showTab(t) {
        var e = document.getElementsByClassName("tab");
        e[t].style.display = "block", 0 == t ? (document.getElementById("prevBtn").style.display = "none", document.getElementById("signupBtn2").style.display = "none", document.getElementById("nextBtn").style.display = "inline") : document.getElementById("prevBtn").style.display = "inline", t == e.length - 1 ? (document.getElementById("nextBtn").style.display = "none", document.getElementById("signupBtn2").style.display = "inline") : document.getElementById("nextBtn").innerHTML = "Next"
    }
    
    function nextPrev(t) {
        var e = document.getElementsByClassName("tab");
        if (1 == t && !validateForm()) return !1;
        e[currentTab].style.display = "none", showTab(currentTab += t)
    }
    
    function validateForm() {
        var t, e, a = !0;
        for (t = document.getElementsByClassName("tab")[currentTab].getElementsByTagName("input"), e = 0; e < t.length; e++) "" == t[e].value && (t[e].className += " invalid", a = !1);
        return a
    }

$(".package-slider").owlCarousel({
    loop: false,
    margin: 0,
    nav:true,
    navText: ['<i class="fas fa-arrow-left"></i>', '<i class="fas fa-arrow-right"></i>'],
    dots: true,
    autoplay:false,
    autoplayTimeout:3000,
    autoplayHoverPause:true,
        responsive:{
            0:{
                items:1,
                nav: false
            },
            
            575:{
                items:1
            },
            768:{
                items:2
            },
            1200: {
                items:3,
                dots: true,
                nav: false
            },
            1366: {
                items: 3,
                dots: false
            }
        }        
    });

$(".main-package .package-slider .package .package-body ul").slimScroll({
        height: "300px",
        color: "#e4e6ee"
    });



$('.testi-slider').slick({
         dots: true,
         arrows:false,
         infinite: false,
         speed: 300,
         slidesToShow: 2,
         slidesToScroll: 2,
         responsive: [
            {
            breakpoint: 1024,
            settings: {
            slidesToShow: 2,
            slidesToScroll: 2,
            infinite: false,
            dots: true
         }
         },
         {
         breakpoint: 600,
         settings: {
         slidesToShow: 2,
         slidesToScroll: 2
         }
         },
         {
         breakpoint: 480,
         settings: {
         slidesToShow: 1,
         slidesToScroll: 1
         }
         }
         // You can unslick at a given breakpoint now by adding:
         // settings: "unslick"
         // instead of a settings object
         ]
      });

// AOS.init();


 if($(window).width() <= 991){
        if(('.responsive-slider-1').length != 0){
            $('.responsive-slider-1').addClass('owl-carousel owl-theme');
            $('.responsive-slider-1').owlCarousel({
                loop:false,
                nav:false,
                dots: true,
                autoplay:false,
                autoplayTimeout:4000,
                autoplayHoverPause:true,
                mouseDrag: true,
                responsiveClass:false,
                margin:0,
                responsive:{
                    0:{
                        items:1
                    },
                    575:{
                        items:2
                    },
                    991:{
                        items:3
                    }
                }
            });
        }
    }


    
    