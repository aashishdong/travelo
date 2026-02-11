@extends('adminlte::page')

@section('title',  ucfirst($title))

@section('content_header')
<h1>{{ __('Edit '.ucfirst($title)) }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
	{{ Session::get('success') }}
</x-adminlte-callout>

@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.blogs.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf
	 <input type="hidden" name="post_type" value="{{ $singledata->post_type }}">
	<div class="row">
		<div class=" col-md-8">
			<x-adminlte-card theme="info" theme-mode="outline">

				<x-adminlte-input label="Title*" name="title" value="{{ $singledata->title }}"/>
					@if($post_type == "blog")
					<x-adminlte-select name="category_id"  label="Category">
					     <option value="0">--select--</option>
					  @foreach($categories as $cat)
					   
					    <option value="{{ $cat->id }}" @if($cat->id == $singledata->category_id) selected="selected" @endif>{{ $cat->title }}</option>
					@endforeach
					</x-adminlte-select>
					@endif
					@php
					  $config = [
					  "height" => "200",

					  ]
					@endphp
					  <x-adminlte-text-editor Label="Description" name="description" :config="$config" >{!! $singledata->description!!}
					  </x-adminlte-text-editor>
				 <x-adminlte-input type="number" label="Order" name="order_num" value="{{$singledata->order_num}}"/>
				<x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description...">
					{{ $singledata->excerpt }}
				</x-adminlte-textarea>
				<x-adminlte-input label="Slug*" name="slug" value="{{ $singledata->slug }}"/>
					<x-adminlte-input-file name="image" onchange="loadFileFeaturedImage(event)" igroup-size="sm" placeholder="Choose a file..." label="Upload Featured Image">
						<x-slot name="prependSlot">
							<div class="input-group-text bg-lightblue">
								<i class="fas fa-upload"></i>
							</div>
						</x-slot>
					</x-adminlte-input-file>
					<div>
					<img id="outputimage"  height="100" width="100">
					@if(!empty($singledata->image))
					<input type="hidden" class="previous_image" name="previous_image" value="{{ $singledata->image }}">
					<img class="imageshow" src="{{ asset('/storage').$singledata->image }}" height="100" width="100">
					<a title="delete" href="" class="col-md-1 deleteimage"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					<br>
					@endif
				    </div>

					<x-adminlte-input-file name="inner_image" onchange="loadInnerImage(event)" igroup-size="sm" placeholder="Choose a file..." label="Upload Inner Image">
						<x-slot name="prependSlot">
							<div class="input-group-text bg-lightblue">
								<i class="fas fa-upload"></i>
							</div>
						</x-slot>
					</x-adminlte-input-file>
					<div>
					<img id="outputinnerimage"  height="100" width="100">
					@if(!empty($singledata->inner_image))
					<input type="hidden" class="previous_inner_image" name="previous_inner_image" value="{{ $singledata->inner_image }}">
					<img class="imageshow" src="{{ asset('/storage').$singledata->inner_image }}" height="100" width="100">
					<a title="delete" href="" class="col-md-1 deleteimage"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					<br>
					@endif
				   </div>
					<x-adminlte-input label="Meta Title" name="meta_title" value="{{ $singledata->meta_title }}"/>
					<x-adminlte-input label="Meta Keyword" name="meta_keyword" value="{{ $singledata->meta_keyword }}"/>
						<x-adminlte-textarea name="meta_description" label="Meta Description" placeholder="your meta description...">
							{{ $singledata->meta_description }}
						</x-adminlte-textarea>
					</x-adminlte-card>
				</div>
				<div class="col-md-4">
					<x-adminlte-card theme="info" theme-mode="outline">
						<label for="status">
							Status
						</label>

						<!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
						<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" @if($singledata->status == 1) checked="checked" @endif/>
						<hr>
						<label for="status">
							Show in front
						</label>

						<!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
						<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_slider" value="1" @if($singledata->is_slider == 1) checked="checked" @endif/>
						<hr>
						<x-adminlte-button type="submit" label="Update" theme="primary" icon="fas fa-key"/>
					</x-adminlte-card>
				</div>
			</div>
		</form>


		@stop

		@section('js')
		<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
		<script>
			$('.deleteimage').click(function(e){
				e.preventDefault();
				$(this).siblings('.imageshow').hide();
				$(this).siblings('.previous_image').val('');
				$(this).hide();
			})
			

		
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