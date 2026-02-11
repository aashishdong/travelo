@extends('front.layouts.appdetails')
@section('title', $singledata->title)
@section('content')
    <div class="slider detailsslider">
        <img src="{{ getImage($singledata->image) }}" alt="Mountain">
        <div class="dtl-caption">
            <div class="container">
                <div class="pkg-title">
                    <h2>{{ $singledata->title }}</h2>
                </div>
            </div>
        </div>
    </div>
    @php
        $date = App\Models\Fixeddeparture::where('tour_id', $singledata->id)->get();
        $faq = !empty($singledata->faq) ? json_decode($singledata->faq) : '';
        $faq_description = !empty($singledata->faq_description) ? json_decode($singledata->faq_description) : '';
    @endphp
    <main class="all-section pb-50">
        @include('front.tours.nav')
        <!-- details-section -->
        <section class="details-section">
            <div class="container">
                <div class="dtl-content">
                    <div class="row">
                        <div class="col-12 col-sm-8 col-md-8">
                            <div class="content-wrap">
                                <div class="trip-dtl tap-section" id="tab-1">
                                    <div class="clearfix">
                                        @include('front.tours.overview')
                                        @include('front.tours.highlightsImp')
                                    </div>
                                </div>
                                @include('front.tours.itinerary')
                                @include('front.tours.pricedate')
                                {{-- includes start --}}
                                 @include('front.tours.includeExclude')
                                {{-- includes end --}}
                                @include('front.tours.information')
                                @include('front.tours.faqMap')
                            </div>
                            @include('front.tours.tripreview')
                        </div>
                        @include('front.tours.detailsidebar')
                    </div>
                </div>
            </div>
        </section>
    </main>
    @include('front.tours.gallery')

 @include('front.tours.relatedTrip')
  
@stop
@push('scripts')
<script type="text/javascript">
            $('body').on('submit', '#review_trip', function(e) {
                e.preventDefault();
                jQuery('.btn').attr('disabled',true);
                $.ajax({
                    url: '{{ route('trip.review.store') }}',
                    type: 'POST',
                    // dataType: 'json',
                    data: jQuery('#review_trip').serialize(),
                    success: function(result) {
                        jQuery('#message').html(result.msg);
                        jQuery('#review_trip')['0'].reset();
                        jQuery('.btn').attr('disabled',false);
                        toastr.success(result.msg);
                    }
                });
            });
  

    $('body').on('submit', '#single_book', function(e) {
        // alert('hi');
        e.preventDefault();
        jQuery('.btn').attr('disabled',true);
        $.ajax({
            url: '{{ route('book_now') }}',
            type: 'POST',
            // dataType: 'json',
            data: jQuery('#single_book').serialize(),
            success: function(sucess) {
                // jQuery('#message').html(sucess.sucessmsg);
                jQuery('#single_book')['0'].reset();
                jQuery('.btn').attr('disabled',false);
                toastr.success(sucess.sucessmsg);
            }
        });
    });

</script>

{{-- <script>
    var triphiglight = document.getElementById("triphighlights");
    if(!triphiglight){
       $('li.triphighlightli').hide();
    }
    </script> --}}

@endpush