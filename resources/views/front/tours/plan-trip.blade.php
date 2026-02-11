@extends('front.layouts.planapps')
@section('title','Plan Trip')

@section('content')

<section>
    <div class=" inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
        style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
        <div class="container">
            <h2 class="title-breadcrumb">Plan trip</h2>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Plan trip</li>
            </ol>
        </nav>
    </div>
    <div class="underline"></div>
</section>

<main class="all-section pt-20 pb-50">
    <div class="plan-trip-section">
        <div class="container">
            <div class="steps-wrapper">
                <div class="stepwizard col-md-offset-3">
                    <div class="stepwizard-row setup-panel">
                        <div class="stepwizard-step">
                            <a href="#step-1" type="button" class="btn btn-circle btn-default btn-primary"><i
                                    class="fa fa-user-circle" aria-hidden="true"></i></a>
                            <p>WHo</p>
                        </div>
                        <div class="stepwizard-step">
                            <a href="#step-2" type="button" class="btn btn-default btn-circle"
                                disabled="disabled"><i class="fa fa-calendar" aria-hidden="true"></i></a>
                            <p>When </p>
                        </div>
                        <div class="stepwizard-step">
                            <a href="#step-3" type="button" class="btn btn-default btn-circle"
                                disabled="disabled"><i class="fa fa-location-arrow" aria-hidden="true"></i></a>
                            <p>Where </p>
                        </div>
                        <div class="stepwizard-step">
                            <a href="#step-4" type="button" class="btn btn-default btn-circle"
                                disabled="disabled"><i class="fa fa-bed" aria-hidden="true"></i></a>
                            <p>Accommodation </p>
                        </div>
                        
                        <div class="stepwizard-step">
                            <a href="#step-5" type="button" class="btn btn-default btn-circle"
                                disabled="disabled"><i class="fa fa-money" aria-hidden="true"></i></a>
                            <p>Budget </p>
                        </div>
                        <div class="stepwizard-step">
                            <a href="#step-6" type="button" class="btn btn-default btn-circle"
                                disabled="disabled"><i class="fa fa-check" aria-hidden="true"></i></a>
                            <p>Tailor made tour </p>
                        </div>
                    </div>
                </div>

            </div>

            @if(Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
    
            @endif

            {{-- <form role="form" action="" method="post"> --}}
                <form role="form" action="{{route('planTripSubmission')}}" method="post" id ="planform">
                    @csrf
                    <input type="hidden" id="howyoutravelling" name="how_you_travelling" value="">

                <div class=" setup-content" id="step-1" style="">
                    <fieldset>
                        <div class="form-card how-traveling">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>How are you traveling? *</h2>
                                </div>
                                <div class="col-lg-3 how-traveling-wrapper">
                                    <div class="plan-trip-img">
                                        <i class="fas fa-user-alt" aria-hidden="true"></i>
                                        <!-- <img src="img/Tours/Solo.svg" alt=""> -->
                                        <p>Solo</p>
                                    </div>
                                </div>
                                <div class="col-lg-3 how-traveling-wrapper">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/couple.svg" alt=""> -->
                                        <i class="fas fa-user-friends" aria-hidden="true"></i>
                                        <p>Couple</p>
                                    </div>
                                </div>
                                <div class="col-lg-3 how-traveling-wrapper" id="number-select-family">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/Family.svg" alt=""> -->
                                        <i class="fas fa-users" aria-hidden="true"></i>
                                        <p>Family</p>
                                    </div>
                                </div>
                                <div class="col-lg-3 how-traveling-wrapper" id="number-select-group">
                                    <div class="plan-trip-img">
                                        <i class="fas fa-users" aria-hidden="true"></i>
                                        <p>Group</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row select-buttons " id="select-button1">
                                <div class="col-lg-3">
                                    <label for="validationCustom03">Adults:</label>
                                    <select class="form-control" name="no_adult" id="adults">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label for="validationCustom03">Children:</label>
                                    <select class="form-control" name="no_child_family" id="children">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row select-buttons" id="select-button2">
                                <div class="col-lg-3">
                                    <label for="validationCustom03">Group:</label>
                                    <select class="form-control" name="no_group" id="adults">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label for="validationCustom03">Children:</label>
                                    <select class="form-control" name="no_child_group" id="children">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-tertiary1 btn-primary nextBtn float-end step1" type="button">Next</button>
                    </fieldset>
                </div>

                <input type="hidden" id="arrivaldatetype" name="arrivaldatetype" value="">

                <div class=" setup-content" id="step-2" style="display: none;">
                    <fieldset>
                        <div class="form-card arrival-date">
                            <div class="col-lg-12">
                                <h2>Arrival Date *</h2>
                            </div>
                            <div class="row">
                                <div class="col-lg-4  the-dates" id="exact-date">
                                    <div class="plan-trip-img">
                                        <i class="far fa-calendar-check" aria-hidden="true"></i>
                                        <!-- <img src="img/Tours/arrivaldate.svg" alt=""> -->
                                        <p>I have my exact travel date</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 the-dates" id="appo-date">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/arrivaldate.svg" alt=""> -->
                                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                        <p>I have approximate date</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 the-dates" id="decide-later">
                                    <div class="plan-trip-img">
                                        <i class="fas fa-history" aria-hidden="true"></i>
                                        <!-- <img src="img/Tours/arrivaldate.svg" alt=""> -->
                                        <p>I will decide later</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row select-buttons" id="exact-arrival-date">
                                <div class="col-lg-3">
                                    <label for="arrival-date">Arrival Date:</label>
                                    <input type="date" id="arrival" name="arrival-date">
                                </div>
                                <div class="col-lg-3">
                                    <label for="departure date">Depar Date:</label>
                                    <input type="date" id="departure" name="departure-date">
                                </div>
                            </div>
                            <div class="row select-buttons" id="appo-arrival-date">
                                <div class="col-lg-3">
                                    <label for="approximate-date"> Date:</label>
                                    <input type="date" id="arrival" name="approximate-date">
                                </div>
                            </div>
                        </div>


                        <div class="clearfix float-end">
                            <button class="btn btn-tertiary1 btn-primary prevBtn me-2"
                                type="button">Previous</button>
                            <button class="btn btn-tertiary1 btn-primary nextBtn step2" type="button">Next</button>
                        </div>

                       

                    </fieldset>
                </div>
                <div class="setup-content" id="step-3" style="display: none;">

                    <fieldset>
                        <div class="arrival-where">
                            <div class="form-card ">
                                <div class="row d-flex mb-4">
                                    {{-- @foreach ($destinations as $destination) --}}
                                    <div class="col-md-3 checkbox checkbox-wrap position-relative">
                                        <input type="checkbox" name="destination[]" 
                                        value="Nepal">
                                        <div class="inside align-items-center">
                                            <span class="checkmark"></span>
                                            
                                            <h6>Nepal</h6>

                                            {{-- <h6>{{ $destination->title }}</h6> --}}
                                        </div>
                                    </div>
                                    {{-- @endforeach --}}

                                    <div class="col-md-3 checkbox checkbox-wrap position-relative">
                                        <input type="checkbox" name="destination[]" 
                                        value="Tibet">
                                        <div class="inside align-items-center">
                                            <span class="checkmark"></span>
                                            <h6>Tibet</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 checkbox checkbox-wrap position-relative">
                                        <input type="checkbox" name="destination[]" 
                                        value="Bhutan">
                                        <div class="inside align-items-center">
                                            <span class="checkmark"></span>
                                            <h6>Bhutan</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 checkbox checkbox-wrap position-relative">
                                        <input type="checkbox" name="destination[]" 
                                        value="India">
                                        <div class="inside align-items-center">
                                            <span class="checkmark"></span>
                                            <h6>India</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 checkbox checkbox-wrap position-relative">
                                        <input type="checkbox" name="destination[]" 
                                        value="Cambodia">
                                        <div class="inside align-items-center">
                                            <span class="checkmark"></span>
                                            <h6>Cambodia</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix float-end">
                            <button class="btn btn-tertiary1 btn-primary prevBtn me-2"
                                type="button">Previous</button>
                            <button class="btn btn-tertiary1 btn-primary nextBtn step3" type="button">Next</button>
                        </div>
                       
                    </fieldset>
                    
                </div>
                <input type="hidden" id="accommodation" name="accommodation" value="">

                <div class="setup-content" id="step-4" style="display: none;">
                    <fieldset>
                        <div class="form-card accommodation-type">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Preferred accommodation standard **</h2>
                                </div>
                                <!-- <div class="offset-lg-1"></div> -->
                                <div class="col-lg-2 acco-type" id="acco-type-1">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <i class="fas fa-bed" aria-hidden="true"></i>
                                        <p>Basic</p>
                                    </div>
                                </div>
                                <div class="col-lg-2 acco-type" id="acco-type-2">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <i class="fas fa-hotel" aria-hidden="true"></i>
                                        <p>Comfortable</p>
                                    </div>
                                </div>
                                <div class="col-lg-2 acco-type " id="acco-type-3">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <i class="fas fa-utensils" aria-hidden="true"></i>
                                        <p>Luxury</p>
                                    </div>
                                </div>
                                <div class="col-lg-2 acco-type" id="acco-type-4">
                                    <div class="plan-trip-img">
                                        <i class="fas fa-campground" aria-hidden="true"></i>
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <p>Camping</p>
                                    </div>
                                </div>
                                <div class="col-lg-2 acco-type" id="acco-type-5">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                                        <p>Selfbooking</p>
                                    </div>
                                </div>
                                <div class="col-lg-2 acco-type" id="acco-type-6">
                                    <div class="plan-trip-img">
                                        <!-- <img src="img/Tours/acco.png" alt=""> -->
                                        <i class="fas fa-bed" aria-hidden="true"></i>
                                        <p>Acco 6</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 select-texts " id="acco-text-1">
                                    <span>Room with bare essentials with limited food and beverage facilities</span>
                                </div>
                                <div class="col-lg-12 select-texts " id="acco-text-2">
                                    <span>Room with bare essentials with limited food and beverage facilities
                                        2</span>
                                </div>
                                <div class="col-lg-12 select-texts " id="acco-text-3">
                                    <span>Room with bare essentials with limited food and beverage facilities
                                        3</span>
                                </div>
                                <div class="col-lg-12 select-texts" id="acco-text-4">
                                    <span>Room with bare essentials with limited food and beverage facilities
                                        4</span>
                                </div>
                                <div class="col-lg-12 select-texts " id="acco-text-5">
                                    <span>Room with bare essentials with limited food and beverage facilities
                                        5</span>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix float-end">
                            <button class="btn btn-tertiary1 btn-primary prevBtn me-2" type="button">Previous</button>
                            <button class="btn btn-tertiary1 btn-primary nextBtn step4" type="button">Next</button>
                        </div>
                        
                    </fieldset>

                </div>

                <input type="hidden" id="budgettype" name="budgettype" value="">

                <div class="setup-content" id="step-5" style="display: none;">
                    <fieldset>
                        <div class="form-card budget-wrapper">
                            <div class="row">
                                <div class="col-lg-12 budget">
                                    <h2>What is your budget?</h2>
                                    <label for="range">
                                        <input type="range" name="range" id="range" min="0" max="30" step="3"
                                            value="175">
                                    </label>
                                    <output for="range" class="output"> $0</output>
                                    <p>
                                        <label for="amount">Price range:</label>
                                        <input type="text" id="amount" readonly=""
                                            style="border:0; color:#f6931f; font-weight:bold;">
                                    </p>
                                    <div id="slider-range"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Are You Flexible for a Current budget?</h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 budget" id="flexible" data-value="flexible">
                                    <div class="image-contents">
                                        <!-- <img src="img/Tours/Budget-icon.png" alt=""> -->
                                        <i class="fas fa-dollar-sign" aria-hidden="true"></i>
                                    </div>
                                    <p>Yes, I am flexible. Plan the best trip for me.</p>
                                </div>
                                <div class="col-lg-6 budget budget" id="not_flexible" data-value="not flexible">
                                    <div class="image-contents" >
                                        <!-- <img src="img/Tours/Budget-icon.png" alt=""> -->
                                        <i class="fas fa-wallet" aria-hidden="true"></i>
                                    </div>
                                    <p>No, that is my minimum and maximum budget.</p>
                                </div>
                            </div>
                        </div>

                        <div class="clearfix float-end">
                            <button class="btn btn-tertiary1 btn-primary prevBtn me-2" type="button">Previous</button>
                            <button class="btn btn-tertiary1 btn-primary nextBtn step5" type="button">Next</button>
                        </div>
                    </fieldset>

                </div>
                <div class="setup-content" id="step-6" style="display: none;">
                    <fieldset>
                        <div class="form-card form-last">
                            <div class="row">
                                <div class="col-lg-12 looking">
                                    <h3>Trip You are looking for *</h3>
                                    <input type="radio" id="" name="lookingfor" value="Tailor-made tour">
                                    <label for="">Tailor-made tour</label>
                                    <br>
                                    <input type="radio" id="" name="lookingfor" value="Group">
                                    <label for="">Group</label>
                                    <br>
                                </div>
                                <div class="col-lg-12 planning">
                                    <h3>Current phase of your trip planning *</h3>
                                    <input type="radio" id="" name="currentphase" value="I'm still planning my trip">
                                    <label for="">I'm still planning my trip</label>
                                    <br>
                                    <input type="radio" id="" name="currentphase" value="I'm ready to start">
                                    <label for="">I'm ready to start</label>
                                    <br>
                                    <input type="radio" id="" name="currentphase" value="I want to book">
                                    <label for="">I want to book</label>
                                    <div class="form-group ">
                                        <label for="email">Email  *</label>
                                        <input class="form-control"  type="email" name="email" id="email"
                                            rows="5">
                                    </div>
                                    <div class="form-group ">
                                        <label for="phone">Phone  *</label>
                                        <input class="form-control"  type="number" name="contact" id="contact"
                                            rows="5">
                                    </div>
                                    <div class="form-group">
                                        <label for="anyquery">Any additional queries?</label>
                                        <textarea class="form-control" name="anyquery" id="anyquery"
                                            rows="5"></textarea>
                                    </div>
                                
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">How did you hear about us? *</label>
                                        <select class="form-control" id="information_giver" name="information_giver">
                                            <option>Choose One</option>
                                            <option value="Facebook">Facebook</option>
                                            <option  value="Friends">Friends</option>
                                            <option  value="Website">Website</option>
                                            <option  value="Instagram">Instagram</option>
                                            <option  value="Blogs">Blogs</option>
                                            <option  value="Twitter">Twitter</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="clearfix float-end">
                            <button class="btn btn-tertiary1 btn-primary prevBtn me-2" type="button">Previous</button>
                            <button class="btn btn-tertiary1 btn-primary nextBtn lastend" type="submit">Submit</button>
                        </div>

                    
                    </fieldset>

                </div>
            </form>

        </div>
    </div>

</main>
@endsection

@push('js')
<script>
    $('.step1').click(function() {
            var howyoutravel = $(".how-traveling-wrapper").filter(".bg").find('p').text();
            $('input[name="how_you_travelling"]').val(howyoutravel);
            if ($("#howyoutravelling").val() == "") {
                alert('Please Check All Required Fields')
                exit;
            }
        })



        $('.step2').click(function() {
            var arrivaldatetype = $(".the-dates").filter(".bg").attr('id');
            // if($('input[name="arrivaldatetype"]').val()){
            $('input[name="arrivaldatetype"]').val(arrivaldatetype);
            if ($("#arrivaldatetype").val() == "") {
                alert('Please Check All Required Fields')
                exit;
            }
        })

          $('.step3').click(function() {
            var x = $(".arrival-where").find("input[type = 'checkbox']:checked");
            if (x.length < 1) {
                alert("Please Check All Required Fields");
                exit;
            }
        })

        $('.step4').click(function() {
            var accommodation = $(".acco-type").filter(".bg").attr('id');
            $('input[name="accommodation"]').val(accommodation);
            if ($("#accommodation").val() == "") {
                alert('Please Check All Required Fields')
                exit;
            }
        })



         $('.step5').click(function() {
            var budgettype = $(".budget").filter(".bg").find('p').text();
        //    alert(budgettype);
            $('input[name="budgettype"]').val(budgettype);
            if ($("#budgettype").val() == "") {
                alert('Please Check All Required Fields a')
                exit;
            }
        })

        $('.lastend').click(function() {
            if ($("#email").val() == "" ||
                $("#contact").val() == "" ||
                $("#information_giver").val() == ""
                
            ) {
                alert("Please Check All Required Fields");
                return false;
            }

            var x = $(".looking").find("input[type = 'radio']:checked");
            if (x.length < 1) {
                alert("Please Check All Required radio Fields");
                exit;
            }
            var x = $(".planning").find("input[type = 'radio']:checked");
            if (x.length < 1) {
                alert("Please Check All Required planning Fields");
                exit;
            }

        })


            
    </script>

@endpush