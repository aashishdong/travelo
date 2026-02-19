{{-- Desination --}}
@extends('website.app')
@section('content')
    <div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/05.jpg)">
            <div class="container">
                <h2 class="breadcrumb-title">Destination List</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="index-2.html">Home</a></li>
                    <li class="active">Destination</li>
                </ul>
            </div>
        </div>
        <div class="hotel-single py-120">
            <div class="container">
                <div class="listing-wrapper">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="listing-content">
                                <div class="listing-slider owl-carousel owl-theme owl-loaded owl-drag">
                                 <div class="owl-stage-outer">
                                    <div class="owl-stage" style="transform: translate3d(-1663px, 0px, 0px); transition: all; width: 5822px;"><div class="owl-item cloned" style="width: 831.625px;"><img src="assets/img/hotel/single-2.jpg" alt=""></div><div class="owl-item cloned" style="width: 831.625px;"><img src="assets/img/hotel/single-3.jpg" alt=""></div><div class="owl-item active" style="width: 831.625px;"><img src="assets/img/hotel/single-1.jpg" alt=""></div><div class="owl-item" style="width: 831.625px;"><img src="assets/img/hotel/single-2.jpg" alt=""></div><div class="owl-item" style="width: 831.625px;"><img src="assets/img/hotel/single-3.jpg" alt=""></div><div class="owl-item cloned" style="width: 831.625px;"><img src="assets/img/hotel/single-1.jpg" alt=""></div><div class="owl-item cloned" style="width: 831.625px;"><img src="assets/img/hotel/single-2.jpg" alt=""></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><i class="far fa-long-arrow-left"></i></button><button type="button" role="presentation" class="owl-next"><i class="far fa-long-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>
                                <div class="listing-header">
                                    <div class="listing-header-info">
                                        <h4 class="listing-title">{{$ds->title}}</h4>
                                        <p class="listing-location"><i class="far fa-location-dot"></i> {{$ds->meta_keyword}}</p>
                                    </div>
                                    <div class="listing-rate">
                                        <span class="badge"><i class="far fa-star"></i> 5.0</span>
                                        <span class="listing-rate-type">Excellent</span>
                                        <span class="listing-rate-review">(2.5k Reviews)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection