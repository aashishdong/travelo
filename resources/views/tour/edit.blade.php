@extends('adminlte::page')

@section('title', 'Tour')

@section('content_header')
    <h1>{{ __('Add Tour') }}</h1>
@stop

@section('content')
    @if (Session::has('success'))
        <x-adminlte-callout theme="success" title="Success">
            {{ Session::get('success') }}
        </x-adminlte-callout>
    @endif
    <x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable
        maximizable>

    </x-adminlte-card>
@section('css')
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
    <link href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />

    <style>
        .ck-editor__editable_inline {
            min-height: 200px;
        }

        hr {
            margin-top: 0rem !important;
        }

        .tourform input {
            margin-bottom: 1%;
        }

        .tourform textarea {
            margin-bottom: 1%;
        }

        .display_multiple_images {
            display: inline-block;
        }

        .remove-image {
            position: absolute;
            padding: 3px;
            background-color: #2c1010;
            display: inline-block;
            color: #fff;
            margin-left: 5px;
        }
    </style>
@stop


<div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab_general" data-toggle="tab" class="active" aria-expanded="true">General</a></li>
        <li class=""><a href="#tab_itineray" data-toggle="tab" aria-expanded="false">Itinerary</a></li>
        <li class=""><a href="#tab_includes" data-toggle="tab" aria-expanded="false">Includes</a></li>
        <li class=""><a href="#tab_excludes" data-toggle="tab" aria-expanded="false">Excludes</a></li>
        <li class=""><a href="#tab_meta" data-toggle="tab" aria-expanded="false">Meta</a></li>
        <li class=""><a href="#tab_price_days" data-toggle="tab" aria-expanded="false">Price and Reviews</a></li>
        <li class=""><a href="#tab_highlghts" data-toggle="tab" aria-expanded="false">Trip HighLights</a></li>
        <li class=""><a href="#tab_shortcut" data-toggle="tab" aria-expanded="false">Shortcuts</a></li>

    </ul>

    <form method="post" action="{{ route('admin.tour.update', $singledata->id) }}" id="myform"
        data-tourid="{{ $singledata->id }}" enctype="multipart/form-data">

        @csrf

        <div class="row">
            <div class="tourform col-md-8">
                <x-adminlte-card theme="info" theme-mode="outline">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_general">
                            <x-adminlte-input label="Title*" name="title" value="{{ $singledata->title }}"
                                data-id="{{ $singledata->id }}" />

                            <div class="form-group">
                                @php
                                $config = [
                                "height" => "200",
          
                                ]
                              @endphp
                                <x-adminlte-text-editor Label="Over view" name="over_view" :config="$config" >{!! $singledata->over_view!!}
                                </x-adminlte-text-editor>
                                {{-- <label>Over view</label>
                                <textarea class="editor1" name="over_view">{{ $singledata->over_view }}</textarea> --}}
                            </div>
                            <div class="form-group">
                                <label>Start at</label>
                                <input class="form-control" type="text" name="start_at"
                                    value="{{ $singledata->start_at }}">
                            </div>
                            <div class="form-group">
                                <label>End at</label>
                                <input class="form-control" type="text" name="end_at"
                                    value="{{ $singledata->end_at }}">
                            </div>
                            <div class="form-group">
                                <label>Transport</label>
                                <input class="form-control" type="text" name="transport"
                                    value="{{ $singledata->transport }}">
                            </div>
                            <!-- <div class="form-group">
         <label>Duration</label>
         <input class="form-control" type="text"  name="duration" value="{{ $singledata->duration }}">
        </div> -->
                            <div class="form-group">
                                <label>Trip grade</label>
                                <input class="form-control" type="text" name="trip_grade"
                                    value="{{ $singledata->trip_grade }}">
                            </div>
                            <div class="form-group">
                                <label>Max Altitude</label>
                                <input class="form-control" type="text" name="max_altitude"
                                    value="{{ $singledata->max_altitude }}">
                            </div>
                            <div class="form-group">
                                <label>Accomodation</label>
                                <input class="form-control" type="text" name="accomodation"
                                    value="{{ $singledata->accomodation }}">
                            </div>


                            <div class="form-group">
                                <label>Terms and Conditions</label>
                                <textarea class="editor2" name="terms_conditions">{{ $singledata->terms_conditions }} </textarea>
                            </div>
                            {{-- <div class="form-group">
                                <label>Equipments</label>
                                <textarea class="editor3" name="equipments">{{ $singledata->equipments }} </textarea>
                            </div> --}}

                            <div class="form-group  col-md-8">
                                <label>Important Note</label>

                                <textarea class="form-control" name="imp_note">{{ $singledata->imp_note }} </textarea>
                            </div>
                            @php
                                $config = [
                                    'height' => '200',
                                ];
                            @endphp
                            <x-adminlte-text-editor Label="Essential Information" name="useful_information" :config="$config">
                                @if (isset($singledata->useful_information))
                                    {{ $singledata->useful_information }}
                                @endif
                            </x-adminlte-text-editor>
                            <!-- 	<div class="form-group">
      <label>FAQ's</label>
      <textarea class="editor4" name="faq">{{ $singledata->faq }}</textarea>
     </div>
    -->

                            <?php
                            
                            $faqans = json_decode($singledata->faq_description);
                            
                            ?>
                            <div class="form-group">
                                <label>Faqs</label>
                                <div class="appendfaq">
                                    @if (!empty($singledata->faq) && !empty($faqans))
                                        @foreach (json_decode($singledata->faq) as $key => $faq)
                                            <div class="row faq" id="add_faq{{ $key + 1 }}">

                                                <input class="form-control col-md-11" type="text" name="faq[]"
                                                    placeholder="write your question here"
                                                    value="{{ $faq }}">

                                                <a title="delete row" href="" class="col-md-1 clearfaq"><i
                                                        class="fa fa-trash alert alert-danger" height="50"
                                                        width="50"></i></a>
                                                <textarea class="col-md-11 summernote" placeholder="write answer here here..." name="faq_description[]">{{ $faqans[$key] ?? '' }}</textarea>


                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row faq" id="add_faq1">

                                            <input class="form-control col-md-11" type="text" name="faq[]"
                                                placeholder="write your question here">

                                            <a title="delete row" href="" class="col-md-1 clearfaq"><i
                                                    class="fa fa-trash alert alert-danger" height="50"
                                                    width="50"></i></a>
                                            <textarea class="col-md-11 summernote" placeholder="write answer here here..." name="faq_description[]"></textarea>

                                        </div>
                                    @endif
                                </div>
                                <hr>
                                <x-adminlte-button type="button" class="add_faq_input" label="Add Faq"
                                    theme="secondary" icon="" />
                            </div>



                            <x-adminlte-input label="Slug*" name="slug" value="{{ $singledata->slug }}" />

                            <x-adminlte-input-file name="map_image" onchange="loadFileMapImage(event)"
                                igroup-size="sm" placeholder="Choose a file..." label="Upload Map Image">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text bg-lightblue">
                                        <i class="fas fa-upload"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input-file>
                            <img id="outputmapimage" width="100" height="100" />
                            @if (!empty($singledata->map_image))
                                <input type="hidden" class="previous_map_image" name="previous_map_image"
                                    value="{{ $singledata->map_image }}">
                                <img class="mapimageshow" src="{{ asset('/storage') . $singledata->map_image }}"
                                    height="100" width="100">
                                <button type="button" title="delete" class="alert alert-danger deletemapimage"
                                    height="30">Delete</button>
                                <br>
                            @endif
                            <x-adminlte-input-file name="image" onchange="loadFileFeaturedImage(event)"
                                igroup-size="sm" placeholder="Choose a file..." label="Upload Featured Image">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text bg-lightblue">
                                        <i class="fas fa-upload"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input-file>
                            <img id="outputimage" width="100" height="100" />
                            @if (!empty($singledata->image))
                                <input type="hidden" class="previous_image" name="previous_image"
                                    value="{{ $singledata->image }}">
                                <img class="imageshow" src="{{ asset('/storage') . $singledata->image }}"
                                    height="100" width="100">
                                <button type="button" title="delete" class="alert alert-danger deleteimage"
                                    height="30">Delete</button>
                                <br>
                            @endif

                            <div class="form-group col-md-8">
                                <label>Video</label>
                                <input class="form-control" type="text" name="video"
                                    value="{{ $singledata->video }}">
                            </div>

                            <div class="form-group col-md-8">
                                <label>Map Url</label>
                                <textarea class="form-control" name="map_url">{{ $singledata->map_url }}</textarea>
                            </div>
                        </div>
                        <div class="tab-pane " id="tab_itineray">


                            <!-- itineray -->
                            <?php
                            
                            $itineraydescrip = json_decode($singledata->itineray_description);
                            // print_r($singledata);exit;
                            $daymeta = json_decode($singledata->day_meta);
                            
                            ?>
                            @if ($singledata->itineray != 'null')
                                <div class="form-group ">
                                    <label>Itinerary</label>
                                    <!-- <div class="sortable"> -->


                                    @foreach (json_decode($singledata->itineray) as $key => $itenary)
                                        <?php
                                        
                                        if (!is_array($daymeta->accommodation)) {
                                            $accommodation = (array) json_decode($daymeta->accommodation);
                                        } else {
                                            $accommodation[$key + 1] = [];
                                        }
                                        
                                        if (!is_array($daymeta->meal)) {
                                            $meal = (array) json_decode($daymeta->meal);
                                        } else {
                                            $meal[$key + 1] = [];
                                        }
                                        
                                        // print_r($meal);exit;
                                        
                                        ?>

                                        <li class="ui-state-default">
                                            <div class="row itineray" id="add_row{{ $key + 1 }}">

                                                <input class="form-control col-md-11" type="text"
                                                    name="itineray[]" placeholder="write your itineray here"
                                                    value="{{ $itenary }}">

                                                <a title="delete row" href=""
                                                    class="col-md-1 clearitineray"><i
                                                        class="fa fa-trash alert alert-danger" height="50"
                                                        width="50"></i></a>

                                                <textarea class="col-md-11 summernote" placeholder="write itineray description here..."
                                                    name="itineray_description[]">
