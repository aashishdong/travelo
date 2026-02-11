  <!-- welcome-section -->
  <section class="bg-white pt-30 pb-50">
    <div class="container">
      <div class="row">
        <div class="col-12 col-sm-12 col-md-6">
          <div class="welcome_wrap mt-20">
            <div class="welcome-title mb-20">
              <h1 class="font-42">Trek Gravity</h1>
              <h4> Company You Can Trust</h4>
            </div>
            <P>
                {{-- {!! strip_tags(Str::words(settingsdata('whr_description'), 50)) !!} --}}
                {!! strip_tags(Str::words(settingsdata('branch_1'), 50)) !!}

            </P>
            {{-- <a href="{{route('policy')}}" class="btn btn-button mt-20">Read More</a> --}}
          </div>
        </div>

        <div class="col-12 col-sm-12 col-md-6">
          <div class="row align items center mt-20 pt-50">
            <div class="col-12 col-sm-6 col-md-6">
              <div class="fact-content clearfix mt-40">
                <div class="fact-icon"><span><i class="bi bi-chat-left-quote"></i></span></div>
                <div class="fact-info">
                  <h6 class="fact-title">Trusted Reviews</h6>
                  <span class="fact-text"> {!! settingsdata('trusted_1') !!}</span>
                </div>
              </div>
              <div class="fact-content clearfix mt-40">
                <div class="fact-icon"><span><i class="bi bi-tags"></i></span></div>
                <div class="fact-info">
                  <h6 class="fact-title">Best Price Guarantee</h6>
                  <span class="fact-text"> {!! settingsdata('guarantee_1') !!}</span>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6">
              <div class="fact-content clearfix mt-40">
                <div class="fact-icon"><span><i class="bi bi-credit-card-2-front"></i></span></div>
                <div class="fact-info">
                  <h6 class="fact-title">Secure Payments</h6>
                  <span class="fact-text"> {!! settingsdata('secure_payments_1') !!}</span>
                </div>
              </div>

              <div class="fact-content clearfix mt-40">
                <div class="fact-icon"><span><i class="bi bi-telephone"></i></span></div>
                <div class="fact-info">
                  <h6 class="fact-title">24/7 Support</h6>
                  <span class="fact-text"> {!! settingsdata('support_1') !!}</span>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>
