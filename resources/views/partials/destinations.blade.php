<section class="section-dest">
    <div class="container">
        <div class="tours-texts d-flex">
            <div class="vl-top"></div>
            <h3 class="left-title">
                Destinations
            </h3>
            <div class="vl-top"></div>

        </div>



       
        <div class="row">
            @if(App\Models\Destination::orderBy('order_by','asc')->get()->take(5))
            @foreach(App\Models\Destination::orderBy('order_by','asc')->get()->take(5) as $key=>$destinations)
             <div class="tours-grid @if($key=='0') col-md-8 @else col-md-4 @endif">
              <a href="{{route('destination.tourlist',$destinations->slug)}}">
              <div class="grid-img" style="background:  url(storage{{$destinations->image}}) ">
                @php
                $tours = App\Models\Tour::whereJsonContains('destinations_id', [(string)$destinations->id])->get(); 
                @endphp
                <div class="tour-count">{{ count($tours) }} Tours</div>
                <div class="tour-name">
                  {{ $destinations->title }}
                </div>           
              </div>
              </a>
             </div>

            @endforeach
            @endif
            </div>
           </div>

</section>