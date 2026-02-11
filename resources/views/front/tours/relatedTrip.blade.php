@if(count($related_trips) > 0)


<section class="relatedtrip pb-50">
    <div class="container">
        <div class="related_wrapper">
            <div class="title-widget">
                <h1 class="font-32 text-center">Related Adventure</h1>
            </div>
            <div class="row">
                @foreach ($related_trips as $related_trip)
                <div class="col-12 col-sm-6 col-md-4 mt-20">
                    <div class="popular-wrap d-flex flex-column">
                        <div class="images-holder">
                            <a href="{{ route('trip_detail', $related_trip->slug) }}">
                                <figure class="content-image popular-img">
                                    <img src="{{ getImage($related_trip->image) }}" alt=""
                                        class="img-fluid">
                                </figure>
                                <div class="content-holder">
                                    <h4 class="title-text text-center">{{$related_trip->title}}</h4>
                                    <div class="clearfix">
                                        <div class="review float-start mt-10">

                                            @php
                                                $x = \App\Models\Review::where('tour_id', $related_trip->id)->sum('rating');
                                                $y = \App\Models\Review::where('tour_id', $related_trip->id)->count();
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
                                        <div class="review float-end"><small class="text-white"> {{ $related_trip->review->count() }} reviews</small>
                                        </div>
                                    </div>
                                </div>
                            </a>

                        </div>
                        <div class="post-holder bg-white pt-20 pb-20 px-2">

                            <div class="clearfix">
                                <div class="t-pp float-start mb-20">
                                    <span>Start</span>
                                    {{ $related_trip->regular_price }}<small>USD</small>
                                </div>
                                <div class="t-pp float-end mb-20">
                                    <span>Duration</span>
                                    {{ $related_trip->days }} Days
                                </div>
                            </div>

                            <div class="clearfix">
                                <div class="float-start">
                                    <a href="{{ route('trip_detail', $related_trip->slug) }}" class="btn btn-button btn-tertiary1 mb-20">View Details</a>
                                </div>
                                <div class="float-end">
                                    <a href="{{ route('trip_book', $related_trip->slug) }}" class="btn btn-button mb-20">Book Now</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>  
                @endforeach
             
         
            </div>
            {{-- <div class="btn-block text-center">
                <a href="#" class="btn btn-button btn-tertiary mt-50"> Explore All </a>
            </div> --}}
        </div>
    </div>
</section>
@endif
