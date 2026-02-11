<!DOCTYPE html>
<html lang="en">

<head>
    @include('front.partials.meta')
    <title>@yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">


<link rel="icon" type="image/x-icon" href="{{asset('assets/icon.svg')}}">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/all.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/animate.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/owl.theme.default.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/lity.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/daterangepicker.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/nav.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/new/css/style.css')}}">
    <link rel="stylesheet" type="text/css" 
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@yield('css')
</head>

<body>

  <!-- header -->
    @include('front.partials.header')
    @yield('content')


  @include('front.partials.footer')


  <a href="#" id="scroll" style="display: none;"><span></span></a>

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js">
    </script>
  <script src="{{asset('assets/new/js/vendor/jquery-3.6.0.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/popper.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/wow.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/moment.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/lity.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/owl.carousel.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/daterangepicker.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/spotlight.bundle.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/theia-sticky-sidebar.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/script.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


  {{-- <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> --}}


  <script>
      $('.banner-slider').owlCarousel({
          loop: true,
          margin: 0,
          dots: false,
          nav: true,
          navigation: false,
          mouseDrag: false,
          pagination: false,
          autoplay: true,
          animateOut: 'animate__slideInLeft',
          responsive: {
              0: {
                  items: 1
              },
              600: {
                  items: 1
              },
              1000: {
                  items: 1
              }
          }
      });


    //   <script>

$('.gallery-slider').owlCarousel({
    loop: true,
    margin: 30,
    dots: false,
    nav: true,
    navigation: true,
    navText: ["<div class='nav-button owl-prev'>‹</div>", "<div class='nav-button owl-next'>›</div>"],
    mouseDrag: false,
    pagination: true,
    autoplay: true,
    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 2
        },
        1000: {
            items: 3
        }
    }
});

window.onscroll = function () {
    myFunction();
    functionclass();
};

var header = document.getElementById("myHeader");
var sticky = header.offsetTop;

function myFunction() {
    if (window.pageYOffset > sticky) {
        header.classList.add("stickys");
        $(".navbar-control").hide();
    } else {
        $(".navbar-control").show();
        header.classList.remove("stickys");
    }
}
const sections = document.querySelectorAll(".tap-section");
const navLi = document.querySelectorAll(".tabs-detail .nav-link");

function functionclass() {
    var current = "";

    sections.forEach((section) = function (section) {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - 60) {
            current = section.getAttribute("id");
        }
    });
    console.log(navLi);
    navLi.forEach((a) = function (a) {
        console.log(a);
        a.classList.remove("active");
        if (a.classList.contains(current)) {
            a.classList.add("active");
        }
    });
};

$(document).on('click', '.tabs-detail .nav-link', function () {
    var str = $(this).attr('href');
    $('html,body').animate({
        scrollTop: $(str).offset().top - 100
    }, 500);
});


$(document).ready(function () {
    $('.startDate').daterangepicker({
        singleDatePicker: true,
        startDate: moment().subtract(6, 'days')
    });
});


let faqs = $(".faq_details");
$(".faq_title").click(function () {
    faqs.slideUp();
    faqs.prev().removeClass("active");
    $(this).next().slideDown();
    $(this).addClass("active");
    return false;
});

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})

// rightSidebar
$(document).ready(function () {
    $('.content-wrap, .rightSidebar')
        .theiaStickySidebar({
            additionalMarginTop: 0
        });
});

</script>

<script>
  $(document).ready(function() {
      $('.content-wrap, .rightSidebar')
          .theiaStickySidebar({
              additionalMarginTop: 0
          });
  });

</script>


<script>
    @if(Session::has('message'))
    toastr.options =
    {
        "closeButton" : true,
        "progressBar" : true
    }
            toastr.success("{{ session('message') }}");
    @endif
  
    @if(Session::has('error'))
    toastr.options =
    {
        "closeButton" : true,
        "progressBar" : true
    }
            toastr.error("{{ session('error') }}");
    @endif
  
    @if(Session::has('info'))
    toastr.options =
    {
        "closeButton" : true,
        "progressBar" : true
    }
            toastr.info("{{ session('info') }}");
    @endif
  
    @if(Session::has('warning'))
    toastr.options =
    {
        "closeButton" : true,
        "progressBar" : true
    }
            toastr.warning("{{ session('warning') }}");
    @endif
  </script>
  

@stack('scripts')