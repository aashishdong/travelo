@php
    $searchdest = App\Models\Destination::where('status', 1)->get();
    
    // dd($searchdest);
    // ->where('status', 1)get();
    $activities = App\Models\Category::where('status', 1)->get();
@endphp

<div class="trip-search_wrapper">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <h1 class="tp-caption text-center font-32">Where earth meets the heaven !</h1>
                <form action="{{ route('search.list') }}" method="get">
                    <div class="trip_search borderall">
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="tp-forms clearfix">
                                    <div class="tp-control where-post borderall">

                                        <input type="text" class="form-control borderall" id="you_going"
                                            placeholder="Where are you going ?" name="keyword">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <div class="tp-forms clearfix">
                                    <div class="tp-control border-right">
                                        <select class="form-control" name="destination" id="destination">
                                            <option class="optiontrek" value="">Destination</option>
                                            @foreach ($searchdest as $val)
                                                <option class="searchoption" value="{!! $val->id !!}"
                                                    {{ request()->get('destination') == $val->id ? 'selected' : '' }}>
                                                    {{ $val->title }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <div class="tp-forms clearfix">
                                    <div class="tp-control border-right">
                                        <select class="form-control " name="activities" id="activities">
                                            <option value="" class="optiontrek">Select Activities</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <div class="tp-forms clearfix">
                                    <div class="tp-control border-right">
                                        <select class="form-control " name="days" id="days">
                                            <option value="" class="optiontrek">Select Days</option>
                                            <option class="searchoption" value="1">1 - 5 days</option>
                                            <option class="searchoption" value="2">6 - 10 days</option>
                                            <option class="searchoption" value="3">11 - 15 days</option>
                                            <option class="searchoption" value="4">16 - 20 days</option>

                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-2">
                                <button type="submit" class="btn btn-button tripbtn borderall">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="trip-mbl_search">
    <div class="container">
        <div class="collapsible">Find Your Next Adventure</div>
        <div class="tripcontent">
            <form action="{{ route('search.list') }}" method="get">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class=" clearfix">
                            <div class="mt-3">
                                <input type="text" class="form-control borderall" id="you_going"
                                    placeholder="Where are you going ?" name="keyword">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <div class=" clearfix ">
                            <div class="mt-3">

                                <div class="border-right">
                                    <select class="form-control borderall" name="destination" id="destination_md">
                                        <option class="optiontrek" value="">Destination</option>
                                        @foreach ($searchdest as $val)
                                            <option class="searchoption" value="{!! $val->id !!}"
                                                {{ request()->get('destination') == $val->id ? 'selected' : '' }}>
                                                {{ $val->title }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <div class="clearfix">
                            <div class="mt-3">

                                <div class=" border-right">
                                    <select class="form-control borderall" name="activities" id="activities_md">
                                        <option value="" class="optiontrek">Select Activities</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <div class=" clearfix">
                            <div class="mt-3">
                                <select class="form-control borderall" name="days" id="days">
                                    <option value="" class="optiontrek">Select Days</option>
                                    <option class="searchoption" value="1">1 - 5 days</option>
                                    <option class="searchoption" value="2">6 - 10 days</option>
                                    <option class="searchoption" value="3">11 - 15 days</option>
                                    <option class="searchoption" value="4">16 - 20 days</option>

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-2">
                        <div class="clearfix mt-2">
                            <button type="submit"
                                class="btn btn-button tripbtn w-100 mb-20 borderall">Search</button>

                            {{-- <a href="#" class="btn btn-button tripbtn w-100 mb-20">Search</a> --}}
                        </div>

                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // $('#destination').trigger('change');
            $('#destination_md').on('change', function(e) {
                var destination = $(this).val();
                // alert(destination);
                $.ajax({
                    type: 'get',
                    url: '{{ route('get.treks.from.destination') }}',
                    data: {
                        // request from control == define id
                        destination_id: destination,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(data) {
                        var option = '';
                        option +=
                            '<option value=""  selected class="form-control optiontrek" >Select Activities</option>';
                        $.each(data, function(i, v) {
                            var selected = '';
                            option += '<option  class="searchoption" value="' + i +
                                '"  ' + selected + '> ' + v +
                                ' </option>';
                        });

                        $('#activities_md').html(option);


                    }
                });
            });

            $('#destination').on('change', function(e) {
                var destination = $(this).val();
                // alert(destination);
                $.ajax({
                    type: 'get',
                    url: '{{ route('get.treks.from.destination') }}',
                    data: {
                        // request from control == define id
                        destination_id: destination,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(data) {
                        var option = '';
                        option +=
                            '<option value=""  selected class="form-control optiontrek" >Select Activities</option>';
                        $.each(data, function(i, v) {
                            var selected = '';
                            option += '<option  class="searchoption" value="' + i +
                                '"  ' + selected + '> ' + v +
                                ' </option>';
                        });
                        $('#activities').html(option);


                    }
                });
            });
        });
    </script>
@endpush
