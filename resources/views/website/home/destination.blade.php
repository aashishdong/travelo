        <!-- destination area -->
        <div class="destination-area bg pt-80 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Destination</span>
                            <h2 class="site-title">Our Most Popular Destinations</h2>
                        </div>
                    </div>
                </div>
                <div class="destination-slider owl-carousel owl-theme wow fadeInUp" data-wow-duration="1s"
                    data-wow-delay=".25s">
                    @foreach ($destinations as $destination)
                        <div class="destination-item">
                            <div class="destination-img">
                                <img src="{{ asset('storage/' . $destination->image) }}" class="img-fluid w-100"
                                    style="height: 250px; object-fit: cover;" alt="">
                                <a href="{{ route('destination_show', $destination->id) }}" class="destination-btn"><i
                                        class="far fa-arrow-right"></i></a>

                            </div>
                            <div class="destination-info">
                                <h4><a href="#">{{ $destination->title }}</a></h4>
                                <div class="destination-rate">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fal fa-star"></i>
                                    <span>(2.5k Reviews)</span>
                                </div>
                                <div class="destination-more-info">
                                    <div class="destination-more-info">
                                        <span><i class="far fa-backpack"></i> Start $50</span>
                                        <span><i class="far fa-earth-americas"></i> 35 Tour</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                   
                </div>
            </div> <div class="text-center mt-3 wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s"
                        style="visibility: visible; animation-duration: 1s; animation-delay: 0.25s; animation-name: fadeInUp;">
                        <a href="{{route('destination.index')}}" class="theme-btn">Discover More<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
        </div>
        <!-- destination area end -->
