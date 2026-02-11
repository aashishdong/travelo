@extends('adminlte::page')

@section('title', 'Team Category')

@section('content_header')
<h1>{{ __('Edit Team Category') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success" removable collapsible>
   {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>


<form method = "post" action="{{ route('admin.team.categoryUpdate',$singledata->id) }}" enctype="multipart/form-data">
	@csrf

    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">
                <x-adminlte-input label="Name*" name="name" id="name" value="{{$singledata->name}}" />
                 
               
                 @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Content" name="description" :config="$config">{{$singledata->description}}</x-adminlte-text-editor>
               
            <x-adminlte-input label="Slug*" name="slug" id="slug" value="{{$singledata->slug}}" />
           
                       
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