@if (isset($itineraydescrip[$key]))
{!! $itineraydescrip[$key] !!}
@endif
</textarea>

                                                <div class="yh-day-meta row">
                                                    <div class="group  col-md-3 sortableSelect">
                                                        <select class="form-control select2"
                                                            name="accommodation[{{ $key + 1 }}][]"
                                                            multiple="multiple">

                                                            <option>--select your accomodation here--</option>
                                                            <option value="one_star"
                                                                @if (isset($accommodation[$key + 1]) && in_array('one_star', $accommodation[$key + 1])) selected @endif>1 star
                                                                hotel</option>
                                                            <option value="two_star"
                                                                @if (isset($accommodation[$key + 1]) && in_array('two_star', $accommodation[$key + 1])) selected @endif>2 star
                                                                hotel</option>
                                                            <option value="three_star"
                                                                @if (isset($accommodation[$key + 1]) && in_array('three_star', $accommodation[$key + 1])) selected @endif>3 star
                                                                hotel</option>
                                                            <option value="four_star"
                                                                @if (isset($accommodation[$key + 1]) && in_array('four_star', $accommodation[$key + 1])) selected @endif>4
                                                                star hotel</option>
                                                            <option value="five_star"
                                                                @if (isset($accommodation[$key + 1]) && in_array('five_star', $accommodation[$key + 1])) selected @endif>5
                                                                star hotel</option>
                                                            <option value="tea_house"
                                                                @if (isset($accommodation[$key + 1]) && in_array('tea_house', $accommodation[$key + 1])) selected @endif>Tea
                                                                house</option>
                                                            <option value="camping"
                                                                @if (isset($accommodation[$key + 1]) && in_array('camping', $accommodation[$key + 1])) selected @endif>
                                                                Camping</option>
                                                            <option value="monastery"
                                                                @if (isset($accommodation[$key + 1]) && in_array('monastery', $accommodation[$key + 1])) selected @endif>
                                                                Monastery</option>
                                                        </select>
                                                    </div>

                                                    <div class="group col-md-3 sortabldeselectmeal">
                                                        <select class="form-control select2"
                                                            name="meal[{{ $key + 1 }}][]" multiple="multiple">
                                                            <option>--select your meal here--</option>
                                                            <option value="no_meal"
                                                                @if (isset($meal[$key + 1]) && in_array('no_meal', $meal[$key + 1])) selected @endif>No
                                                                meal</option>
                                                            <option value="breakfast"
                                                                @if (isset($meal[$key + 1]) && in_array('breakfast', $meal[$key + 1])) selected @endif>
                                                                Breakfast</option>
                                                            <option value="launch"
                                                                @if (isset($meal[$key + 1]) && in_array('launch', $meal[$key + 1])) selected @endif>
                                                                Launch</option>
                                                            <option value="dinner"
                                                                @if (isset($meal[$key + 1]) && in_array('dinner', $meal[$key + 1])) selected @endif>
                                                                Dinner</option>
                                                            <option value="tea_coffee"
                                                                @if (isset($meal[$key + 1]) && in_array('tea_coffee', $meal[$key + 1])) selected @endif>
                                                                Tea/Coffe</option>

                                                        </select>
                                                    </div>

                                                    @if ($daymeta->altitude)
                                                        <div class="group col-md-3">
                                                            <input class="form-control " type="text"
                                                                name="altitude[]"
                                                                placeholder="write your max altitude here"
                                                                @if (!empty($daymeta) && isset($daymeta->accommodation[$key])) value="{{ $daymeta->altitude[$key] }}" @endif>
                                                        </div>
                                                    @else
                                                        <div class="group col-md-3">
                                                            <input class="form-control " type="text"
                                                                name="altitude[]"
                                                                placeholder="write your max altitude here"
                                                                value="">
                                                        </div>
                                                    @endif


                                                    <div class="group col-md-3">
                                                        <input class="form-control col-md-11" type="text"
                                                            name="distance[]" placeholder="write your distance here"
                                                            @if (isset($daymeta->distance)) value="{{ $daymeta->distance[$key] }}" @endif>
                                                    </div>

                                                    <div class="group col-md-3">
                                                        <input class="form-control col-md-11" type="text"
                                                            name="location[]" placeholder="write location"
                                                            @if (isset($daymeta->location)) value="{{ $daymeta->location[$key] }}" @endif>
                                                    </div>
                                                    <div class="group col-md-3">
                                                        <input class="form-control col-md-11" type="text"
                                                            name="grade[]" placeholder="write grade"
                                                            @if (isset($daymeta->grade)) value="{{ $daymeta->grade[$key] }}" @endif>
                                                    </div>
                                                </div>


                                            </div>
                                        </li>
                                    @endforeach



                                    <!-- </div> -->
                                    <div class="repeatable"></div>
                                    <hr>
                                    <x-adminlte-button type="button" class="add_itenery" label="Add Itineray"
                                        theme="secondary" icon="" />
                                </div>
                            @else
                                @include('tour.itinery')
                            @endif

                            <!-- end  itineray -->

                        </div>

                        <div class="tab-pane " id="tab_includes">

                            <!-- includes -->
                            <div class="form-group">

                                <label>Includes</label>
                                @if ($singledata->includes != 'null')
                                    @foreach (json_decode($singledata->includes) as $key => $includes)
                                        <div class="row includes" id="add_include1">
                                            <input class="form-control col-md-11" type="text" name="includes[]"
                                                placeholder="write your includes" value="{{ $includes }}">
                                            <a title="delete row" href="" class="col-md-1 clearincludes"><i
                                                    class="fa fa-trash alert alert-danger" height="50"
                                                    width="50"></i></a>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="row includes" id="add_include1">
                                        <input class="form-control col-md-11" type="text" name="includes[]"
                                            placeholder="write your includes">
                                        <a title="delete row" href="" class="col-md-1 clearincludes"><i
                                                class="fa fa-trash alert alert-danger" height="50"
                                                width="50"></i></a>
                                    </div>
                                @endif

                                <hr>
                                <x-adminlte-button type="button" class="add_include_input" label="Add Includes"
                                    theme="secondary" icon="" />
                            </div>


                            <!-- end includes -->
                        </div>
                        <div class="tab-pane " id="tab_excludes">
                            <!-- excludes -->
                            <div class="form-group">
                                <label>Excludes</label>
                                @if ($singledata->excludes != 'null')
                                    @foreach (json_decode($singledata->excludes) as $key => $excludes)
                                        <div class="row" id="add_exclude1">
                                            <input class="form-control col-md-11" type="text" name="excludes[]"
                                                placeholder="write your excludes" value="{{ $excludes }}">
                                            <a title="delete row" href="" class="col-md-1 clearexcludes"><i
                                                    class="fa fa-trash alert alert-danger" height="50"
                                                    width="50"></i></a>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="row" id="add_exclude1">
                                        <input class="form-control col-md-11" type="text" name="excludes[]"
                                            placeholder="write your excludes">
                                        <a title="delete row" href="" class="col-md-1 clearexcludes"><i
                                                class="fa fa-trash alert alert-danger" height="50"
                                                width="50"></i></a>
                                    </div>
                                @endif
                                <hr>
                                <x-adminlte-button type="button" class="add_exclude_input" label="Add Excludes"
                                    theme="secondary" icon="" />
                            </div>

                            <!-- end excludes -->

                        </div>


                        <div class="tab-pane " id="tab_meta">
                            <x-adminlte-input label="Meta Title" name="meta_title"
                                value="{{ $singledata->meta_title }}" />
                            <x-adminlte-input label="Meta Keyword" name="meta_keyword"
                                value="{{ $singledata->meta_keyword }}" />
                            <x-adminlte-textarea label="Meta Description" name="meta_description">
                                {{ $singledata->meta_description }}</x-adminlte-textarea>
                        </div>

                        <div class="tab-pane" id="tab_price_days">
                            <x-adminlte-input label="Days" name="days" value="{{ $singledata->days }}" />
                            <x-adminlte-input type='number' label="Regular Price" name="regular_price"
                                value="{{ $singledata->regular_price }}" />
                            <x-adminlte-input type='number' label="Offer Price" name="offer_price"
                                value="{{ $singledata->offer_price }}" />
                            <x-adminlte-input label="Ratings" name="ratings" value="{{ $singledata->ratings }}" />
                            <x-adminlte-input label="Address" name="address" value="{{ $singledata->address }}" />
                            <x-adminlte-input type="number" label="No of reviews" name="no_reviews"
                                value="{{ $singledata->no_reviews }}" />
                        </div>
                        <div class="tab-pane " id="tab_highlghts">

                            <!-- includes -->
                            <div class="form-group">

                                <label>Highlights</label>

                                @if (!empty($singledata->highlights))
                                    <?php
                                    $datas = json_decode($singledata->highlights);
                                    ?>
                                    @if (!empty($datas))
                                        @foreach ($datas as $key => $highlight)
                                            <div class="row includes" id="add_highlight1">
                                                <input class="form-control col-md-11" type="text"
                                                    name="highlights[]" placeholder="write your highlights"
                                                    value="{{ $highlight }}">
                                                <a title="delete row" href=""
                                                    class="col-md-1 clearhighlight"><i
                                                        class="fa fa-trash alert alert-danger" height="50"
                                                        width="50"></i></a>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row includes" id="add_highlight1">
                                            <input class="form-control col-md-11" type="text" name="highlights[]"
                                                placeholder="write your highlights" value="">
                                            <a title="delete row" href="" class="col-md-1 clearhighlight"><i
                                                    class="fa fa-trash alert alert-danger" height="50"
                                                    width="50"></i></a>
                                        </div>
                                    @endif
                                @endif
                                <hr>
                                <x-adminlte-button type="button" class="add_hightlight_input" label="Add HIghlights"
                                    theme="secondary" icon="" />
                            </div>


                            <!-- end includes -->
                        </div>
                        <div class="tab-pane" id="tab_shortcut">
                            @php
                                $shortcuts = json_decode($singledata->shortcuts);
                            @endphp
                            <?php //print_r($shortcuts);exit;
                            ?>
                            <x-adminlte-text-editor Label="Itinerary" name="short_itenery" :config="$config">
                                {{ isset($shortcuts->itenery) ? $shortcuts->itenery : '' }}
                            </x-adminlte-text-editor>
                            <x-adminlte-text-editor Label="Includes" name="short_includes" :config="$config">
                                {{ isset($shortcuts->includes) ? $shortcuts->includes : '' }}
                            </x-adminlte-text-editor>
                            <x-adminlte-text-editor Label="Excludes" name="short_excludes" :config="$config">
                                {{ isset($shortcuts->excludes) ? $shortcuts->excludes : '' }}
                            </x-adminlte-text-editor>
                        </div>

                    </div>
                </x-adminlte-card>

            </div>

            <div class="col-md-4">
                <x-adminlte-card theme="info" theme-mode="outline">
                    <div class="form-group">
                        <label>Select your Destinations</label>
                        <br>
                        <?php
                        $arr_destinations = json_decode($singledata->destinations_id);
                        $arr_categories = json_decode($singledata->categories_id);
                        
                        if (empty($arr_destinations)) {
                            $arr_destinations = [];
                        }
                        if (empty($arr_categories)) {
                            $arr_categories = [];
                        }
                        
                        ?>
                        @foreach ($destinations as $destination)
                            <input type="radio" name="destinations_id[]" value="{{ $destination->id }}"
                                @if (in_array($destination->id, $arr_destinations)) checked="checked" @endif>
                            &nbsp;&nbsp;{{ $destination->title }}
                            <br>
                        @endforeach

                    </div>

                    <div class="form-group allcategories">
                        <label>Select your Activities</label>
                        <br>
                        @foreach ($categories as $category)
                            <input type="checkbox" name="categories_id[]" value="{{ $category->id }}"
                                @if (in_array($category->id, $arr_categories)) checked="checked" @endif>
                            &nbsp;&nbsp;{{ $category->title }}
                            <br>
                        @endforeach

                    </div>
                    <x-adminlte-button type="button" label="Add new category" theme="primary" data-toggle="modal"
                        data-target="#exampleModal" />
                </x-adminlte-card>
                @php
                    $multiple_images = $singledata->multiple_image_id;
                    
                @endphp

                @if (!empty($multiple_images))
                    @foreach ($multiple_images as $images)
                        <input type="hidden" name="multiple_image_id[]" class="imageid{{ $images }}"
                            value="{{ $images }}">
                    @endforeach
                @endif
                <x-adminlte-card theme="info" theme-mode="outline">
                    <label for="status">
                        Status
                    </label>

                    <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1"
                        @if ($singledata->status == 1) checked="checked" @endif />
                    <hr>

                    <label for="status">
                        Is Slider
                    </label>
                    <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
                    <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_slider"
                        value="1" @if ($singledata->is_slider == 1) checked="checked" @endif />
                    <hr>

                    <x-adminlte-button type="submit" label="Update" theme="primary" icon="fas fa-key" />
                </x-adminlte-card>
            </div>
        </div>
    </form>
