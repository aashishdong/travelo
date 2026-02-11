<section class="section-rating">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-8 pr-0 pl-3">
        <h3 class="title text-center">
          Average Customer Rating: 
          <img src="./img/4Half.png" alt="4.5 Stars">
          <span class="ml-2">4.5/5 Stars</span> 
        </h3>
        <div class="row pt-4">
          @if(App\Models\Testimonial::where('status',1)->latest()->get()->take(3))
          @foreach(App\Models\Testimonial::where('status',1)->latest()->get()->take(3) as $testimonials)

          <div class="col-md-4">
            <div class="review-card">
              <div class="name">
                {{ $testimonials->name }}
              </div>
              <div class="pos">
               {{ $testimonials->designation }}, {{ $testimonials->address }}
             </div>
             <div class="review desc-black">
              {{ $testimonials->message }}
            </div>
          </div>
        </div>
        @endforeach
        @endif


        
      </div>
    </div>
    <div class="col-md-4 text-center">
      <img src="img/TC.png" alt="Traveller Choice">
    </div>
  </div>
</div>
</section>