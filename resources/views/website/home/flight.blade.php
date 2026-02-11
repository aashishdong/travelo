<!-- flight area -->
        <div class="flight-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Flight</span>
                            <h2 class="site-title">Our Most Popular Tours</h2>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center">
                    @foreach ($tours as $tour)
                        {{-- @if($tour->highlight == 1) --}}

                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="flight-item wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s">
                                    <a href="#" class="add-wishlist"><i class="far fa-heart"></i></a>
                                    <div class="flight-img">
                                        <img src="{{ asset('storage/' . $tour->image) }}" alt="">
                                    </div>
                                    <div class="flight-content">
                                        <div class="flight-title">
                                            <div class="flight-title-info">
                                                <img src="{{ asset($tour->image) }}" alt="">
                                                <h4><a href="#">{{$tour->title}} <i class="far fa-exchange"></i></a></h4>
                                            </div>
                                            <p class="flight-date"><i class="far fa-calendar-days"></i> Aug 01, 2025 - Aug 30,
                                                2025</p>
                                        </div>
                                        <div class="flight-bottom">
                                            <div class="flight-price">
                                                From <span>$300</span>
                                            </div>
                                            <div class="flight-text-btn">
                                                <a href="">See Details <i class="fas fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {{-- @endif --}}
                    @endforeach
                   
                    <div class="text-center mt-3 wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s">
                        <a href="flight-grid.html" class="theme-btn">Discover More<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- flight area end -->
        {{-- {{route('blog_show')}} --}}