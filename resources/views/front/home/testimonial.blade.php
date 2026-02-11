<section class="about_testi-section pt-30 pb-50">
    <div class="position-relative">
      <div class="container">
        <div class="row align items center">
          <div class="col-12 col-sm-12 col-md-6 col-lg-6">

            <div class="mt-30">
              <div class="title-widget mb-30">
                <span class="sub-title fw-nomarl">We Are Awesome</span>
                <h2 class="font-28 text-white">Why travel with Us</h2>
              </div>

              <P>
                <small class="text-white">
                  {!! settingsdata('why_travel_us') !!}
                </small>
              </P>

              <div class="why-content clearfix mt-30">

                <div class="why-icon"><span><i class="bi bi-award"></i></span></div>

                <div class="why-info">
                  <h6 class="why-title text-white">Professional And Certified</h6>
                  <p class="why_text">{!! strip_tags(settingsdata('certified_des')) !!}</p>
                </div>

              </div>

              <div class="why-content clearfix mt-30">

                <div class="why-icon"><span><i class="bi bi-pencil-square"></i></span></div>

                <div class="why-info">
                  <h6 class="why-title text-white">Professional And Certified</h6>
                  <p class="why_text">{!! strip_tags(settingsdata('professional_des')) !!}</p>
                </div>

              </div>
            </div>
          </div>
          <div class="col-12 col-sm-12 col-md-6 col-lg-6">
            <div class="mt-30">
              <div class="title-widget mb-30">
                <span class="sub-title fw-nomarl">Our Testimonials</span>
                <h2 class="font-28 text-white">What Our Clients Say</h2>
              </div>
              <div class="testimonials">
                <div class="testimonial-slider owl-carousel">
                  @foreach ($texts as $view)
                
                  <div class="client-bx">
                    <div class="quote-icn mb-30"> <i class="bi bi-chat-quote"></i> </div>
                    <article>
                      <p class="testi-text">
                        {{-- {!! strip_tags(Str::words($view->description, 100)) !!} --}}
                        {{strip_tags(substr($view->description, 0, 348))}}
                        {{-- {!! $view->description !!} --}}
                      </p>
                    </article>
                    <div class="client-content clearfix">
                      <div class="client-img"> <img src="{{getImage($view->image)}}" alt="" /> </div>
                      <div class="client-info mt-20">
                        <h6 class="text-white fw-normal">{!!$view->name!!}</h6>
                        <small class="text-white fw-normal fst-italic">{!!$view->designation!!}</small>
                      </div>
                    </div>
                  </div>  
                  @endforeach

                  {{-- <div class="client-bx">
                    <div class="quote-icn mb-30"> <i class="bi bi-chat-quote"></i> </div>
                    <article>
                      <p class="testi-text">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley
                        of type and scrambled it to make a type specimen book. It has survived not only five centuries,
                      </p>
                    </article>
                    <div class="client-content clearfix">
                      <div class="client-img"> <img src="assets/gravity/assets/images/client.png" alt="" /> </div>
                      <div class="client-info mt-20">
                        <h6 class="text-white fw-normal">Randall Schwartz</h6>
                        <small class="text-white fw-normal fst-italic">Traveller</small>
                      </div>
                    </div>

                  </div>
                  <div class="client-bx">
                    <div class="quote-icn mb-30"> <i class="bi bi-chat-quote"></i> </div>
                    <article>
                      <p class="testi-text">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley
                        of type and scrambled it to make a type specimen book. It has survived not only five centuries,
                      </p>
                    </article>
                    <div class="client-content clearfix">
                      <div class="client-img"> <img src="assets/gravity/assets/images/client.png" alt="" /> </div>
                      <div class="client-info">
                        <h6 class="text-white fw-normal">Randall Schwartz</h6>
                        <small class="text-white fw-normal fst-italic">Traveller</small>
                      </div>
                    </div>

                  </div> --}}

                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>