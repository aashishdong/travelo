@extends('website.app')
@section('content')
<div class="hero-section">
            <div class="hero-single" style="background-image: url('{{asset('assets/website/img/hero/hero-8.jpg')}}')">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 mx-auto">
                            <div class="hero-content text-center">
                                <div class="hero-content-wrapper">
                                    <h1 class="hero-title">Love Where You're Going</h1>
                                    <p>Book Experiences You'll Want To Tell The World About</p>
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
                    <!-- activity search -->
                    <div class="search-box activity-search">
                        <div class="search-form">
                            <form action="#">
                                <div class="activity-search-wrapper">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Location</label>
                                                <div class="form-group-icon">
                                                    <input type="text" name="location" class="form-control" value="New York, United States">
                                                    <i class="fal fa-earth-americas"></i>
                                                </div>
                                                <p>Where Are You Going?</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <div class="search-form-date">
                                                    <div class="search-form-journey">
                                                        <label>Check In</label>
                                                        <div class="form-group-icon">
                                                            <input type="text" name="journey-date" class="form-control date-picker journey-date hasDatepicker" id="dp1770794835632">
                                                            <i class="fal fa-calendar-days"></i>
                                                        </div>
                                                        <p class="journey-day-name">Thursday</p>
                                                    </div>
                                                    <div class="search-form-return">
                                                        <label>Check Out</label>
                                                        <div class="form-group-icon">
                                                            <input type="text" name="return-date" class="form-control date-picker return-date hasDatepicker" id="dp1770794835633">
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
                                                                <input class="form-check-input" type="radio" value="Single Room" name="room-type" id="room-type4">
                                                                <label class="form-check-label" for="room-type4">
                                                                    Single Room
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" checked="" type="radio" value="Double Room" name="room-type" id="room-type5">
                                                                <label class="form-check-label" for="room-type5">
                                                                    Double Room
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" value="Deluxe Room" name="room-type" id="room-type6">
                                                                <label class="form-check-label" for="room-type6">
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
                    <!-- activity search end -->
                </div>
            </div>
        </div>

        @include('website.include.useable')
    @endsection