</div>




<div class="col-md-8">
    <x-adminlte-card theme="info" theme-mode="outline">
        <div class="display_multiple_images">
            @php
                $multiple_images = $singledata->multiple_image_id;
                
            @endphp

            @if (!empty($multiple_images))
                @foreach ($multiple_images as $images)
                    @php
                        $imagepath = App\Models\Tour_multiple_image::where('id', $images)->first();
                    @endphp
                    <div class="image-each imageeach{{ $images }}">
                        <img src="{{ asset('/storage' . $imagepath->image_path) }}" height="100px" />
                        <a href="" class="remove-image" data-id="{{ $images }}">x</a>
                    </div>
                    <!-- <button data-dz-remove class="btn btn-danger remove-image" data-id="{{ $images }}">
        <i class="fas fa-trash"></i>
        <span>Delete</span>
       </button> -->
                    &nbsp;
                @endforeach

            @endif
        </div>
        <div class="form-group">
            <label>Upload multiple image</label>
            <div id="actions" class="row">
                <div class="col-lg-12">
                    <div class="btn-group w-100">
                        <span class="btn btn-success col fileinput-button">
                            <i class="fas fa-plus"></i>
                            <span>Add files</span>
                        </span>
                        <button type="submit" class="btn btn-primary col start">
                            <i class="fas fa-upload"></i>
                            <span>Start upload</span>
                        </button>
                        <button type="reset" class="btn btn-warning col cancel">
                            <i class="fas fa-times-circle"></i>
                            <span>Cancel upload</span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-12 d-flex align-items-center">
                    <div class="fileupload-process w-100">
                        <div id="total-progress" class="progress progress-striped active" role="progressbar"
                            aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                            <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table table-striped files" id="previews">
                <div id="template" class="row mt-2">
                    <div class="col-auto">
                        <span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span>
                    </div>
                    <div class="col d-flex align-items-center">
                        <p class="mb-0">
                            <span class="lead" data-dz-name></span>
                            (<span data-dz-size></span>)
                        </p>
                        <strong class="error text-danger" data-dz-errormessage></strong>
                    </div>
                    <div class="col-4 d-flex align-items-center">
                        <div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0"
                            aria-valuemax="100" aria-valuenow="0">
                            <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <div class="btn-group">
                            <button class="btn btn-primary start">
                                <i class="fas fa-upload"></i>
                                <span>Start</span>
                            </button>
                            <button data-dz-remove class="btn btn-warning cancel">
                                <i class="fas fa-times-circle"></i>
                                <span>Cancel</span>
                            </button>
                            <!-- <button data-dz-remove class="btn btn-danger delete">
        <i class="fas fa-trash"></i>
        <span>Delete</span>
       </button> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-adminlte-card>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('admin.category.store.fromAjax') }}"
                    enctype="multipart/form-data" id="catform">


                    <x-adminlte-card theme="info" theme-mode="outline">

                        <x-adminlte-input label="Title*" name="title" />

                        <x-adminlte-textarea name="description" label="Description" rows=5 igroup-size="sm"
                            placeholder="Insert description...">
                            <x-slot name="prependSlot">
                                <div class="input-group-text bg-dark">
                                    <i class="fas fa-lg fa-file-alt text-warning"></i>
                                </div>
                            </x-slot>

                        </x-adminlte-textarea>
                        <x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description...">
                        </x-adminlte-textarea>
                        <x-adminlte-input label="Slug*" name="slug" />
                        <!-- <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Image">
      <x-slot name="prependSlot">
       <div class="input-group-text bg-lightblue">
        <i class="fas fa-upload"></i>
       </div>
      </x-slot>
     </x-adminlte-input-file> -->
                        <x-adminlte-input label="Meta Title" name="meta_title" />
                        <x-adminlte-input label="Meta Keyword" name="meta_keyword" />
                        <x-adminlte-textarea name="meta_description" label="Meta Description"
                            placeholder="your short description..."></x-adminlte-textarea>



                        <label for="status">
                            Status
                        </label>
                        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
                        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status"
                            value="1" />
                        <hr>

                    </x-adminlte-card>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary add_new_category">Save changes</button>
            </div>
        </div>
    </div>
