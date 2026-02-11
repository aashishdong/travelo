@extends('front.layouts.app')

@section('content')
<!-- @php 
$banner_image = 'storage/'.settingsdata('team_banner_image');
@endphp
<section class="page-banner-section" style="background-image: url({{$banner_image}})">
    <div class="container">
        <div class="banner-contents">
           {!!settingsdata('team_banner_description')!!}
        </div>
    </div>

</section> -->

<section class="team-page-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class=" contact-heading" style="padding-bottom: 40px;">
                    <h2>Meet Our Experties</h2>
                    <p>We are a team of professionals who share a common devotion to the outdoors and are committed to
                        world travel.</p>


                </div>

            </div>
        </div>

        <div class="team-tabs-wrapper">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                @foreach($teamcategories as $k=>$category)
                <li class="nav-item">
                    <a class="nav-link @if($k==0)active @endif" id="pills-management-team-tab{{$k+1}}" data-toggle="pill"
                        href="#pills-management-team{{$k+1}}" role="tab" aria-controls="pills-management-team{{$k+1}}"
                        aria-selected="true">{{$category->name}}</a>
                </li>
                @endforeach

              


            </ul>

            <div class="tab-content" id="pills-tabContent">
                 @foreach($teamcategories as $k=>$category)
                <div class="tab-pane fade @if($k==0) show active @endif" id="pills-management-team{{$k+1}}" role="tabpanel"
                    aria-labelledby="pills-home-tab">
                    @foreach($category->teams as $team)
                    <div class="tabs-contents">
                        <div class="tabs-images">
                        <a href="{{route('team_detail',$team->slug)}}"><img src='{{asset("storage/").$team->image}}'
                                alt="{{$team->name}}"></a>

                        </div>
                        <div class="details  right-details ">
                            <span class="designation">{{$team->designation}}</span>
                            <h3>{{$team->name}}</h3>
                            <p>
                                {{$team->summery}}
                            </p>
                            <div class="link">
                                <a href="{{route('team_detail',$team->slug)}}" class="button-link ">
                                    <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>
                                    Read More
                                </a>

                            </div>

                        </div>

                    </div>
                    @endforeach

                 


                </div>
                @endforeach

                


            </div>

        </div>
    </div>


</section>



<!-- team-section -->
<!-- @include('front.tours.team') -->

@stop