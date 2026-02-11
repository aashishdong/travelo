@extends('front.layouts.app')
@section('title',$blog->meta_title ?? $blog->title)
@section('css')
<style>
.blogs-list li{
  margin-left: 16px;
}

</style>
@endsection
@section('content')

<section>
  <div class="parallax inner-header" 
  data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
  style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
    <div class="container">
      <h2 class="title-breadcrumb">Blog</h2>
     </div>
  </div>
</section>
<section>
  <div class="container">
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Blog</li>
          </ol>
      </nav>
  </div>
  <div class="underline"></div>
</section>

<main class="all-section pt-20 pb-50">
  <div class="container">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-8 mt-20">
          <div class="blogdetails">
            <div class="post-holder">
              <div class="review"><span><i class="bi bi-calendar-check"></i></span>{{ date('M d,Y', strtotime($blog->created_at)) }} </div>
              <h4 class="mt-2">{{$blog->title}}</h4>
              {{-- {{dd($blog)}} --}}
              <div class="mt-20 mb-20">
                  <figure> 
                      <img src="{{ getImage($blog->image) }}" alt="" class="img-fluid">
                  </figure>
              </div>
            <p> {!!$blog->description!!}</p>
            </div>
          </div>
          {{-- <div class="rw-content">
              <div class="mt-30">
                      
                  <h3 class="tt-title mb-3">Leave a Reply</h3>
                  <p><small>Your email address will not be published.</small></p>
                  <form>
                     
                      <div class="form-floating mt-20">
                          <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
                          <label for="floatingTextarea2">Comments</label>
                        </div>
                      <div class="form-floating mt-20">
                          <input type="text" class="form-control" id="floatingInputGroup1" placeholder="Full Name">
                          <label for="floatingInputGroup1">Full Name</label>
                        </div>
                        <div class="form-floating mt-20">
                          <input type="text" class="form-control" id="floatingInputGroup1" placeholder="Email">
                          <label for="floatingInputGroup1">Email</label>
                        </div>
                        <button type="button" class="btn btn-button get-btn mt-20 rounded-3">Post Comments</button>
                  </form>
              </div>
              <div class="mt-30">
              
                  <h3 class="tt-title mb-3">One thought on “International Flights to Nepal”</h3>
                  <div class="client-review">
                      <div class="clearfix mb-30">
                          <div class="review-img"> <img src="assets/images/client.png" alt=""> </div>
                          <div class="review-info mt-20">
                            <h6 class="fw-normal">Randall Schwartz</h6>
                            <small class="fw-normal fst-italic">Traveller</small>
                            <p>
                              Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, 
                            </p>
      
                          </div>
                      </div>
                      <div class="clearfix mb-30 ms-5">
                          <div class="review-img"> <img src="assets/images/client.png" alt=""> </div>
                          <div class="review-info mt-20">
                            <h6 class="fw-normal">Randall Schwartz</h6>
                            <small class="fw-normal fst-italic">Traveller</small>
                            <p>
                              Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, 
                            </p>
      
                          </div>
                      </div>
                     
                    </div>
              </div>
          </div> --}}
        </div>
        @php
        $recents = App\Models\Blog::where('status', 1)->take(4)->get();
       
    @endphp
        <div class="col-12 col-sm-4 col-md-4 mt-20">
          <div class="expert-wrap mt-30">
              <h3 class="font-20">Recent Posts</h3>
              @foreach ($recents as $recent)
              <div class="clearfix mt-20">
                <div class="review-img"> <img src="{{ getImage($recent->image) }}" alt=""> </div>
                <div class="review-info mt-20">
                   
                    <h6 class="fw-normal"><a href="{{route('blog_detail',$blog->slug)}}">{{$recent->title}}</a> </h6>
                  <small class="fw-normal fst-italic">{{ date('M d,Y', strtotime($recent->created_at)) }}</small>
                 
                </div>
            </div>
              @endforeach
    
          </div>
          @php
          $allcateg = App\Models\Blogcategory::where('status', 1)->get();
              // dd($allcateg);
        @endphp
          <div class="expert-wrap mt-30">
              <h3 class="font-20">Categories</h3>
              <ul class="list-items blogs-list">
                @foreach ($allcateg as $catg)
                <li><a href="{{ route('category_list', $catg->slug) }}">{{$catg->title}}</a></li>
                  
                @endforeach
           
              </ul>
          </div>
        </div>
        
      </div>
     
  </div>
  
</main>

@stop
