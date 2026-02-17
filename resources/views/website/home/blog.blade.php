 <!-- blog area -->
        <div class="blog-area pt-120 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline"><i class="far fa-plane"></i> Our Blog</span>
                            <h2 class="site-title">Our Latest Blog & News</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                          <div class="blog-item wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s">
                            <span class="blog-date">August 25, 2025</span>
                            <div class="blog-item-img">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Thumb">
                            </div>
                            <div class="blog-item-info">
                                <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="#"><i class="far fa-user-circle"></i> Aashish</a></li>
                                        <li><a href="#"><i class="far fa-comments"></i> 25.5k Comments</a></li>
                                    </ul>
                                </div>
                                <h4 class="blog-title">
                                    <a href="blog-single.html">{{$blog->title}}</a>
                                </h4>
                                <a class="theme-btn mt-3" href="{{route('blog_show', $blog->id)}}">Read More <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
        <!-- blog area end -->
        </main>