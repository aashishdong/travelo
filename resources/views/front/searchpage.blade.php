@extends('front.layouts.app')
@section('title', 'Search')
@section('content')
    <section>
        <div class="parallax inner-header"
            data-bg-img="background-image:url({{ asset('assets/gravity/assets/banner/nepal-banner.jpg') }})"
            style="background-image:url({{ asset('assets/gravity/assets/banner/nepal-banner.jpg') }});">
        </div>
    </section>
    <main class="all-section pt-20 pb-50">
        <div class="container">
            @if (count($search) > 0)
                <div class="row">
                    @foreach ($search as $tour)
                        <div class="col-12 col-sm-6 col-md-4 mt-20">
                            <div class="popular-wrap d-flex flex-column">
                                <div class="images-holder">
                                    <a href="{{ route('trip_detail', $tour->slug) }}">
                                        <figure class="content-image popular-img">
                                            <img src="{{ getImage($tour->image) }}" alt="" class="img-fluid">
                                        </figure>
                                        <div class="content-holder">
                                            <h4 class="title-text text-center">{{ $tour->title }}</h4>
                                            <div class="clearfix">
                                                <div class="review float-start mt-10">

                                                    @php
                                                        $x = \App\Models\Review::where('tour_id', $tour->id)->sum('rating');
                                                        $y = \App\Models\Review::where('tour_id', $tour->id)->count();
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
                                                <div class="review float-end"><small class="text-white"> 94 reviews</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                </div>
                                <div class="post-holder bg-white pt-20 pb-20 px-2">

                                    <div class="clearfix">
                                        <div class="t-pp float-start mb-20">
                                            <span>Start</span>
                                            {{ $tour->regular_price }} <small>USD</small>
                                        </div>
                                        <div class="t-pp float-end mb-20">
                                            <span>Duration</span>
                                            {{ $tour->days }} Days
                                        </div>
                                    </div>

                                    <div class="clearfix">
                                        <div class="float-start">
                                            <a href="{{ route('trip_detail', $tour->slug) }}"
                                                class="btn btn-button btn-tertiary1 mb-20">View Details</a>
                                        </div>
                                        <div class="float-end">
                                            <a href="{{ route('trip_book', $tour->slug) }}" class="btn btn-button mb-20">Book Now</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-4 mt-20"style="margin: auto;margin-top: 98px;">
                        <div class="popular-wrap ">
                            <div class="post-holder ">
                                <div class="content-holder">
                                    <h4 class="title-text text-center">!! Sorry !!</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        @endif
    </main>
@stop
