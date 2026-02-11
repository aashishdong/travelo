@extends('website.app')
      @section('content')
<div class="hero-section">
            <div class="hero-single" style="background: url(assets/img/hero/hero-7.jpg)">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 mx-auto">
                            <div class="hero-content text-center">
                                <div class="hero-content-wrapper">
                                    <h1 class="hero-title">Find Ideal Hotel In Best Price</h1>
                                    <p>Check Out The Best Deals On Over 5,000,000 Hotels Worldwide</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="search-area search-common">
            <div class="container">
                <div class="search-wrapper">
                    <!-- hotel search -->
                    <div class="search-box hotel-search">
                        <div class="search-form">
                            <form action="#">
                                <div class="hotel-search-wrapper">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Destination</label>
                                                <div class="form-group-icon">
                                                    <input type="text" name="destination" class="form-control" value="Reserva Ecologica">
                                                    <i class="fal fa-earth-americas"></i>
                                                </div>
                                                <p>Comuna 1, Argentina</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <div class="search-form-date">
                                                    <div class="search-form-journey">
                                                        <label>Check In</label>
                                                        <div class="form-group-icon">
                                                            <input type="text" name="journey-date" class="form-control date-picker journey-date hasDatepicker" id="dp1770793489277">
                                                            <i class="fal fa-calendar-days"></i>
                                                        </div>
                                                        <p class="journey-day-name">Thursday</p>
                                                    </div>
                                                    <div class="search-form-return">
                                                        <label>Check Out</label>
                                                        <div class="form-group-icon">
                                                            <input type="text" name="return-date" class="form-control date-picker return-date hasDatepicker" id="dp1770793489278">
                                                        </div>
                                                        <p class="return-day-name">Friday</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group dropdown passenger-box">
                                                <div class="passenger-class" role="menu" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <label>Rooms, Guests</label>
                                                    <div class="form-group-icon">
                                                        <div class="passenger-total">
                                                            <span class="passenger-total-room">2</span> Rooms,
                                                            <span class="passenger-total-amount">2</span> Guests
                                                        </div>
                                                        <i class="fal fa-user-tie-hair"></i>
                                                    </div>
                                                    <p class="passenger-class-name">Double Room</p>
                                                </div>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <div class="dropdown-item">
                                                        <div class="passenger-item">
                                                            <div class="passenger-info">
                                                                <h6>Adults</h6>
                                                                <p>12+ Years</p>
                                                            </div>
                                                            <div class="passenger-qty">
                                                                <button type="button" class="minus-btn"><i class="far fa-minus"></i></button>
                                                                <input type="text" name="adult" class="qty-amount passenger-adult" value="2" readonly="">
                                                                <button type="button" class="plus-btn"><i class="far fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown-item">
                                                        <div class="passenger-item">
                                                            <div class="passenger-info">
                                                                <h6>Children</h6>
                                                                <p>2-12 Years</p>
                                                            </div>
                                                            <div class="passenger-qty">
                                                                <button type="button" class="minus-btn"><i class="far fa-minus"></i></button>
                                                                <input type="text" name="children" class="qty-amount passenger-children" value="0" readonly="">
                                                                <button type="button" class="plus-btn"><i class="far fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown-item">
                                                        <div class="passenger-item">
                                                            <div class="passenger-info">
                                                                <h6>Infant</h6>
                                                                <p>Below 2 Years</p>
                                                            </div>
                                                            <div class="passenger-qty">
                                                                <button type="button" class="minus-btn"><i class="far fa-minus"></i></button>
                                                                <input type="text" name="infant" class="qty-amount passenger-infant" value="0" readonly="">
                                                                <button type="button" class="plus-btn"><i class="far fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown-item">
                                                        <div class="passenger-item">
                                                            <div class="passenger-info">
                                                                <h6>Rooms</h6>
                                                            </div>
                                                            <div class="passenger-qty">
                                                                <button type="button" class="minus-btn"><i class="far fa-minus"></i></button>
                                                                <input type="text" name="room" class="qty-amount passenger-room" value="2" readonly="">
                                                                <button type="button" class="plus-btn"><i class="far fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown-item">
                                                        <h6 class="mb-3 mt-2">Room Type</h6>
                                                        <div class="passenger-class-info">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" value="Single Room" name="room-type" id="room-type1">
                                                                <label class="form-check-label" for="room-type1">
                                                                    Single Room
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" checked="" type="radio" value="Double Room" name="room-type" id="room-type2">
                                                                <label class="form-check-label" for="room-type2">
                                                                    Double Room
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" value="Deluxe Room" name="room-type" id="room-type3">
                                                                <label class="form-check-label" for="room-type3">
                                                                    Deluxe Room
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="search-btn">
                                        <button type="submit" class="theme-btn"><span class="far fa-search"></span>Search Now</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- hotel search end -->
                </div>
            </div>
        </div>
        @include('website.include.useable')

        @endsection