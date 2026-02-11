@extends('front.layouts.app')
@section('title', 'Blogs')
@section('content')
    <section>
        <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);"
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
            <div class="content-heading">
                <h1 class="title">Travel articles &amp; tips</h1>
                <div class="block-note">LATEST BLOGS</div>
            </div>
            <div class="row">
                {{-- {{dd($blogs)}} --}}
                @foreach ($blogs as $list)
                <div class="col-12 col-sm-6 col-md-4 mt-20">
                    <div class="popular-wrap d-flex flex-column">
                        <div class="images-holder">
                            <a href="{{ route('blog_detail', $list->slug) }}">
                                <figure class="content-image popular-img"> <img src="{{ getImage($list->image) }}" alt=""
                                        class="img-fluid">
                                </figure>
                            </a>
                        </div>
                        <div class="post-holder bg-light pt-3 pb-4 px-3">
                            <div class="review"><span><i class="bi bi-calendar-check"></i></span>{{ date('M d,Y', strtotime($list->created_at)) }}</div>
                            <h4 class="mt-20">{{ $list->title }}</h4>
                            <p>
                                <small>
                                    {!! strip_tags(Str::words($list->description, 50)) !!}
                                </small>
                            </p>

                            <a href="{{ route('blog_detail', $list->slug) }}" class="btn-read mt-20">Read More</a>
                        </div>
                    </div>
                </div>
               @endforeach
           
            </div>
         
            {{ $blogs->links('front.pagination') }}

            
            {{-- <div class="clearfix text-center mt-5">
                       <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true"><i
                                    class="bi bi-arrow-left"></i></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><i class="bi bi-arrow-right"></i></a>
                        </li>
                    </ul>
                </nav> 
            </div> --}}

        </div>

    </main>
@stop
