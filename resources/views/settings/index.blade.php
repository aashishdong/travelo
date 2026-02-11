@extends('adminlte::page')

@section('title', 'Settings')

@section('content_header')
    <h1>
        {{ __('Setting') }}</h1>
@stop
@section('css')
    <style type="text/css">
        .fa-minus {
            display: block !important;
        }

        .fa-times {
            visibility: hidden !important;
        }
    </style>
@stop

@section('content')
    @if (Session::has('success'))
        <x-adminlte-callout theme="success" title="Success">
            {{ Session::get('success') }}
        </x-adminlte-callout>
    @endif
    <?php //print_r($arrangeddata);exit;
    ?>

    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_general" data-toggle="tab" class="active" aria-expanded="true">General</a></li>
            {{-- <li class=""><a href="#tab_home" data-toggle="tab" aria-expanded="false">Hompage1</a></li> --}}
            <li class=""><a href="#tab_homedetail" data-toggle="tab" aria-expanded="false">Homepage</a></li>

            
            <li class=""><a href="#tab_meta" data-toggle="tab" aria-expanded="false">Meta</a></li>
            <li class=""><a href="#tab_about" data-toggle="tab" aria-expanded="false">About</a></li>
            <li class=""><a href="#social_media" data-toggle="tab" aria-expanded="false">Social Media</a></li>
            <li class=""><a href="#banner-image" data-toggle="tab" aria-expanded="false">Banner Images</a></li>
            <li class=""><a href="#contact" data-toggle="tab" aria-expanded="false">Contact</a></li>
            {{-- <li class=""><a href="#home" data-toggle="tab" aria-expanded="false">Home</a></li> --}}

        </ul>

        <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class=" col-md-8">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_general">
                            <x-adminlte-card theme="info" theme-mode="outline">

                                <div class="form-group">
                                    <label for="name">
                                        Notification
                                    </label>
                                    <div class="input-group">
                                        <textarea name="notification" class="form-control"> @if (isset($arrangeddata['notification']))
{{ $arrangeddata['notification'] }}
@endif
</textarea>

                                    </div>
                                </div>
                                @php
                                    $config = [
                                        'height' => '200',
                                    ];
                                @endphp
                                {{-- <x-adminlte-text-editor Label="Welcome Message" name="whr_description" :config="$config">
                                    @if (isset($arrangeddata['whr_description']))
                                        {{ $arrangeddata['whr_description'] }}
                                    @endif
                                </x-adminlte-text-editor> --}}

                                <div class="form-group">
                                    <label for="welcome_video">
                                        Welcome Video
                                    </label>
                                    <div class="input-group">
                                        <input name="welcome_video" placeholder="eg:jfPFgTgLhRQ" class="form-control"
                                            value="@if (isset($arrangeddata['welcome_video'])) {{ $arrangeddata['welcome_video'] }} @endif">

                                    </div>
                                </div>

                                <x-adminlte-input-file name="logo" igroup-size="sm" placeholder="Choose a file..."
                                    label="Upload Logo">
                                    <x-slot name="prependSlot">
                                        <div class="input-group-text bg-lightblue">
                                            <i class="fas fa-upload"></i>
                                        </div>
                                    </x-slot>
                                </x-adminlte-input-file>
                                @if (isset($arrangeddata['logo']) && !empty($arrangeddata['logo']))
                                    <input type="hidden" class="previous_logo" name="previous_logo"
                                        value="{{ $arrangeddata['logo'] }}">
                                    <img class="imagelogoshow" src="{{ asset('/storage/') . $arrangeddata['logo'] }}"
                                        height="100" width="100">
                                    <a title="delete" href="" class="col-md-1 deletelogo"><i
                                            class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                                    <br>
                                @endif

                                <x-adminlte-input-file name="experience_logo" igroup-size="sm"
                                    placeholder="Choose a file..." label="Upload Experience Logo">
                                    <x-slot name="prependSlot">
                                        <div class="input-group-text bg-lightblue">
                                            <i class="fas fa-upload"></i>
                                        </div>
                                    </x-slot>
                                </x-adminlte-input-file>
                                @if (isset($arrangeddata['experience_logo']) && !empty($arrangeddata['experience_logo']))
                                    <input type="hidden" class="previous_experience_logo" name="previous_experience_logo"
                                        value="{{ $arrangeddata['experience_logo'] }}">
                                    <img class="imageexperienceshow"
                                        src="{{ asset('/storage/') . $arrangeddata['experience_logo'] }}" height="100"
                                        width="100">
                                    <a title="delete" href="" class="col-md-1 deleteexperienceimage"><i
                                            class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                                    <br>
                                @endif

                                <div class="form-group">
                                    <label for="name">
                                        Phone
                                    </label>
                                    <div class="input-group">
                                        <input id="name" name="phone" class="form-control"
                                            @if (isset($arrangeddata['phone'])) value="{{ $arrangeddata['phone'] }}" @endif>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="name">
                                        Email
                                    </label>
                                    <div class="input-group">
                                        <input type="email" name="email" class="form-control"
                                            @if (isset($arrangeddata['email'])) value="{{ $arrangeddata['email'] }}" @endif>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="address">
                                        Address
                                    </label>
                                    <div class="input-group">
                                        <input type="address" name="address" class="form-control"
                                            @if (isset($arrangeddata['address'])) value="{{ $arrangeddata['address'] }}" @endif>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="website">
                                        Website
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="website" class="form-control"
                                            @if (isset($arrangeddata['website'])) value="{{ $arrangeddata['website'] }}" @endif>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="map_url">
                                        Map Url
                                    </label>
                                    <div class="input-group">
                                        <textarea name="map_url" class="form-control">
  @if (isset($arrangeddata['map_url']))
{{ $arrangeddata['map_url'] }}
@endif
</textarea>
                                    </div>
                                </div>

                                <x-adminlte-text-editor Label="Expertize Text" name="expertize_text" :config="$config">
                                    @if (isset($arrangeddata['expertize_text']))
                                        {{ $arrangeddata['expertize_text'] }}
                                    @endif
                                </x-adminlte-text-editor>

                                <div class="form-group">
                                    <label for="footer_text">
                                        Footer Text
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="footer_text" class="form-control"
                                            @if (isset($arrangeddata['footer_text'])) value="{{ $arrangeddata['footer_text'] }}" @endif>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Trip Of The Month</label>
                                    <select class="form-control col-md-12" name="trip_month">
                                        <option>--Trip Of The Month--</option>
                                        @foreach ($tours as $tour)
                                            <option value="{{ $tour->title }}" {{ isset($arrangeddata['trip_month']) && $arrangeddata['trip_month'] == $tour->title ? 'selected' : '' }}>{{ $tour->title }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="footer_text">
                                        Location
                                    </label>
                                    <div class="input-group">
                                        <input type="text" placeholder="Location" name="location"
                                            class="form-control"
                                            @if (isset($arrangeddata['location'])) value="{{ $arrangeddata['location'] }}" @endif>
                                    </div>
                                </div>

                            </x-adminlte-card>
                            <!-- <x-adminlte-card theme="info" theme-mode="outline"  title="Footer Branches info" collapsible>
                   @php
                       $config = [
                           'height' => '200',
                       ];
                   @endphp
   
                  </x-adminlte-card> -->
                        </div>
                        <div class="tab-pane" id="tab_home">
                            <x-adminlte-card theme="info" theme-mode="outline">
                                <x-adminlte-text-editor Label="Tour" name="tour_detail" :config="$config">
                                    @if (isset($arrangeddata['tour_detail']))
                                        {{ $arrangeddata['tour_detail'] }}
                                    @endif
                                </x-adminlte-text-editor>
                                <x-adminlte-text-editor Label="Destination" name="destination_detail" :config="$config">
                                    @if (isset($arrangeddata['destination_detail']))
                                        {{ $arrangeddata['destination_detail'] }}
                                    @endif
                                </x-adminlte-text-editor>
                                <x-adminlte-text-editor Label="Listing Page Detail" name="listing_page_detail"
                                    :config="$config">
                                    @if (isset($arrangeddata['listing_page_detail']))
                                        {{ $arrangeddata['listing_page_detail'] }}
                                    @endif
                                </x-adminlte-text-editor>
                                <x-adminlte-input-file name="banner_image" igroup-size="sm"
                                    placeholder="Choose a file..." label="Upload Banner Image">
                                    <x-slot name="prependSlot">
                                        <div class="input-group-text bg-lightblue">
                                            <i class="fas fa-upload"></i>
                                        </div>
                                    </x-slot>
                                </x-adminlte-input-file>
                                @if (isset($arrangeddata['banner_image']) && !empty($arrangeddata['banner_image']))
                                    <input type="hidden" class="previous_logo" name="previous_banner_logo"
                                        value="{{ $arrangeddata['banner_image'] }}">
                                    <img class="imageshow" src="{{ asset('/storage/') . $arrangeddata['banner_image'] }}"
                                        height="100" width="100">
                                    <a title="delete" href="" class="col-md-1 deleteimage"><i
                                            class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                                    <br>
                                @endif

                                <x-adminlte-input-file name="testimonial_image" igroup-size="sm"
                                    placeholder="Choose a file..." label="Upload Testimonial Image">
                                    <x-slot name="prependSlot">
                                        <div class="input-group-text bg-lightblue">
                                            <i class="fas fa-upload"></i>
                                        </div>
                                    </x-slot>
                                </x-adminlte-input-file>
                                @if (isset($arrangeddata['testimonial_image']) && !empty($arrangeddata['testimonial_image']))
                                    <input type="hidden" class="previous_testimonial_image"
                                        name="previous_testimonial_image"
                                        value="{{ $arrangeddata['testimonial_image'] }}">
                                    <img class="imageshow"
                                        src="{{ asset('/storage/') . $arrangeddata['testimonial_image'] }}"
                                        height="100" width="100">
                                    <a title="delete" href="" class="col-md-1 deleteimage"><i
                                            class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                                    <br>
                                @endif

                                <div class="form-group">
                                    <label for="banner_title">
                                        Banner Title
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="banner_title" class="form-control"
                                            @if (isset($arrangeddata['banner_title'])) value="{{ $arrangeddata['banner_title'] }}" @endif>
                                    </div>
                                </div>
                            </x-adminlte-card>
                        </div>
                        <div class="tab-pane" id="tab_homedetail">
                            @include('settings.home')
                        </div>
                        <div class="tab-pane" id="tab_meta">

                            @include('settings.meta')

                        </div>

                        <div class="tab-pane" id="tab_about">

                            @include('settings.about')

                        </div>
                        <div class="tab-pane" id="social_media">

                            @include('settings.social_media')

                        </div>
                        <div class="tab-pane" id="banner-image">

                            @include('settings.banner_image')

                        </div>
                        <div class="tab-pane" id="contact">

                            <x-adminlte-card theme="info" theme-mode="outline">
                                <x-adminlte-text-editor Label="Contact Description" name="contact_description"
                                    :config="$config">
                                    @if (isset($arrangeddata['contact_description']))
                                        {{ $arrangeddata['contact_description'] }}
                                    @endif
                                </x-adminlte-text-editor>




                                <div class="card-info card-outline">
                                    
                                    <div class="form-group">
                                        <label for="banner_title">
                                            Expert One
                                        </label>
                                        <div class="input-group">
                                            <input type="number" name="contact_one" class="form-control"
                                                @if (isset($arrangeddata['contact_one'])) value="{!! $arrangeddata['contact_one'] !!}" @endif>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="banner_title">
                                            Expert Two
                                        </label>
                                        <div class="input-group">
                                            <input type="number" name="contact_two" class="form-control"
                                                @if (isset($arrangeddata['contact_two'])) value="{!! $arrangeddata['contact_two'] !!}" @endif>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="banner_title">
                                            Expert Three
                                        </label>
                                        <div class="input-group">
                                            <input type="number" name="contact_three" class="form-control"
                                                @if (isset($arrangeddata['contact_three'])) value="{!! $arrangeddata['contact_three'] !!}" @endif>
                                        </div>
                                    </div>
                                </div>




                            </x-adminlte-card>


                        </div>


                    </div>
                </div>
                <div class="col-md-4">
                    <x-adminlte-card theme="info" theme-mode="outline">
                        <x-adminlte-button type="submit" label="Submit" theme="primary" icon="fas fa-key" />
                    </x-adminlte-card>
                </div>
            </div>
        </form>
    </div>


@stop
@section('js')
    <script>
        // $('.deleteimage').click(function(e) {
        //     e.preventDefault();
        //     $('.imageshow').hide();
        //     $('.previous_logo').val('');
        //     $(this).hide();
        // })

        $('.deleteexperienceimage').click(function(e) {
            e.preventDefault();
            $('.imageexperienceshow').hide();
            $('.previous_experience_logo').val('');
            $(this).hide();
        })

        $('.deletelogo').click(function(e) {
            e.preventDefault();
            $('.previous_logo').hide();
            $('.previous_team_banner').val('');
            $(this).hide();
        })
    </script>
@stop
