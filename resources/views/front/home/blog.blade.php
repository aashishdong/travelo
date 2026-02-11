{{-- @if(count($blogs) > 0)
<section class='blogs-section'>
    <div class='blog-circle'>
        <img src='assets/images/blog-circle.png' alt=''>
    </div>
    <div class='section-title'>
        <h2>Blogs</h2>
    </div>
    <div class='container'>
        <div class='blogs-contents'>
            @foreach($blogs as $key=>$blog)
            @if($key == 0)
            <div class='blog-left'>
                <a href="{{route('blog_detail',$blog->slug)}}">
                    <div class='main-blog-image'>

                        <img src='{{getImage($blog->image)}}' alt='{{$blog->title}}'>
                        <div class="popup-date">
                            <span class="day">{{date('d', strtotime($blog->created_at))}} </span><span class="month">{{date('M', strtotime($blog->created_at))}}</span>
                        </div>
                        <div class='blog-left-details'>

                            <p>{{$blog->title}}</p>
                        </div>



                    </div>
                </a>

            </div>
          
            @endif
            @endforeach
           
            <div class='blog-right'>
            @foreach($blogs as $key=>$blog)
                @if($key > 0)
                    <div class='blog-right-elements'>
                        <div class='blog-right-image'>
                            <a href="{{route('blog_detail',$blog->slug)}}"><img src='{{getImage($blog->image)}}' alt='{{$blog->title}}'></a>
                            
                        </div>
                        <div class='blog-details'>
                            <span>{{date('D d,M Y', strtotime($blog->created_at))}}</span>
                            <p><a href="{{route('blog_detail',$blog->slug)}}">{{$blog->title}}</a> </p>
                        </div>
                    </div>
                @endif
             @endforeach
            </div>
            
        </div>
    </div>
</section>
@endif --}}



<section class="all-section bg-white pt-30 pb-50">
    <div class="container">
      <div class="content-heading">
        <h1 class="title">New & Noteworthy</h1>
        <div class="block-note">THROUGH OUR EYES</div>
      </div>
      @if(count($blogs) > 0)
      <div class="row">
        @foreach($blogs as $key=>$blog)
        <div class="col-12 col-sm-6 col-md-4">
          <div class="popular-wrap d-flex flex-column mt-20">
            <div class="images-holder">
              <a href="{{route('blog_detail',$blog->slug)}}">
                <figure class="content-image popular-img"> <img src="{{getImage($blog->image)}}" alt="{{$blog->title}}" class="img-fluid">
                </figure>
              </a>

            </div>
            <div class="post-holder bg-light pt-3 pb-4 px-3">
              
              <div class="review"><span><i class="bi bi-calendar-check"></i></span> {{date('M d,Y', strtotime($blog->created_at))}} </div>
              <h4 class="mt-20">{{$blog->title}}</h4>
              <p>
                
                <small>
                  {!! strip_tags(Str::words($blog->description, 50)) !!}
                  {{-- {!!$blog->description!!} --}}
                </small>
              </p>

              <a href="{{route('blog_detail',$blog->slug)}}" class="btn-read mt-20">Read More</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @endif 
      <div class="btn-block text-center">
        <a href="{{route('blogs')}}" class="btn btn-button btn-tertiary mt-50 "> Explore All </a>
      </div>

    </div>
  </section>