</div>




@stop

@section('js')

<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });


    $(function() {
        $(".sortable").sortable();
    });
</script>
<script type="text/javascript">
    var previewNode = document.querySelector("#template")
    previewNode.id = ""
    var previewTemplate = previewNode.parentNode.innerHTML
    previewNode.parentNode.removeChild(previewNode)

    var tour_id = $("input[name='title']").attr('data-id');

    var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
        url: "upload-multiple-image", // Set the url
        headers: {
            'x-csrf-token': document.head.querySelector('meta[name="csrf-token"]').content,
        },
        thumbnailWidth: 80,
        thumbnailHeight: 80,
        parallelUploads: 20,
        previewTemplate: previewTemplate,
        autoQueue: false, // Make sure the files aren't queued until manually added
        previewsContainer: "#previews", // Define the container to display the previews
        clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.
        success: function(file, response) {

            $('.tourform').append('<input type="hidden" name="multiple_image_id[]" value="' + response +
                '"/>');
        }
    })
    myDropzone.on("addedfile", function(file) {

        // Hookup the start button
        file.previewElement.querySelector(".start").onclick = function() {
            myDropzone.enqueueFile(file)
        }
    })

    // Update the total progress bar
    myDropzone.on("totaluploadprogress", function(progress) {
        document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
    })

    myDropzone.on("sending", function(file) {

        // Show the total progress bar when upload starts
        document.querySelector("#total-progress").style.opacity = "1"
        // And disable the start button
        file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
    })

    // Hide the total progress bar when nothing's uploading anymore
    myDropzone.on("queuecomplete", function(progress) {
        document.querySelector("#total-progress").style.opacity = "0"
    })

    // Setup the buttons for all transfers
    // The "add files" button doesn't need to be setup because the config
    // `clickable` has already been specified.
    document.querySelector("#actions .start").onclick = function() {
        myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
    }
    document.querySelector("#actions .cancel").onclick = function() {
        myDropzone.removeAllFiles(true)
    }
    // DropzoneJS Demo Code End
