<div class="slider">
    
    @if (count($sliderfront) > 0)
        <div class="banner-slider owl-carousel owl-theme">
            @foreach ($sliderfront as $slider)
            {{-- {{dd($sliderfront)}} --}}
{{-- 
                @php
                    $image = 'storage/' . $slider->image;
                    $excerpt = str_split($slider->over_view, 250);
                @endphp --}}
                <div class="item">
                    <img src="{{getImage($slider->image)}}" alt="Mountain">
                </div>
            @endforeach
            {{-- @foreach ($sliders as $slider)
                @php
                    $image = 'storage/' . $slider->image;
                @endphp
                <div class="item">
                    <img src="{{getImage($slider->image)}}" alt="images not found">
                </div>
            @endforeach --}}

        </div>
    @endif

    @include('front.home.search')


</div>