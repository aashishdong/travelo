@extends('front.layouts.app')
@section('title', 'Booking')
@section('content')
<section>
    <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
        style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
        <div class="container">
            @if($tour_name)
            <h2 class="title-breadcrumb">{{$tour_name}}</h2>
            @else
            <h2 class="title-breadcrumb">Booking</h2>

            @endif
        </div>
    </div>
</section>

    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Booking</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>


    <main class="all-section pb-50">
        <div class="container">
            <form action="{{ route('tripBooking') }}" method="get">
                @csrf
                <div class="dtl-dscp mt-30">
                    <h3 class="font-24 mb-20">Personal Information</h3>
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                           
                                <input type="text" class="form-control border" name="name"
                                value=""placeholder="Name">                             
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control border" name="last_name" placeholder="Last Name">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control border" name="email" placeholder="Email">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control border" name="phone" placeholder="Phone">
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control border" name="phone" placeholder="Address">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">

                                <select class="form-control" name="country">
                                    <option class="form-control">--Choose Country--</option>
                                    @foreach (get_all_country() as $key_s => $state)
                                    <option value="{{ $state }}"> {{ $state }}
                                    </option>
                                @endforeach
                                    
                                </select>
                              
                              
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                            <select class="form-control " name="tour_id">
                                <option>--Choose Trek--</option>
                                @foreach ($tours as $tour)
                                    <option value="{{ $tour->id }}" {{ isset($tour_name) && $tour_name == $tour->title ? 'selected' : '' }}>{{ $tour->title }}</option>
                                @endforeach

                            </select>
                            </div>
                            {{-- <div class="input-group mt-3">

                                <input type="text" class="form-control border"
                                 name="tour_name"@if (isset($tour_name)) value="{{ $tour_name }}" @endif 
                                 placeholder="First Name">

                            </div> --}}
                        </div>
                        {{-- {{dd($tour)}} --}}

                        @if($carry_price)
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control border" name="traveller" 
                                @if (isset($carry_price)) value="{{ $carry_price }}" @endif placeholder="Price" readonly>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="text" class="form-control"  id="availabledate" name="availabledate"
                                placeholder="Arrival Date">
                                {{-- <input type="date " class="form-control  border" name="availabledate"
                                    id="availabledate " placeholder="Arrival Date" value=" "> --}}
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                            
        
                                {{-- {{dd($departure_date)}} --}}
                                <input type="text" class="form-control " name="enddate"
                                id="datepicker" placeholder="Departure Date"  @if (isset($departure_date)) value="{{ $departure_date }}" @endif>  
                              
                       
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="input-group mt-3">
                                <input type="date" class="form-control border" name="travellingdate"
                                    placeholder="Duration start to End">
                            </div>
                        </div>
                    
                    </div> --}}

                    <div class="mt-30">
                        <h3 class="font-24 mb-20">Payment Information</h3>

                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" name="credit"
                                        placeholder="Credit Card">
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" name="number"
                                        placeholder="Card Number">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" name="holder_name"
                                        placeholder="Card Holder name">
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" name="cvc" placeholder="CVC">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" id="expire_month" name="expire_month"
                                        placeholder="Expire Month">
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6">
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control border" id="expire_date"  name="expire_date"
                                        placeholder="Expire Date">
                                </div>
                            </div>
                        </div>

                        <div class="form-group form-check mt-4">
                            <label class="form-check-label">
                                <input class="form-check-input" type="checkbox"> I agreed Terms of Services and <a
                                    href="#" class="active-link">Privacy Policy</a>
                            </label>
                        </div>

                        <!--<div class="input-group mt-3">
        <textarea class="form-control border" rows="5" id="comment" placeholder=""></textarea>
        </div>-->

                        <button type="submit" class="btn btn-button ">Continue Booking</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
@stop



@push('scripts')

{{-- 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
    $( function() {
      $( "#datepicker" ).datepicker();
      $( "#availabledate" ).datepicker();
      $( "#expire_date" ).datepicker();

      $( "#expire_month" ).datepicker();

      
      


      
    } );
    </script>
@endpush