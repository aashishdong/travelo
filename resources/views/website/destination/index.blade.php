@extends('website.app')
@section('content')
<div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
            <div class="container">
                <h2 class="breadcrumb-title">Our Destination</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="index-2.html">Home</a></li>
                    <li class="active">Our Destination</li>
                </ul>
            </div>
        </div>
<div class="row">
    @foreach ($destinations as $destination)
    <div class="col-md-6 col-lg-4">
                        <div class="blog-item wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.25s; animation-name: fadeInUp;">
                            <span class="blog-date">August 25, 2025</span>
                            <div class="blog-item-img">
                                <img src={{asset('assets/website/img/blog/01.jpg')}} alt="Thumb">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="#"><i class="far fa-user-circle"></i> {{$destination->title}}</a></li>
                                        <li><a href="#"><i class="far fa-comments"></i> {{$destination->meta_keyword}}</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="blog-single.html">This website is best</a>
                                </h4>
                                <a class="theme-btn mt-3" href="{{route('destination_show',$destination->id)}}">Read More <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
@endsection