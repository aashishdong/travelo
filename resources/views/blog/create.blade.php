@extends('adminlte::page')

@section('title',  ucfirst(trans('app.'.$title)) )

@section('content_header')
<h1>{{ __('Add '.ucfirst(trans('app.'.$title)) ) }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
   {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<style type="text/css">
    .ck-editor__editable_inline {
        min-height: 400px;
    }
</style>
<form method = "post" action="{{ $url }}" enctype="multipart/form-data">
	@csrf
    <input type="hidden" name="post_type" value="{{ $post_type }}">
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Title*" name="title" id="name"/>
                @if($post_type == "blog")
                <x-adminlte-select name="category_id"  label="Category">
                   <option value="0">--select--</option>
                   @foreach($categories as $cat)
                   
                   <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                   @endforeach
               </x-adminlte-select>
               @endif

               @php
               $config = [
               "height" => "200",

               ]
               @endphp
               <x-adminlte-text-editor Label="Description" name="description" :config="$config" />


               <x-adminlte-input type="number" label="Order" name="order_num" />
               <x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description..."></x-adminlte-textarea>
               <x-adminlte-input label="Slug*" name="slug" id="slug" />
               <x-adminlte-input-file name="image" onchange="loadFileFeaturedImage(event)" igroup-size="sm" placeholder="Choose a file..." label="Upload Feature Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>
            <img id="outputimage"  height="100" width="100">
            <x-adminlte-input-file name="inner_image" onchange="loadInnerImage(event)" igroup-size="sm" placeholder="Choose a file..." label="Upload Inner Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>
            <img id="outputinnerimage"  height="100" width="100">
            <x-adminlte-input label="Meta Title" name="meta_title" />
            <x-adminlte-input label="Meta Keyword" name="meta_keyword" />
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
        <label for="status">
            Show in front
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_slider" value="1" />
        <hr>
        <x-adminlte-button type="submit" label="Submit" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop

@section('js')
<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
<script type="text/javascript">



    $("#name").keyup(function(){
        update();
    });

    function update() {
      var name = $('#name').val();
      var strlow = name.toLowerCase();
      var replacename = strlow.replace(/\s/g , "-");
      $("#slug").val(replacename);

  }
</script>

<script>

    var loadFileFeaturedImage = function(event) {
        var image = document.getElementById('outputimage');
        image.src = URL.createObjectURL(event.target.files[0]);
    };

</script>
<script>

    var loadInnerImage = function(event) {
        var image = document.getElementById('outputinnerimage');
        image.src = URL.createObjectURL(event.target.files[0]);
    };

</script>
@stop