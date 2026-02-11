@extends('front.layouts.app')
@section('title','Team-'.$team->name)
@section('content')
<div class="team-page-section">
    <div class="container">

        <div class="team-tabs-wrapper">
            <!-- <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link" id="pills-management-team-tab" data-toggle="pill" href="#pills-management-team"
                        role="tab" aria-controls="pills-management-team" aria-selected="true">MANAGEMENT TEAM</a>
                </li>


            </ul> -->

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade  show active " id="pills-management-team" role="tabpanel"
                    aria-labelledby="pills-home-tab">
                    <div class="tabs-contents">
                        <div class="tabs-images">
                            <img src='{{asset("storage/").$team->image}}'
                                style="width:100%">

                        </div>
                        <div class="details  right-details ">
                            <span class="designation">{{$team->designation}}</span>
                            <h3>{{$team->name}}</h3>
                            <p>
                            </p>
                            <p>{!!$team->content!!}<br></p>
                            <p></p>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>
</div>
@endsection