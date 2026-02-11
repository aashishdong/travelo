  <!-- car area -->
        <div class="car-area bg pt-80 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Car Rental</span>
                            <h2 class="site-title">Our Most Popular Car Rentals</h2>
                        </div>
                    </div>
                </div>
                <div class="car-slider owl-carousel owl-theme">
                    <div class="car-item">
                        <div class="car-img">
                            <img src="assets/website/img/car/01.jpg" alt="">
                            <a href="#" class="add-wishlist"><i class="far fa-heart"></i></a>
                        </div>
                        <div class="car-content">
                            @foreach ($testimonials as $testimonial )
                                
                            @endforeach
                            <h4 class="car-title"><a href="car-single.html">{{($testimonial->name)}}</a></h4>
                            <p><i class="far fa-location-dot"></i> 25/B Milford Road, New York</p>
                            <div class="car-rate">
                                <span class="badge"><i class="far fa-star"></i> 5.0</span>
                                <span class="car-rate-type">Excellent</span>
                                <span class="car-rate-review">(2.5k Reviews)</span>
                            </div>
                            <ul class="car-info-list">
                                <li><i class="far fa-car"></i>Model: 2025</li>
                                <li><i class="far fa-user-tie"></i>4 People</li>
                                <li><i class="far fa-gas-pump"></i>Hybrid</li>
                                <li><i class="far fa-steering-wheel"></i>Automatic</li>
                            </ul>
                            <div class="car-bottom">
                                <div class="car-price">
                                    <span class="car-price-amount">$62 <span class="car-price-type">/Per
                                            Day</span></span>
                                </div>
                                <div class="car-text-btn">
                                    <a href="car-single.html">See Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- car area end -->