</script>
<script>
    if ($('.itineray').length == 1) {
        $('.clearitineray').hide();
    }
</script>

<!-- 	<script>
    $(".add_itenery_input").click(function() {
        $('.clearitineray').show();

        var $div = $('div[id^="add_row"]:last');

        // Read the Number from that DIV's ID (i.e: 3 from "klon3")
        // And increment that number by 1
        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;

        // Clone it and assign the new ID (i.e: from num 4 to ID "klon4")
        var $klon = $div.clone().prop('id', 'add_row' + num);

        // Finally insert $klon wherever you want
        $div.after($klon);
        $("#add_row" + num).find("input").val('');
        $("#add_row" + num).find("textarea").val('').addClass('summernote' + num);

        var selectdata =
            '<div class="col-md-3 sortableSelect"><select class="form-control col-md-11 select2" name="accommodation[' +
            num +
            '][]" multiple="multiple"><option>--select your accomodation here--</option><option value="one_star">1 star hotel</option><option value="two_star">2 star hotel</option><option value="three_star">3 star hotel</option><option value="four_star">4 star hotel</option><option value="five_star">5 star hotel</option><option value="tea_house">Tea house</option><option value="camping">Camping</option><option value="monastery">Monastery</option></select></div>';
        $("#add_row" + num).find(".sortableSelect").replaceWith(selectdata);
        // $("#add_row"+num).find(".select2-selection__rendered").remove();

        var selectdatameal =
            '<div class="col-md-3 sortabldeselectmeal"><select class="form-control col-md-11 select2" name="meal[1][]" multiple="multiple" ><option>--select your meal here--</option><option value="no_meal">No meal</option><option value="breakfast">Breakfast</option><option value="launch">Launch</option><option value="dinner">Dinner</option><option value="tea_coffee">Tea/Coffe</option></select></div>';

        $("#add_row" + num).find(".sortabldeselectmeal").replaceWith(selectdatameal);

        $('.select2').select2();

    });
