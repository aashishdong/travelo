    <!-- team-area -->
        <div class="team-area py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Our Team</span>
                            <h2 class="site-title">Meet With Our Experts Team</h2>
                        </div>
                    </div>
                </div>
                <div class="row g-5">
                    @foreach ($teams as $team)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                            
                        <div class="team-item wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s">
                            <div class="team-img">
                                <img src="{{getImage($team->image)}}" alt="thumb">
                            </div>
                            <div class="team-content">
                                <div class="team-bio">
                                    <h5><a href="#">{{$team->name}}</a></h5>
                                    <span>{{$team->designation}}</span>
                                </div>
                                
                                <div class="team-social">
                                    <ul class="team-social-btn">
                                        <li><span><i class="far fa-share-alt"></i></span></li>
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-x-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- team-area end -->