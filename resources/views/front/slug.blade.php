@extends('front.layouts.app')
@section('title',$slug->meta_title ?? $slug->title)
@section('content')

{{-- {{dd($slug)}} --}}
<section>
  @if ($slug->inner_image)
  <div class="parallax inner-header" data-bg-img="background-image:url({{getImage($slug->inner_image)}})" 
    style="background-image:url({{getImage($slug->inner_image)}});">
      <div class="container">
        <h2 class="title-breadcrumb">{{$slug->title}}</h2>
       </div>
    </div>
  @else
  <div class="parallax inner-header" data-bg-img="background-image:url({{getImage($slug->inner_image)}})" 
    style="background-image:url({{getImage($slug->image)}});">
      <div class="container">
        <h2 class="title-breadcrumb">{{$slug->title}}</h2>
       </div>
    </div>
  @endif

  </section>

<section>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">About us</li>
            </ol>
        </nav>
    </div>
    <div class="underline"></div>
</section>

{{-- {{dd($slug)}} --}}
<main class="all-section pt-20 pb-50">

   <div class="container">
        <div class="abt-content">
            <div class="row">
                <div class="col-12 col-sm-8 col-md-8">
                    <div class="mt-30">
                        <div class="title-widget mb-20">
                            <h1 class="font-32">Gravity trek & tours?</h1>
                        </div>
                        <p>
                          {!!$slug->description!!}

                          {{-- {{dd($slug)}} --}}
                        </p>

                        <div class="mt-30">
                            <h3 class="fw-normal mb-20">
                                Company Profile- 
                               
                            </h3>
                            <p>
                             
                            </p>
                        
                            <p>
                              Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in
                            </p>
                        </div>
                    </div>
                    
                </div>
                <div class="col-12 col-sm-4 col-md-4">
                    <div class="bg-grey py-4 px-3 mt-30">
                      <div class="fact-content clearfix mt-30">
                        <div class="fact-icon"><span><i class="bi bi-chat-left-quote"></i></span></div>
                        <div class="fact-info">
                          <h6 class="fact-title">Trusted Reviews</h6>
                          <span class="fact-text">Reviews by travellers who recently returned from their trip</span>
                        </div>
                      </div>
                      <div class="fact-content clearfix mt-30">
                        <div class="fact-icon"><span><i class="bi bi-tags"></i></span></div>
                        <div class="fact-info">
                          <h6 class="fact-title">Best Price Guarantee</h6>
                          <span class="fact-text">Found a lower price elsewhere? We will match it!</span>
                        </div>
                      </div>
                      <div class="fact-content clearfix mt-30">
                        <div class="fact-icon"><span><i class="bi bi-credit-card-2-front"></i></span></div>
                        <div class="fact-info">
                          <h6 class="fact-title">Secure Payments</h6>
                          <span class="fact-text">Pay with a credit card or PayPal. Hassle free booking.</span>
                        </div>
                      </div>
                      <div class="fact-content clearfix mt-30">
                        <div class="fact-icon"><span><i class="bi bi-telephone"></i></span></div>
                        <div class="fact-info">
                          <h6 class="fact-title">24/7 Support</h6>
                          <span class="fact-text">Get local support 24/7 during the trek.</span>
                        </div>
                      </div>
                    </div>

                    <div class="images-holder mt-30">
                        <a href="#">
                        <figure class="content-image"> <img src="{{getImage($slug->image)}}" alt="" class="img-fluid"> </figure> 		
                        </a>
                    </div>
                
                </div>
            </div>
        </div>
   </div>
    
</main>

<!-- fact-section -->
<section class="team-section pt-30 pb-30">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-12 col-sm-10 col-md-10">
        <div class="title-widget text-center ">
          <h1 class="font-32 mb-20">Meet our team</h1>
          <p>
            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in
          </p>
      </div>
      </div>
    </div>
   

    <div class="row">
      @foreach ($teams as $team)
      {{-- {{dd($teams)}} --}}
      <div class="col-12 col-xs-6 col-sm-3 col-md-3">
        <div class="img-wrap bg-light text-center py-20 mt-30">
          <div class="team-profile">
            <div class="team-img">
                <img src="{{getImage($team->image)}}" alt="team-1"/>
            </div>
        </div>
        <div class="team-content">
        <h6 class="mb-2">{{$team->name}}</h6>
        <ul>
            <li><small>{{$team->designation}}</small>  </li>
            <li><small>{{$team->language}}</small>  </li>
            <li><small>977-9849697196</small>  </li>
        </ul>
        
        </div>
        
        </div>
      </div>
      @endforeach




 
  </div>
</section>
@stop