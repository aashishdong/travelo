@extends('adminlte::page')

@section('title', 'Activities')

@section('content_header')
<h1>{{ __('Add Activities') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
   {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.category.store') }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">

                <x-adminlte-input label="Title*" name="title" id="name"/>


                @php
                $config = [
                "height" => "200",

                ]
                @endphp
                <x-adminlte-text-editor Label="Description" name="description" :config="$config"></x-adminlte-text-editor>

                {{-- <x-adminlte-select name="trekkinginNepal"  label="Trekking in Nepal">
                   <option value="0">NO</option>
                   <option value="1">YES</option>
               </x-adminlte-select> --}}
               <x-adminlte-input type="number" label="Order" name="order_num" />

               <x-adminlte-select name="destination_id"  label="Destination">
                   <option value="0">--select--</option>
                   @foreach($destinations as $cat)

                   <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                   @endforeach
               </x-adminlte-select>
               <x-adminlte-select name="parent_id"  label="Parent Activity">
                   <option value="">--select--</option>
                   
                   @foreach($categories as $cat)
                    
                   <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                   @endforeach
               </x-adminlte-select>
               
               <x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description..."></x-adminlte-textarea>
               <x-adminlte-input label="Slug*" name="slug" id="slug" />
               <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Image">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-lightblue">
                        <i class="fas fa-upload"></i>
                    </div>
                </x-slot>
            </x-adminlte-input-file>

            <x-adminlte-input-file name="category_icon" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Icon">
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
            Show On Menu
        </label>
        
        <input id="" type="checkbox" data-toggle="switchbutton" name="show_infront" value="1" />
        <hr>
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" />
        <hr>
        <label for="footerstatus">
            Show On Footer
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="footerstatus" value="1" />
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
        var name = $('#name').val();
        var strlow = name.toLowerCase();
        var replacename = strlow.replace(/\s/g , "-");
        $("#slug").val(replacename);

    }
</script>

<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
<script>

    ClassicEditor
    .create( document.querySelector( '.editor1' ) )
    .catch( error => {

        console.error( error );

    } );

</script>
@stop