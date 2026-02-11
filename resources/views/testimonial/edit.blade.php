@extends('adminlte::page')

@section('title', 'Testimonial')

@section('content_header')
<h1>{{ __('Edit Testimonial') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.testimonial.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Name*" name="name" id="name" value="{{ $singledata->name }}"/>
                 @php
                 $config = [
                 "height" => "200",

                 ]
                 @endphp
                 <x-adminlte-text-editor Label="Message" name="message" :config="$config">{{ $singledata->message }}</x-adminlte-text-editor>   
               
           
            <x-adminlte-input label="Address*" name="address" id="address" value="{{ $singledata->address }}"/>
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
            <x-adminlte-input label="Designation" name="designation" value="{{ $singledata->designation }}" />
           
        </x-adminlte-card>
    </div>
    <div class="col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" @if($singledata->status == 1) checked = "checked" @endif/>
        <hr>


        <x-adminlte-button type="submit" label="Update" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop

@section('js')
<script>
	$('.deleteimage').click(function(e){
		e.preventDefault();
		$('.imageshow').hide();
		$('.previous_image').val('');
		$(this).hide();
	})
	
</script>
@stop