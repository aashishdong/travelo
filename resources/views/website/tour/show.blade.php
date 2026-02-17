@extends('website.app')
@section('content')


<div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
            <div class="container">
                <h2 class="breadcrumb-title">Our Tour</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="index.html">Home</a></li>
                    <li class="active">Our Tour</li>
                </ul>
            </div>
        </div>
        <div class="blog-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.25s; animation-name: fadeInDown;">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Our Tour</span>
                            <h2 class="site-title">Our Latest Tour &amp; News</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                        
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.25s; animation-name: fadeInUp;">
                            <span class="blog-date">August 25, 2025</span>
                            <div class="blog-item-img">
                                <img src="{{ asset('storage/' . $ts->image) }}" alt="Thumb">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="#"><i class="far fa-user-circle"></i>{{$ts->title}}</a></li>
                                        <li><a href="#"><i class="far fa-comments"></i> 25.5k Comments</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="blog-single.html">{{($ts->title)}}</a>
                                </h4>
                                <a class="theme-btn mt-3" href="blog-single.html">Read More <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
@endsection