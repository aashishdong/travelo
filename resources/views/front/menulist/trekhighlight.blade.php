@extends('front.layouts.app')
@section('title', 'Trek-Highlight')
@section('content')
    <section>
        <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);"
            style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
            <div class="container">
                {{-- <h2 class="title-breadcrumb">Blog</h2> --}}
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">MOST POPULAR FLAGSHIP TREK</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>
    <main class="all-section pt-20 pb-50">
        <div class="container">
            <div class="content-heading">
                <h1 class="title">MOST POPULAR FLAGSHIP TREK</h1>
                <div class="block-note">A Unique Experience For Every Adventurer</div>
            </div>
            <div class="row">
                @include('front.home.popular_list')
           
            </div>
            {{ $popular->links('front.pagination') }}
        </div>

    </main>
@stop
