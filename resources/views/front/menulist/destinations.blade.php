@extends('front.layouts.app')
@section('title', 'Destinations')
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
                    <li class="breadcrumb-item active" aria-current="page">Destinations</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>
    <main class="all-section pt-20 pb-50">
        <div class="container">
            <div class="content-heading">
                <h1 class="title">TOP DESTINATIONS</h1>
                <div class="block-note">Make The Most Of Your Himalayan</div>
            </div>
            <div class="row">
                {{-- {{dd($blogs)}} --}}
              
                @include('front.home.destinations_list')
           
            </div>
         
            {{ $destinations->links('front.pagination') }}

            
      

        </div>

    </main>
@stop
