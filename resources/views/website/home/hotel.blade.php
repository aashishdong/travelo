  <!-- hotel area -->

        <div class="hotel-area bg pt-80 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Hotel</span>
                            <h2 class="site-title">Our Most Popular Hotels</h2>
                        </div>
                    </div>
                </div>
                <div class="hotel-slider owl-carousel owl-theme">
                    @foreach ($categories as $category )
                        
                    <div class="hotel-item">
                        <div class="hotel-img">
                            <span class="badge">Featured</span>
                            <img src="assets/website/img/hotel/01.jpg" alt="">
                            <a href="#" class="add-wishlist"><i class="far fa-heart"></i></a>
                        </div>
                        <div class="hotel-content">
                            <h4 class="hotel-title"><a href="hotel-single.html">{{$category->title}}</a></h4>
                            <p><i class="far fa-location-dot"></i> 25/B Milford Road, New York</p>
                            <div class="hotel-rate">
                                <span class="badge"><i class="far fa-star"></i> 5.0</span>
                                <span class="hotel-rate-type">Excellent</span>
                                <span class="hotel-rate-review">(2.5k Reviews)</span>
                            </div>
                            <div class="hotel-bottom">
                                <div class="hotel-price">
                                    <span class="hotel-price-amount">$300 <span class="hotel-price-type">/Per
                                            Night</span></span>
                                </div>
                                <div class="hotel-text-btn">
                                    {{-- <a href="{{route('category_show' , $category->id)}}">See Details <i class="fas fa-arrow-right"></i></a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- hotel area end -->