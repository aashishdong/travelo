<section class="section-blog">
    <div class="container">
        <div class="tours-texts d-flex">
            <div class="vl-top"></div>
            <h3 class="left-title">
                Blogs
            </h3>
            <div class="vl-top"></div>


        </div>
        <div class="section-body pb-5">
            <div class="row">
                @if(App\Models\Blog::where('post_type','blog')->latest()->get()->take(3))
                @foreach(App\Models\Blog::where('post_type','blog')->latest()->get()->take(3) as $blogs)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('blog',['posttype'=>$blogs->post_type,'slug'=>$blogs->slug]) }}">
                        <img src="{{ getImage($blogs->image) }}" alt="">
                    </a>
                     <a href="{{ route('blog',['posttype'=>$blogs->post_type,'slug'=>$blogs->slug]) }}">
                    <div class="blog-title mt-3 mb-2">
                        {{ $blogs->title }}
                    </div>
                    </a>
                     <a href="{{ route('blog',['posttype'=>$blogs->post_type,'slug'=>$blogs->slug]) }}">
                    <div class="blog-desc desc-black">
                        {{ $blogs->excerpt }}
                    </div>
                </a>
                </div>
                @endforeach
                @endif

            </div>
        </div>
        <button onclick="bloglist()" class="btn btn-warning d-block m-auto">View All</button>
    </div>
</section>