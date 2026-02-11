@extends('website.app')
@section('content')

        <!-- hero area -->
        <div class="hero-section">
            <div class="hero-single">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 mx-auto">
                            <div class="hero-content text-center">
                                <div class="hero-content-wrapper">
                                    <h1 class="hero-title">Explore The World Together</h1>
                                    <p>Find awesome flight, hotel, tour, car and packages</p>
                                    <div class="hero-img">
                                        <img src="{{asset('assets/website/img/hero/01.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- hero area end -->


        @include('website.home.search')


        @include('website.home.about')


        @include('website.home.features')


        @include('website.home.flight')


        @include('website.home.destination')
        @include('website.include.useable')
    @endsection
