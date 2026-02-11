@php
$itineraydescrip = json_decode($singledata->itineray_description);

$daymeta = json_decode($singledata->day_meta);
//dd($itineraydescrip);
$array = $arr = [];
foreach (json_decode($singledata->itineray) as $key => $itenary) {
    if (!is_array($daymeta->accommodation)) {
        $accommodation = (array) json_decode($daymeta->accommodation);
    } else {
        $accommodation[$key + 1] = [];
    }

    if (!is_array($daymeta->meal)) {
        $meal = (array) json_decode($daymeta->meal);
    } else {
        $meal[$key + 1] = [];
    }

    if (!empty($daymeta) && isset($daymeta->accommodation[$key])) {
        $arr['altidue'] = &$daymeta->altitude[$key];
        $arr['distance'] = &$daymeta->distance[$key];
        $arr['location'] = &$daymeta->location[$key];
        $arr['grade'] = &$daymeta->grade[$key];
        $arr['title'] = $itenary;
        $arr['description'] = $itineraydescrip[$key];
    }
    // dd($meal);
    $array[] = $arr;
}
$itinerary_description = !empty($singledata->itineray_description) ? json_decode($singledata->itineray_description) : '';
// dd(count($array));
@endphp
@if (count($array) > 0)
<div class="trip-dtl tap-section" id="tab-2" id="tripitineray">
<div class="dtl-dscp">
    <h3 class="tt-title mb-3">Itinerary</h3>
    {{-- @foreach ($array as $key => $val) --}}
        {{-- {{dd($key)}} --}}
        <div class="itinerary-facts">
            <div class="faq_wrapper">
                @foreach ($array as $key => $val)
                <div class="faq_item">

                    <div class="faq_title intiry-info">
                        <div class="ity-box">
                            <span>
                                Day
                                <small>{{ $key + 1 }}</small>
                            </span>
                        </div>
                        <div class="ity-info">
                            {{ $val['title'] }} <span class="arrow"><i
                                    class="bi bi-chevron-down"></i></span>
                        </div>
                    </div>
                    <div class="faq_details">
                        <div class="tripfact">
                            <ul>
                                <li>
                                    @if($val['altidue'])
                                    <div class="list-trips mt-20 clearfix">
                                        <div class="tp-icon"> <i
                                                class="fa fa-mountain"></i> </div>
                                        <div class="tp-dtl">
                                            <h6>Maximum Altitude:</h6>
                                           
                                            <span> {{ $val['altidue'] }}
                                                (Syangboche)
                                            </span>
                                           
                                        </div>
                                    </div>
                                    @endif
                                </li>
                                <li>
                                    @if($val['distance'])
                                    <div class="list-trips mt-20 clearfix">
                                        <div class="tp-icon"> <i
                                                class="fas fa-hiking"></i> </div>
                                        <div class="tp-dtl">
                                            <h6>Walk Approx.:</h6>
                                            <span>{{ $val['distance'] }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </li>
                                <li>
                                    @if($val['location'])
                                    <div class="list-trips mt-20 clearfix">
                                        <div class="tp-icon"> <i
                                                class="bi bi-geo-alt"></i> </div>
                                        <div class="tp-dtl">
                                            <h6>Location:</h6>
                                            <span>{{ $val['location'] }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </li>
                                <li>
                                    @if($val['location'])
                                    <div class="list-trips mt-20 clearfix">
                                        <div class="tp-icon"> <i
                                                class="bi bi-speedometer2"></i> </div>
                                        <div class="tp-dtl">
                                            <h6>Grade:</h6>
                                            <span>{{ $val['grade'] }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="itery-images">
                            <div class="row">
                                {{-- <div class="col-12 col-xs-6 col-sm-4">
                                <div class="content-wrap mt-30">

                                    <div class="ittery-img itry-img">
                                        <img src="assets/images/d2.jpg"
                                            class="img-fluid" alt="...">
                                    </div>


                                </div>
                            </div> --}}
                                {{-- <div class="col-12 col-xs-6 col-sm-4">
                                <div class="content-wrap mt-30">

                                    <div class="ittery-img itry-img">
                                        <img src="assets/images/d2.jpg"
                                            class="img-fluid" alt="...">
                                    </div>


                                </div>
                            </div> --}}
                                {{-- <div class="col-12 col-xs-6 col-sm-4">
                                <div class="content-wrap mt-30">

                                    <div class="ittery-img itry-img">
                                        <img src="assets/images/d2.jpg"
                                            class="img-fluid" alt="...">
                                    </div>


                                </div>
                            </div> --}}
                            </div>
                        </div>
                        @if($val['description'])
                        <div class="itiary-wrap mt-20">
                           {{-- {{ dd($val['description'])}} --}}
                             {!! $val['description'] !!}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    {{-- @endforeach --}}
</div>
</div>
@endif