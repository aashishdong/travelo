<section class="section-tours">
    <div class="container">
        <div class="tours-texts d-flex">
            <div class="vl-top"></div>
            <h3 class="left-title">
                Travelers Choice Trips
            </h3>
            <div class="vl-top"></div>


        </div>

        <div class="tours">
            <div class="row">

                @php
                $c_tours = App\Models\Tour::where('highlight',1)->latest()->take(6)->get()->toArray();

                @endphp
                @include('partials.tourlisting');
            
            </div>

        </div>
    </div>
</section>