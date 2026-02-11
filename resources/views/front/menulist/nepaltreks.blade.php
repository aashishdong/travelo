@extends('front.layouts.app')
@section('title', 'Nepal tours')
@section('content')

    <section>
        <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
            style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
            <div class="container">
                <h2 class="title-breadcrumb">Nepal Tours</h2>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nepal Tours</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>

    <main class="all-section pt-20 pb-50">
        <div class="container">
            <div class="content-heading">
                <h1 class="title">Nepal Tours</h1>
                <div class="block-note">Trekking & Tours for the year among the traveler’s choice as we are leading Travel
                    Agencies in Nepal.</div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                @foreach ($nepaltour as $nepal)
                    <div class="col-12 col-sm-6 col-md-4 mt-20">
                        <div class="popular-wrap d-flex flex-column">
                            <div class="images-holder">
                                <a href="{{ url('tour/' . $nepal->slug) }}">
                                    <figure class="content-image popular-img">
                                        <img src="{{ getImage($nepal->image) }}" class="img-fluid">
                                    </figure>
                                    <div class="content-holder">
                                        <h4 class="title-text text-center">{{ $nepal->title }}</h4>
                                        <div class="clearfix">
                                            <div class="review float-start mt-10">
                                            </div>
                                        </div>
                                    </div>
                                </a>

                            </div>
                            <div class="post-holder bg-white pt-20 pb-20 px-2">

                                <div class="clearfix">
                                    <div class="t-pp float-start mb-20">
                                        <span>Start</span>
                                        {{ $nepal->regular_price }}<small> USD</small>
                                    </div>
                                    <div class="t-pp float-end mb-20">
                                        <span>Duration</span>
                                        {{ $nepal->days }} days
                                    </div>
                                </div>

                                <div class="clearfix">
                                    <div class="float-start">
                                        <a href="{{ url('tour/' . $nepal->slug) }}"
                                            class="btn btn-button btn-tertiary1 mb-20 borderall">View Details</a>
                                    </div>
                                    <div class="float-end">
                                        <a href="{{ route('trip_book', $nepal->slug) }}"
                                            class="btn btn-button mb-20 borderall">Book
                                            Now</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
                {{ $nepaltour->links('front.pagination') }}

            </div>
        </div>
    </main>
@stop