</script> -->
<script>
    $(".add_include_input").click(function() {
        var $div = $('div[id^="add_include"]:last');
        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;
        var $klon = $div.clone().prop('id', 'add_include' + num);
        $div.after($klon);
        $("#add_include" + num).find("input").val('');
    });
</script>
<script>
    $(".add_hightlight_input").click(function() {
        var $div = $('div[id^="add_highlight"]:last');
        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;
        var $klon = $div.clone().prop('id', 'add_highlight' + num);
        $div.after($klon);
        $("#add_highlight" + num).find("input").val('');
    });
</script>
<script>
    $(".add_exclude_input").click(function() {
        var $div = $('div[id^="add_exclude"]:last');
        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;
        var $klon = $div.clone().prop('id', 'add_exclude' + num);
        $div.after($klon);
        $("#add_exclude" + num).find("input").val('');
    });
</script>
<script>
    $(".add_faq_input").click(function() {
        var $div = $('div[id^="add_faq"]:last');

        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;

        var html = '<div class="row faq" id="add_faq' + num +
            '"><input class="form-control col-md-11"  type="text" name="faq[]" placeholder="write your question here" value=""><a title="delete row" href="" class="col-md-1 clearfaq"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a><textarea class="col-md-11 summernote" placeholder="write answer here here..." name="faq_description[]"></textarea></div>';
        $('.appendfaq').append(html);
        $('.summernote').summernote();
        // var $klon = $div.clone().prop('id', 'add_faq'+num );

        // $div.after( $klon );
        // $("#add_faq"+num).find("input").val('');
        // $("#add_faq"+num).find("textarea").val('');
        // $("#add_faq"+num).find("textarea").summernote();



    });
