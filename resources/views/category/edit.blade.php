@extends('adminlte::page')

@section('title', 'Activities')

@section('content_header')
<h1>{{ __('Edit Activities') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
	{{ Session::get('success') }}
</x-adminlte-callout>

@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.category.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf
	<div class="row">
		<div class=" col-md-8">
			<x-adminlte-card theme="info" theme-mode="outline">

				<x-adminlte-input label="Title*" name="title" value="{{ $singledata->title }}"/>

					@php
					$config = [
					"height" => "200",

					]
					@endphp
					<x-adminlte-text-editor Label="Description" name="description" :config="$config">{{ $singledata->description }}</x-adminlte-text-editor>

					 {{-- <x-adminlte-select name="trekkinginNepal"  label="Trekking in Nepal">
					    <option value="0" @if($singledata->trekkinginNepal == 0) selected @endif>NO</option>
					    <option value="1" @if($singledata->trekkinginNepal == 1) selected @endif>YES</option>
					</x-adminlte-select> --}}
					<x-adminlte-input type="number" label="Order" name="order_num" value="{{ $singledata->order_num }}"/>
				<x-adminlte-select name="destination_id"  label="Destination">
				     <option value="0">--select--</option>
				  @foreach($destinations as $cat)
				   
				    <option value="{{ $cat->id }}" @if($cat->id == $singledata->destination_id) selected @endif>{{ $cat->title }}</option>
				@endforeach
				</x-adminlte-select>

				<x-adminlte-select name="parent_id"  label="Parent Activity">
                   <option value="">--select--</option>
                   
                   @foreach($categories as $cat)
                    
                   <option value="{{ $cat->id }}" @if($cat->id == $singledata->parent_id) selected @endif>{{ $cat->title }}</option>
                   @endforeach
               </x-adminlte-select>
               
				<x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description...">
					{{ $singledata->excerpt }}
				</x-adminlte-textarea>
				
				<x-adminlte-input label="Slug*" name="slug" value="{{ $singledata->slug }}"/>
					<x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Image">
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
					<x-adminlte-input-file name="category_icon" igroup-size="sm" placeholder="Choose a file..." label="Upload Category Icon">
						<x-slot name="prependSlot">
							<div class="input-group-text bg-lightblue">
								<i class="fas fa-upload"></i>
							</div>
						</x-slot>
					</x-adminlte-input-file>

					@if(!empty($singledata->category_icon))
					<input type="hidden" class="previous_cat_icon" name="previous_image" value="{{ $singledata->image }}">
					<img class="catimageshow" src="{{ asset('/storage').$singledata->category_icon }}" height="100" width="100">
					<a title="delete" href="" class="col-md-1 deletecatimage"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					<br>
					@endif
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
							Show On Menu
						</label>
						
						<input id="" type="checkbox" data-toggle="switchbutton" name="show_infront" value="1" @if($singledata->show_infront == 1) checked="checked" @endif />
						<hr>
						<label for="status">
							Status
						</label>

						<!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
						<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" @if($singledata->status == 1) checked="checked" @endif/>
						<hr>

						<label for="footerstatus">
							Show On Footer
						</label>

						<!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
						<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="footerstatus" value="1" @if($singledata->footerstatus == 1) checked="checked" @endif/>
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

			$('.deletecatimage').click(function(e){
				e.preventDefault();
				$('.catimageshow').hide();
				$('.previous_cat_icon').val('');
				$(this).hide();
			})
			
			
		</script>
		@stop