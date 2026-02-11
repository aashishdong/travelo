@extends('adminlte::page')

@section('title', 'Teams')

@section('content_header')
<h1>{{ __('Add Teams') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success" removable collapsible>
   {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>


<form method = "post" action="{{ route('admin.team.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf

    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">
                <x-adminlte-input label="Name*" name="name" id="name" value="{{$singledata->name}}"/>
                 <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Image">
                    <x-slot name="prependSlot">
                        <div class="input-group-text bg-lightblue">
                            <i class="fas fa-upload"></i>
                        </div>
                    </x-slot>
                </x-adminlte-input-file>
                @if(!empty($singledata->image))
                <input type="hidden" class="previous_image" name="previous_image" value="{{ $singledata->image }}">
                <img class="imageshow" src="{{ asset('/storage').$singledata->image }}" height="100" width="100">
                <a title="delete" href="" class="col-md-1 deleteimage"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                <br>
                @endif
                <div class="form-group">
                    <label>Select Category</label>
                   <select class="form-control" name="teamCategory_id">
                    <option value="">--select--</option>
                    @foreach($teamcategories as $category)
                   <option value="{{$category->id}}" @if($singledata->teamCategory_id == $category->id) selected @endif>{{$category->name}}</option>
                    @endforeach
                    </select>

                </div>
                <x-adminlte-input label="Order" name="order_by" value="{{$singledata->order_by}}"/>
                 {{-- <x-adminlte-input label="Location" name="location" value="{{$singledata->location}}"/> --}}
                <x-adminlte-textarea label="Language" name="language">{{$singledata->language}}</x-adminlte-textarea>
                 {{-- <x-adminlte-input label="Experience" name="experience" value="{{$singledata->experience}}"/> --}}
                    {{-- usefor phone number --}}
                 <x-adminlte-input label="Phone Number" type="number" name="experience" value="{{$singledata->experience}}"/>

                   <x-adminlte-input label="designation" name="designation" id="designation" type="text" value="{{$singledata->designation}}"/>
                 @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Content" name="content" :config="$config">{{$singledata->content}}</x-adminlte-text-editor>

                 <x-adminlte-textarea label="Summery" name="summery">{{$singledata->summery}}</x-adminlte-textarea>
               
            <x-adminlte-input label="Slug*" name="slug"  id="slug" value="{{$singledata->slug}}"/>
           
                       
        </x-adminlte-card>
    </div>

    <div class=" col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" @if($singledata->status == 1) checked @endif />
        <hr>
        <label for="status">
            Is Expert
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_expert" value="1" @if($singledata->is_expert == 1) checked @endif />
        <hr>
        <x-adminlte-button type="submit" label="Submit" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop

@section('js')
<script type="text/javascript" src="{{ asset('js/own.js') }}"></script>
<script type="text/javascript">
    $("#name").keyup(function(){
    update();
});

function update() {
    var name = $('#name').val();
    var strlow = name.toLowerCase();
    var replacename = strlow.replace(/\s/g , "-");
    $("#slug").val(replacename);
  // $("#slug").val($('#name').val());
}
</script>
@stop