{{-- @php
                                    
$faq = !empty($singledata->faq) ? json_decode($singledata->faq) : '';
$faq_description = !empty($singledata->faq_description) ? json_decode($singledata->faq_description) : '';
@endphp --}}

{{-- {{dd($faq)}} --}}
@if (isset($faq[0]) && !empty($faq[0]))
<div class="trip-dtl tap-section mt-50" id="tab-6">
    <div class="faq_post">
        <h3 class="font-24 mb-20">Frequently Asked Questions (FAQs)</h3>
        <div class="faq_wrapper">
            @foreach ($faq as $k => $v)
                {{-- {{dd($v)}} --}}
                <div class="faq_item">
                    <div class="faq_title active"> {{ $v }}<span
                            class="arrow"><i class="bi bi-chevron-down"></i></span>
                    </div>
                    <div class="faq_details">
                        <p> {!! $faq_description[$k] !!} </p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
@endif

{{-- Map --}}
@if ($singledata->map_image)
<div class="trip-dtl tap-section mt-50" id="tab-7">
    <div class="dtl-dscp">
        <h3 class="tt-title mb-3">Route Map</h3>
        <div class="content-wrap">
            <div class="map-holder">
                <a class="spotlight content-image popular-img"
                    href="{{ getImage($singledata->map_image) }}">
                    <img src="{{ getImage($singledata->map_image) }}"
                        class="img-fluid" alt="...">
                </a>
            </div>
        </div>
    </div>
</div>
@endif