</script>
<script>
    $('.deleteimage').click(function(e) {
        e.preventDefault();
        $('.imageshow').hide();
        $('.previous_image').val('');
        $(this).hide();
    })
</script>
<script>
    $('.deletemapimage').click(function(e) {
        e.preventDefault();
        $('.mapimageshow').hide();
        $('.previous_map_image').val('');
        $(this).hide();
    })
</script>
<script>
    $(document).on('click', '.tourform a', function(e) {

        e.preventDefault();
        $(this).closest('li').remove();
        $(this).closest('div').remove();

    });
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('.editor1'))
        .catch(error => {
            console.error(error);

        });

    ClassicEditor
        .create(document.querySelector('.editor2'))
        .catch(error => {
            console.error(error);

        });
    ClassicEditor
        .create(document.querySelector('.editor3'))
        .catch(error => {
            console.error(error);

        });
</script>
<script>
    $('.remove-image').click(function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var tourid = $("#myform").attr('data-tourid');

        $.ajax({
            method: 'get',
            url: '{{ route('delete.tour.multiple.image') }}',
            data: {
                id: id,
                tour_id: tourid
            },
            success: function(response) {
                $(".imageeach" + id).hide();
                $(".imageid" + id).remove();
            }

        });

    });
</script>
<script>
    $('.add_new_category').click(function() {

        $.ajax({
            method: 'post',
            url: $('#catform').attr('action'),
            dataType: 'json',
            data: {
                data: $('#catform').serialize(),
                "_token": "{{ csrf_token() }}"
            },
            success: function(response) {
                $('#exampleModal').modal('hide');

                var html = '<input type="checkbox" name="categories_id[]" value="' + response.id +
                    '"> &nbsp;&nbsp;' + response.title + '<br>';
                $('.allcategories').append(html);
            }
        });

    })
