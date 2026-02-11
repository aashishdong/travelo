@extends('front.layouts.app')
@section('title', $info->title)
@section('content')

    <section>
        <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
            style="background-image:url({{getImage($info->image)}});">
            <div class="container">
                <h2 class="title-breadcrumb">{{$info->title}}</h2>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tours</li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $info->title }}</li>

                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>

    <main class="all-section pt-20 pb-50">

        <div class="container">
            <div class="mt-30">
                <div class="title-widget">
                    <h1 class="font-32 mb-20">{{ $info->title }}</h1>
                </div>
                <p>
                    {!!$info->description!!}
                </p>
         
            </div>

            <div class="row">       
                @foreach ($tourlists as $list)
                <div class="col-12 col-sm-6 col-md-4 mt-20">
                    <div class="popular-wrap d-flex flex-column">
                        <div class="images-holder">
                            <a href="{{route('trip_detail', $list->slug)}}">
                                <figure class="content-image popular-img">
                                    <img src="{{getImage($list->image)}}" alt="{{$list->title}}" class="img-fluid">
                                </figure>
                                <div class="content-holder">
                                    <h4 class="title-text text-center">{{$list->title}}</h4>
                                    <div class="clearfix">
                                        <div class="review float-start mt-10">
                                            @php
                                                $x = \App\Models\Review::where('tour_id', $list->id)->sum('rating');
                                                $y = \App\Models\Review::where('tour_id', $list->id)->count();
                                                if ($y == 0 && $x == 0) {
                                                    $avg = 0;
                                                } else {
                                                    $avg = $x / $y;
                                                }
                                            @endphp
                                            <ul>
                                                @for ($x = 1; $x <= $avg; $x++)
                                                    <li><i class="bi bi-star-fill"></i></li>
                                                @endfor
                                            </ul>
                                        </div>
                                        <div class="review float-end"><small class="text-white">
                                                {{ $list->review->count() }} reviews</small> </div>
                                    </div>
                                </div>
                            </a>

                        </div>
                        <div class="post-holder bg-white pt-20 pb-20 px-2">

                            <div class="clearfix">
                                <div class="t-pp float-start mb-20">
                                    <span>Start</span>
                                    {{ $list->regular_price }} <small>USD</small>
                                </div>
                                <div class="t-pp float-end mb-20">
                                    <span>Duration</span>
                                    {{ $list->days }}
                                </div>
                            </div>

                            <div class="clearfix">
                                <div class="float-start">
                                    <a href="{{ route('trip_detail', $list->slug) }}"
                                        class="btn btn-button btn-tertiary1 mb-20">View Details</a>
                                </div>
                                <div class="float-end">
                                    <a href="{{ route('trip_book', $list->slug) }}" class="btn btn-button mb-20">Book
                                        Now</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
                {{ $tourlists->links('front.pagination') }}

            </div>

      
   

            {{-- <div class="btn-block text-center">
                <a href="#" class="btn btn-button btn-tertiary mt-50"> Explore All </a>
            </div> --}}

        </div>

    </main>
    <!-- footer -->


     
    @stop
