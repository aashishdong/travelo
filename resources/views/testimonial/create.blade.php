@extends('adminlte::page')

@section('title', 'Testimonial')

@section('content_header')
<h1>{{ __('Add Testimonial') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.testimonial.store') }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Name*" name="name" id="name"/>
                @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Message" name="message" :config="$config"></x-adminlte-text-editor>
              
           
            <x-adminlte-input label="Address*" name="address" id="address" />
            <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>
            <x-adminlte-input label="Designation" name="designation" />
           
        </x-adminlte-card>
    </div>
    <div class="col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" />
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