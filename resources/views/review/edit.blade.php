@extends('adminlte::page')

@section('title', 'Review')

@section('content_header')
<h1>{{ __('Add Review') }}</h1>
@stop
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/own.css') }}">
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.review.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Name*" name="name" value="{{ $singledata->name }}"/>
                {{-- <x-adminlte-input label="Designation*" name="designation" value="{{ $singledata->designation }}"/> --}}
                <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Image">
                    <x-slot name="prependSlot">
                        <div class="input-group-text bg-lightblue">
                            <i class="fas fa-upload"></i>
                        </div>
                    </x-slot>
				</x-adminlte-input-file>
                
                <div>
                    <img src="{{asset('storage/').$singledata->image}}" height="100" width="100">
                </div>
               
                  <div class="form-group">
                    <label>Tour</label>
                    <select class="form-control col-md-11" name="tour_id" >
                        <option>--select your tour here--</option>
                        @foreach($tours as $tour)
                        <option value="{{ $tour->id }}" @if($singledata->tour_id == $tour->id) selected @endif>{{ $tour->title }}</option>
                        @endforeach
                       
                    </select>
                 </div>

               @php
                    $config = [
                    "height" => "200",

                    ]
                    @endphp
                    <x-adminlte-text-editor Label="Description" name="description" :config="$config">{{ $singledata->description }}</x-adminlte-text-editor>
            <div class="form-group">
            <label class="rating-label"><strong>Rating</strong>
              <input
                class="rating rating--nojs"
                max="5"
                step="1"
                type="range"
                value="{{ $singledata->rating }}"
                name="rating">
            </label>
        </div>
          
        </x-adminlte-card>
    </div>
    <div class="col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1"  @if($singledata->status == 1) checked="checked" @endif/>
        <hr>


        <x-adminlte-button type="submit" label="Submit" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop

@section('js')

<script type="text/javascript">
    $("#name").keyup(function(){
    update();
});

function update() {
  $("#slug").val("category-"+$('#name').val());
}
</script>
@stop