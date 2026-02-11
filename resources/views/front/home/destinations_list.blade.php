@foreach ($destinations as $key => $destination)
<div class="col-12 col-sm-6 col-md-4">
    <div class="images-wrap mt-20">
        <a href="{{ route('trip_list', $destination->slug) }}">
            <figure class="content-image"> <img src="{{ getImage($destination->image) }}" alt=""
                    class="img-fluid"> </figure>

            {{-- <img src='{{getImage($destination->image)}}' --}}
            <figcaption class="content-holder">
                <h3 class="title-text text-center text-uppercase font-32">{{ $destination->title }}</h3>
            </figcaption>
            @php
            $counts =  App\Models\Tour::whereJsonContains('destinations_id', (string) $destination->id)->count();
           @endphp
          @if($counts!= 0)
            <div class="trips">
                {{$counts }}<span>Trips</span>
            </div>
            @endif
        </a>
    </div>
</div>
@endforeach