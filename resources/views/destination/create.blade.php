@extends('adminlte::page')

@section('title', 'Destination')

@section('content_header')
<h1>{{ __('Add Destination') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success" removable collapsible>
   {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>


<form method = "post" action="{{ route('admin.destination.store') }}" enctype="multipart/form-data">
	@csrf

    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">
                <x-adminlte-input label="Title*" name="title" id="name" />
                 @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Description" name="description" :config="$config"></x-adminlte-text-editor>
               
            <x-adminlte-input label="Slug*" name="slug"  id="slug"/>
             <x-adminlte-input label="Order number" name="order_by" id="order_by" type="number"/>
             <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Destination Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>
            <x-adminlte-input label="Meta Title" name="meta_title" value="{{ old('meta_title') }}"/>
            <x-adminlte-input label="Meta Keyword" name="meta_keyword" value="{{ old('meta_keyword') }}"/>
            <x-adminlte-textarea label="Meta Description" name="meta_description" value="{{ old('meta_description') }}"/>
        </x-adminlte-card>
    </div>

    <div class=" col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" />

        <hr>
        <label for="status">
            Show On Menu
        </label>
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="show_on_menu" value="1" />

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