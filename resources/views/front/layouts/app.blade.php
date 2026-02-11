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
  <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="js/vendor/jquery-3.6.0.min.js "></script>
  <script src="{{asset('assets/new/js/vendor/jquery-3.6.0.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/popper.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/wow.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/moment.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/lity.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/owl.carousel.min.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/daterangepicker.js')}}"></script>
  <script src="{{asset('assets/new/js/vendor/script.js')}}"></script>
  {{-- <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  <script>

    //------sticky --------//
    $(document).ready(function () {
            // Custom 
            var stickyToggle = function (sticky, stickyWrapper, scrollElement) {
                var stickyHeight = sticky.outerHeight();
                var stickyTop = stickyWrapper.offset().top;
                if (scrollElement.scrollTop() >= stickyTop) {
                    stickyWrapper.height(stickyHeight);
                    sticky.addClass("is-sticky");
                } else {
                    sticky.removeClass("is-sticky");
                    stickyWrapper.height('auto');
                }
            };

            // Find all data-toggle="sticky-onscroll" elements
            $('[data-toggle="sticky-onscroll"]').each(function () {
                var sticky = $(this);
                var stickyWrapper = $('<div>').addClass('sticky-wrapper'); // insert hidden element to maintain actual top offset on page
                sticky.before(stickyWrapper);
                sticky.addClass('sticky');

                // Scroll & resize events
                $(window).on('scroll.sticky-onscroll resize.sticky-onscroll', function () {
                    stickyToggle(sticky, stickyWrapper, $(this));
                });

                // On page load
                stickyToggle(sticky, stickyWrapper, $(window));
            });
        });

    $('.banner-slider').owlCarousel({
      loop: true,
      margin: 0,
      dots: false,
      nav: true,
      navigation:false,
      mouseDrag: false,
      pagination :false,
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

    jQuery(document).ready(function ($) {
      $('.testimonial-slider').owlCarousel({
        loop: true,
        margin: 0,
        dots: false,
        nav: true,
        mouseDrag: false,
        autoplay: true,
        animateOut: 'animate__slideInLeft',
        responsive: {
          0: {
            items: 1
          },
          768: {
            items: 1
          },
          1170: {
            items: 1
          }
        }
      });
    });

    $(document).ready(function() {
    $('.startDate').daterangepicker({
    singleDatePicker: true,
    startDate: moment().subtract(6, 'days')
    });
   });


  var coll = document.getElementsByClassName("collapsible");
  var i;

  for (i = 0; i < coll.length; i++) {
    coll[i].addEventListener("click", function() {
      this.classList.toggle("active");
      var content = this.nextElementSibling;
      if (content.style.maxHeight){
        content.style.maxHeight = null;
      } else {
        content.style.maxHeight = content.scrollHeight + "px";
      } 
    });
  }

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
