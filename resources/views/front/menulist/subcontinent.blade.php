@extends('front.layouts.app')
@section('title','Destinations')
@section('content')

<section>
    <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
        style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
        <div class="container">
            <h2 class="title-breadcrumb">Sub Continent</h2>
        </div>
    </div>
</section>

{{-- {{dd($nepaltour)}} --}}
    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sub Continent</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>

    <main class="all-section pt-20 pb-50">

        <div class="container">
            <div class="row"> 



                <section class="all-section desti-seciton pt-30 pb-50">
                    <div class="container">
                        <div class="content-heading">
                            <h1 class="title">Destinations </h1>
                            <div class="block-note">Trekking & Tours for the year among the traveler’s choice as we are leading Travel
                              Agencies in Nepal.</div>
                          </div>
                        <div class="row">
                            @foreach ($subcontinent as $key => $destination)
                            @if($destination->title != "Nepal")
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="images-wrap mt-20">
                                        <a href="{{ route('trip_list', $destination->slug) }}">
                                            <figure class="content-image"> <img src="{{ getImage($destination->image) }}" alt=""
                                                    class="img-fluid"> </figure>
                
                                            {{-- <img src='{{getImage($destination->image)}}' --}}
                                            <figcaption class="content-holder">
                                                <h3 class="title-text text-center text-uppercase font-32">{{ $destination->title }}</h3>
                                            </figcaption>
                                            <div class="trips">
                                                {{ App\Models\Tour::whereJsonContains('destinations_id', (string) $destination->id)->count() }}<span>Trips</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                             {{-- {{ $subcontinent->links('front.pagination') }} --}}

                        </div>
                        {{-- <div class="btn-block text-center">
                            <a href="#" class="btn btn-button btn-tertiary mt-50"> Explore All </a>
                        </div> --}}
                    </div>
                </section>
                
                
             
            </div>
        </div>
    </main>
    @stop
