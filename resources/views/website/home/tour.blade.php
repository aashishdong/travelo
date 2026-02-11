<!-- tour area -->
        <div class="tour-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading-inline mb-50">
                            <div>
                                <span class="site-title-tagline"><i class="far fa-plane"></i> Blogs</span>
                                <h2 class="site-title">Our Most Popular Blogs</h2>
                            </div>
                            <div class="filter-controls">
                                <ul class="filter-btns">
                                    <li class="active" data-filter="*">All Blogs</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row filter-box">
                    
                    
                    @foreach ($blogs as $blog)
                    <div class="col-md-6 col-lg-4 col-xl-3 filter-item cat1">
                        <div class="tour-item">
                            <div class="tour-img">
                                <span class="badge badge-discount">25% Save</span>
                                <img src="assets/website/img/tour/01.jpg" alt="">
                                <a href="#" class="add-wishlist"><i class="far fa-heart"></i></a>
                            </div>
                            <div class="tour-content">
                                <div class="tour-top">
                                    <a href="#" class="tour-category"><i class="far fa-tag"></i> Historical</a>
                                    <span class="tour-place"><i class="far fa-earth-americas"></i> 10 Places</span>
                                </div>
                                <h4 class="tour-title"><a href="tour-single.html">{{($blog->title)}}</a></h4>
                                <p><i class="far fa-location-dot"></i> 25/B Milford Road, New York</p>
                                <div class="hotel-rate">
                                    <span class="badge"><i class="far fa-star"></i> 5.0</span>
                                    <span class="hotel-rate-type">Excellent</span>
                                    <span class="hotel-rate-review">(2.5k Reviews)</span>
                                </div>
                                <div class="tour-duration"><i class="far fa-clock"></i> 5 Days 4 Nights Trip</div>
                                <div class="tour-bottom">
                                    <div class="tour-price">
                                        From <span>$500</span>
                                    </div>
                                    <div class="tour-text-btn">
                                        <a href="tour-single.html">See More <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                   
                </div>
            </div>
        </div>
        <!-- tour area end -->