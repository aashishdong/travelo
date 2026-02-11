@php
    $trip_month = settingsdata('trip_month');
@endphp
@foreach ($tours as $tour)
    @if ($tour->title == $trip_month)
        <section class="all-section pt-50 pb-50">
            <div class="container">
                <div class="content-heading">
                    <h1 class="title">Trip of the month {{ $trip_month }}</h1>
                    <div class="block-note">Trekking & Tours for the year among the traveler’s choice as we are leading
                        Travel
                        Agencies in Nepal. </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-5 col-md-5">
                        <div class="trip-months mt-30">
                            <h1 class="font-48">Most <span style="color: #013333;">Attractive</span> <br> Travel Places
                            </h1>
                            @php
                                $x = \App\Models\Review::where('tour_id', $tour->id)->sum('rating');
                                $y = \App\Models\Review::where('tour_id', $tour->id)->count();
                                if ($y == 0 && $x == 0) {
                                    $avg = 0;
                                } else {
                                    $avg = $x / $y;
                                }
                            @endphp

                            <div class="rw-wrap mt-20 mb-20">
                                <h4 class="fw-normal">EXCELLENT</h4>
                                <div class="review">
                                    <span>
                                        @for ($x = 1; $x <= $avg; $x++)
                                            <i class="bi bi-star-fill"></i>
                                        @endfor
                                    </span> {{ $tour->review->count() }} <small> reviews</small>
                                </div>
                               
                            </div>
                            <p>
                                <small>
                                    {!! strip_tags(Str::words($tour->over_view, 50)) !!}
                                </small>
                            </p>
                            <div class="mt-dtl">
                                <ul>
                                    <li>
                                        <div class="t-pp mb-3">
                                            <span>From</span>
                                            {{ $tour->regular_price }}<small>/ Person</small>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="tp-days mb-3">
                                            <span class="p-icon"><i class="bi bi-calendar-check"></i></span>
                                            <h6 class="tp-info"> {{ $tour->days }} DAYS</h6>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="tp-days mb-3">
                                            <span class="p-icon"><i class="bi bi-speedometer2"></i></span>
                                            <h6 class="tp-info"> {{ $tour->trip_grade }}
                                                {{-- Moderate --}}
                                            </h6>
                                        </div>
                                    </li>

                                </ul>
                                </ul>
                            </div>

                            <div class="mt-30 clearfix">
                                <a href="{{ route('trip_detail', $tour->slug) }}" class="btn btn-button mb-3 me-2">view
                                    details</a>
                                <a href="{{ route('plan-trip') }}" class="btn btn-button btn-tertiary mb-3">help me plan
                                    my trip</a>
                            </div>
                        </div>
                    </div>
                    @if (count($tour->multiple_images) > 0)
                        <div class="col-12 col-sm-7 col-md-7">
                            <div class="row">
                                @foreach ($tour->multiple_images as $key => $multi_img)
                                    @if ($key == 0)
                                        <div class="col-12 col-sm-7 col-md-7">

                                            <div class="images-holder trp-img mt-20">
                                                <a href="#">
                                                    <figure class="content-image"> <img
                                                            src="{{ asset('storage/' . $multi_img->image_path) }}"
                                                            alt="" class="img-fluid"> </figure>
                                                </a>
                                            </div>

                                        </div>
                                    @endif
                                    @if ($key == 1)
                                        <div class="col-12 col-sm-5 col-md-5">
                                            <div class="images-holder trp-img mt-20">
                                                <a href="#">
                                                    <figure class="content-image"> <img
                                                            src="{{ asset('storage/' . $multi_img->image_path) }}"
                                                            alt="" class="img-fluid"> </figure>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="row">
                                @foreach ($tour->multiple_images as $key => $multi_img)
                                    @if ($key == 2)
                                        <div class="col-12 col-sm-5 col-md-5">

                                            <div class="images-holder trp-img mt-20">
                                                <a href="#">
                                                    <figure class="content-image"> <img
                                                            src="{{ asset('storage/' . $multi_img->image_path) }}"
                                                            alt="" class="img-fluid"> </figure>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($key == 3)
                                        <div class="col-12 col-sm-7 col-md-7">
                                            <div class="images-holder trp-img mt-20">
                                                <a href="#">
                                                    <figure class="content-image"> <img
                                                            src="{{ asset('storage/' . $multi_img->image_path) }}"
                                                            alt="" class="img-fluid"> </figure>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="col-12 col-sm-7 col-md-7">
                            <div class="row">
                                <div class="col-12 col-sm-7 col-md-7">
                                    <div class="images-holder trp-img mt-20">
                                        <a href="#">
                                            <figure class="content-image"> <img
                                                    src="assets/gravity/assets/images/s3.jpg" alt=""
                                                    class="img-fluid"> </figure>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-5 col-md-5">
                                    <div class="images-holder trp-img mt-20">
                                        <a href="#">
                                            <figure class="content-image"> <img
                                                    src="assets/gravity/assets/images/nepal.jpg" alt=""
                                                    class="img-fluid"> </figure>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-5 col-md-5">
                                    <div class="images-holder trp-img mt-20">
                                        <a href="#">
                                            <figure class="content-image"> <img
                                                    src="assets/gravity/assets/images/tp-2.jpg" alt=""
                                                    class="img-fluid"> </figure>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-7 col-md-7">
                                    <div class="images-holder trp-img mt-20">
                                        <a href="#">
                                            <figure class="content-image"> <img
                                                    src="assets/gravity/assets/images/tp-1.jpg" alt=""
                                                    class="img-fluid"> </figure>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endforeach
<!-- planing-section -->