</script>
<script>
    var loadFileMapImage = function(event) {
        var image = document.getElementById('outputmapimage');
        image.src = URL.createObjectURL(event.target.files[0]);
    };
</script>

<script>
    var loadFileFeaturedImage = function(event) {
        var image = document.getElementById('outputimage');
        image.src = URL.createObjectURL(event.target.files[0]);
    };
</script>



@endsection

@push('js')
<script>
    $('.summernote').summernote('enable');
</script>


<script>
    // var row="";
    $(".add_itenery").click(function() {
        var $div = $('div[id^="add_row"]:last');

        // Read the Number from that DIV's ID (i.e: 3 from "klon3")
        // And increment that number by 1
        var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;

        var row = '<div style="margin-bottom:20px;" class="row itineray" id="add_row' + num +
            '"><input class="form-control col-md-11"  type="text" name="itineray[]" placeholder="write your itineray here"><a title="delete row" href="" class="col-md-1 clearitineray" height="50" width="50"><i class="fa fa-trash alert alert-danger" ></i></a><textarea class="col-md-11 summernote" placeholder="write itineray description here..." name="itineray_description[]"></textarea><div class="row"><div class="col-md-3 sortableSelect"><select class="form-control col-md-11 select2" name="accommodation[' +
            num +
            '][]" multiple="multiple"><option>--select your accomodation here--</option><option value="two_star">2 star hotel</option><option value="three_star">3 star hotel</option><option value="four_star">4 star hotel</option><option value="five_star">5 star hotel</option><option value="tea_house">Tea house</option><option value="camping">Camping</option><option value="monastery">Monastery</option></select></div><div class="col-md-3 sortabldeselectmeal"><select class="form-control col-md-11 select2" name="meal[' +
            num +
            '][]" multiple="multiple" ><option>--select your meal here--</option><option value="no_meal">No meal</option><option value="breakfast">Breakfast</option><option value="launch">Launch</option><option value="dinner">Dinner</option><option value="tea_coffee">Tea/Coffe</option></select></div><div class="col-md-3"><input class="form-control col-md-11"  type="text" name="altitude[]" placeholder="write your max altitude here"></div><div class="col-md-3"><input class="form-control col-md-11"  type="text" name="distance[]" placeholder="write your duration"></div><div class="col-md-3"><input class="form-control col-md-11"  type="text" name="location[]" placeholder="write location"></div><div class="col-md-3"><input class="form-control col-md-11"  type="text" name="grade[]" placeholder="write Grade"></div></div><!-- <input class="form-control col-md-11"  type="text" name="accommodation[]" placeholder="write your accommodation here"> --><!-- <input class="form-control col-md-11"  type="text" name="meal[]" placeholder="write your meal here"> --></div>';

        $('.repeatable').append(row);

        $('.select2').select2();

        $('.summernote').summernote();

    });
</script>
@endpush
