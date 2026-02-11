@extends('adminlte::page')

@section('title', 'Category')

@section('content_header')
<h1>{{ __('Add Category') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.blog.category.store') }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Title*" name="title" id="name"/>

                <x-adminlte-textarea name="description" label="Description" rows=5 
                igroup-size="sm" placeholder="Insert description...">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-dark">
                        <i class="fas fa-lg fa-file-alt text-warning"></i>
                    </div>
                </x-slot>

            </x-adminlte-textarea>
            <x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description..."></x-adminlte-textarea>
            <x-adminlte-input label="Slug*" name="slug" id="slug" />
            <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>
            <x-adminlte-input label="Meta Title" name="meta_title" />
            <x-adminlte-input label="Meta Keyword" name="meta_keyword" value="{{ old('meta_keyword') }}"/>
            <x-adminlte-textarea name="meta_description" label="Meta Description" placeholder="your short description..."></x-adminlte-textarea>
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