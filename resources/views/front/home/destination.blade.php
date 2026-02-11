<section class="all-section destinations_all desti-seciton pt-30 pb-50">
    <div class="container">
        <div class="content-heading">
            <h1 class="title">Top Destinations </h1>
            <div class="block-note">Make The Most Of Your Himalayan</div>
          </div>
        <div class="row">
        @include('front.home.destinations_list',$destinations)
        </div>
        <div class="btn-block text-center">
            {{-- <a href="#" class="btn btn-button btn-tertiary mt-50 destinations"> Explore All </a> --}}
            <a href="{{route('trekDestination')}}" class="btn btn-button btn-tertiary mt-50 "> Explore All </a>

        </div>
    </div>
</section>




@push('scripts')
<script type="text/javascript">
    $(document).ready(function(){
        $(".destinations").click(function(){
            $.ajax({
                type: 'get',
                url: '{{route('getDestinationFromAjax')}}',
                success: function(data) {
                    console.log(data.html);
                    // $('.all-section').find('row').empty();
                    $('.destinations_all').find('.row').html(data.html);
                }
            });
   });
});
</script>
@endpush

{{-- <section class="all-section desti-seciton pt-30 pb-50">
    <div class="container">
        <div class="content-heading">
            <h1 class="title">Top Destinations </h1>
            <div class="block-note">Trekking & Tours for the year among the traveler’s choice as we are leading Travel
                Agencies in Nepal.</div>
        </div>

        <div class="row">
            @foreach ($destinations as $key => $destination)
                @if ($key == 0)
                    <div class="col-12 col-sm-6 col-md-6">
                        <div class="images-wrap mt-20">
                            <a href="{{ route('trip_list', $destination->slug) }}">
                                <figure class="content-image"> <img src="{{ getImage($destination->image) }}"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">{{ $destination->title }}
                                    </h3>
                                </figcaption>
                                <div class="trips">
                                    {{ App\Models\Tour::whereJsonContains('destinations_id', (string) $destination->id)->count() }}<span>Trips</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
                @if ($key == 1)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="images-wrap mt-20">
                            <a href="{{ route('trip_list', $destination->slug) }}">
                                <figure class="content-image"> <img src="{{ getImage($destination->image) }}"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">
                                        {{ $destination->title }}
                                    </h3>
                                </figcaption>
                                <div class="trips">
                                    {{ App\Models\Tour::whereJsonContains('destinations_id', (string) $destination->id)->count() }}<span>Trips</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
                @if ($key == 2)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="images-wrap mt-20">
                            <a href="{{ route('trip_list', $destination->slug) }}">
                                <figure class="content-image"> <img src="{{ getImage($destination->image) }}"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">
                                        {{ $destination->title }}
                                    </h3>
                                </figcaption>
                                <div class="trips">
                                    {{ App\Models\Tour::whereJsonContains('destinations_id', (string) $destination->id)->count() }}<span>Trips</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="row">
            @foreach ($destinations as $key => $destination)
                @if ($key == 3)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="images-wrap mt-20">
                            <a href="#">
                                <figure class="content-image"> <img src="assets/gravity/assets/images/bhutan.jpg"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">
                                        Annapurna
                                        <br>
                                        Region Treks
                                    </h3>
                                </figcaption>
                                <div class="trips">18<span>Trips</span></div>
                            </a>
                        </div>
                    </div>
                @endif
                @if ($key == 4)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="images-wrap mt-20">
                            <a href="#">
                                <figure class="content-image"> <img src="assets/gravity/assets/images/tibet.jpg"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">
                                        Manaslu
                                        <br>
                                        Region Treks
                                    </h3>
                                </figcaption>
                                <div class="trips">06<span>Trips</span></div>
                            </a>
                        </div>
                    </div>
                @endif
                @if ($key == 5)
                    <div class="col-12 col-sm-6 col-md-6">
                        <div class="images-wrap mt-20">
                            <a href="#">
                                <figure class="content-image"> <img src="assets/gravity/assets/images/nepal.jpg"
                                        alt="" class="img-fluid"> </figure>
                                <figcaption class="content-holder">
                                    <h3 class="title-text text-center text-uppercase font-20">Everest Region Treks</h3>
                                </figcaption>
                                <div class="trips">08<span>Trips</span></div>
                            </a>
                        </div>
                    </div>
                @endIf
            @endforeach
        </div>

        <div class="btn-block text-center">
            <a href="#" class="btn btn-button btn-tertiary mt-50"> Explore All </a>
        </div>
    </div>
</section> 

{{-- @php
// $aboutpages = App\Models\Blog::where('post_type', 'page')
//     ->where('is_about', 1)
//     ->get();
    $aboutpages = App\Models\Blog::where('post_type', 'page')->where('is_slider', 1)
    
    ->get();

dd($aboutpages);

@endphp --}}


