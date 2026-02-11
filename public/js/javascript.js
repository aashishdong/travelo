$(document).ready(function () {
  console.log("ready! main.js");
  $(".how-traveling-wrapper").on("click", function () {
    $(".select-buttons").removeClass("show");
    //  if ($(this).hasAttr('#number-select-family')) {
    //      console.log('')
    //  }

    console.log($(this).attr("id"), "id");
    if ($(this).attr("id") == "number-select-family") {
      $("#select-button1").addClass("show");
    }

    if ($(this).attr("id") == "number-select-group") {
      $("#select-button2").addClass("show");
    }
  });

  $(".how-traveling .how-traveling-wrapper").on("click", function (e) {
    $(this).first().addClass("bg");
    $(".how-traveling .how-traveling-wrapper").not(this).removeClass("bg");
  });

  $(".arrival-date .col-lg-4").on("click", function (e) {
    $(this).first().addClass("bg");
    $(".arrival-date .col-lg-4").not(this).removeClass("bg");
  });

  //  arrival-date

  $(".the-dates").on("click", function () {
    $(".select-buttons").removeClass("show");
    //  if ($(this).hasAttr('#number-select-family')) {
    //      console.log('')
    //  }

    console.log($(this).attr("id"), "id");
    if ($(this).attr("id") == "exact-date") {
      $("#exact-arrival-date").addClass("show");
    }

    if ($(this).attr("id") == "appo-date") {
      $("#appo-arrival-date").addClass("show");
    }
  });

  //AccomodationType

  $(".acco-type").on("click", function (e) {
    $(this).first().addClass("bg");
    $(".acco-type").not(this).removeClass("bg");
  });

  $(".acco-type").on("click", function () {
    $(".select-texts").removeClass("show");
    //  if ($(this).hasAttr('#number-select-family')) {
    //      console.log('')
    //  }

    console.log($(this).attr("id"), "id");
    if ($(this).attr("id") == "acco-type-1") {
      $("#acco-text-1").addClass("show");
    }

    if ($(this).attr("id") == "acco-type-2") {
      $("#acco-text-2").addClass("show");
    }
    if ($(this).attr("id") == "acco-type-3") {
      $("#acco-text-3").addClass("show");
    }
    if ($(this).attr("id") == "acco-type-4") {
      $("#acco-text-4").addClass("show");
    }
    if ($(this).attr("id") == "acco-type-5") {
      $("#acco-text-5").addClass("show");
    }
  });

  //  budget

  $(".budget-wrapper .col-lg-6").on("click", function (e) {
    $(this).first().addClass("bg");
    $(".budget-wrapper .col-lg-6").not(this).removeClass("bg");
  });
});

// mobile-menu
$(".hamb_lines").on("click", function (e) {
  $("body").toggleClass("responsive_menu");
});

//  banner-slider
$(".banner-slider").slick({
  infinite: true,
  slidesToShow: 1,
  dots: false,
  arrows: true,
});
//  testimonial-slider
$(".testimonial-slider").slick({
  infinite: true,
  slidesToShow: 1,
  dots: false,
  arrows: true,
});
// reviews-slider
$(".reviews-slider").slick({
  infinite: true,
  slidesToShow: 1,
  dots: false,
  arrows: true,
  // autoplay: true,
  responsive: [
    {
      breakpoint: 991,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
  ],
});

// tour - slider

$(".slider-for").slick({
  slidesToShow: 1,
  arrows: true,
  fade: true,
  autoplay: true,
  asNavFor: ".slider-nav",
});
$(".slider-nav").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  asNavFor: ".slider-for",
  dots: false,
  arrows: false,
  // centerMode: true,
  focusOnSelect: true,
  autoplay: true,
});

(function ($) {
  $(".dropdown-menu a.dropdown-toggle").on("click", function (e) {
    if (!$(this).next().hasClass("show")) {
      $(this)
        .parents(".dropdown-menu")
        .first()
        .find(".show")
        .removeClass("show");
    }
    var $subMenu = $(this).next(".dropdown-menu");
    $subMenu.toggleClass("show");

    $(this)
      .parents("li.nav-item.dropdown.show")
      .on("hidden.bs.dropdown", function (e) {
        $(".dropdown-submenu .show").removeClass("show");
      });

    return false;
  });
})(jQuery);

$(document).ready(function () {
  var navListItems = $("div.setup-panel div a"),
    allWells = $(".setup-content"),
    allNextBtn = $(".nextBtn"),
    allPrevBtn = $(".prevBtn");

  allWells.hide();

  navListItems.click(function (e) {
    e.preventDefault();
    var $target = $($(this).attr("href")),
      $item = $(this);

    if (!$item.hasClass("disabled")) {
      navListItems.removeClass("btn-primary").addClass("btn-default");
      $item.addClass("btn-primary");
      allWells.hide();
      $target.show();
      $target.find("input:eq(0)").focus();
    }
  });

  allPrevBtn.click(function () {
    var curStep = $(this).closest(".setup-content"),
      curStepBtn = curStep.attr("id"),
      prevStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]')
        .parent()
        .prev()
        .children("a");
    prevStepWizard.removeAttr("disabled").trigger("click");
  });

  allNextBtn.click(function () {
    var curStep = $(this).closest(".setup-content"),
      curStepBtn = curStep.attr("id"),
      nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]')
        .parent()
        .next()
        .children("a"),
      curInputs = curStep.find("input[type='text'],input[type='url']"),
      isValid = true;

    $(".form-group").removeClass("has-error");
    for (var i = 0; i < curInputs.length; i++) {
      if (!curInputs[i].validity.valid) {
        isValid = false;
        $(curInputs[i]).closest(".form-group").addClass("has-error");
      }
    }
    nextStepWizard.removeAttr("disabled").trigger("click");
  });

  $("div.setup-panel div a.btn-primary").trigger("click");
});
