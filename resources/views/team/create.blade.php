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


<form method = "post" action="{{ route('admin.team.store') }}" enctype="multipart/form-data">
	@csrf

    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">
                <x-adminlte-input label="Name*" name="name" id="name" />
                 <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Image">
                    <x-slot name="prependSlot">
                        <div class="input-group-text bg-lightblue">
                            <i class="fas fa-upload"></i>
                        </div>
                    </x-slot>
                </x-adminlte-input-file>
                <div class="form-group">
                    <label>Select Category</label>
                   <select class="form-control" name="teamCategory_id">
                    <option value="">--select--</option>
                    @foreach($teamcategories as $category)
                   <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                    </select>

                </div>
                <x-adminlte-input label="Order"  type="number" placeholder="1" name="order_by" value="{{ old('order_by') }}"/>
                 {{-- <x-adminlte-input label="Location" name="location" value="{{ old('location') }}"/> --}}
                <x-adminlte-textarea label="Language" name="language" value="{{ old('language') }}"/>
                 <x-adminlte-input label="Phone Number" type="number" name="experience" value="{{ old('experience') }}"/>
                 {{-- <x-adminlte-input label="Experience" name="experience" value="{{ old('experience') }}"/> --}}

                   <x-adminlte-input label="designation" name="designation" id="designation" type="text"/>
                 @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Content" name="content" :config="$config"></x-adminlte-text-editor>

                <x-adminlte-textarea label="Summery" name="summery" value="{{ old('summery') }}"/>
               
            <x-adminlte-input label="Slug*" name="slug"  id="slug"/>
           
                       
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
            Is Expert
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_expert" value="1" />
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