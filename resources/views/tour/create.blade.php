@extends('adminlte::page')

@section('title', 'Tour')

@section('content_header')
<h1>{{ __('Add Tour') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
	{{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable>

</x-adminlte-card>
@section('css')
<link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />


<style>
	.ck-editor__editable_inline {
		min-height: 200px;
	}
	/*hr{
		margin-top: 0rem !important;
		}*/
		.tourform input{
			margin-bottom: 1%;
		}
		.tourform textarea{
			margin-bottom: 1%;
		}

	</style>
	@stop
	
	<div class="nav-tabs-custom">
		<ul class="nav nav-tabs">
			<li class="active"><a href="#tab_general" data-toggle="tab" class="active" aria-expanded="true">General</a></li>
			<li class=""><a href="#tab_itineray" data-toggle="tab" aria-expanded="false">Itineray</a></li>      
			<li class=""><a href="#tab_includes" data-toggle="tab" aria-expanded="false">Includes</a></li>  
			<li class=""><a href="#tab_excludes" data-toggle="tab" aria-expanded="false">Excludes</a></li>     
			<li class=""><a href="#tab_meta" data-toggle="tab" aria-expanded="false">Meta</a></li>
			<li class=""><a href="#tab_price_days" data-toggle="tab" aria-expanded="false">Price and Reviews</a></li>      
			<li class=""><a href="#tab_highlghts" data-toggle="tab" aria-expanded="false">Trip HighLights</a></li>      
			<li class=""><a href="#tab_shortcut" data-toggle="tab" aria-expanded="false">Shortcuts</a></li>      
		</ul>
		<form method = "post" action="{{ route('admin.tour.store') }}" enctype="multipart/form-data">
			@csrf
			<div class="row">
				<div class="tourform col-md-8">
					<x-adminlte-card theme="info" theme-mode="outline">
						<div class="tab-content">
							<div class="tab-pane active" id="tab_general">
								<x-adminlte-input label="Title*" name="title" value="{{ old('title') }}" id="name"/>

								<div class="form-group">
									
									@php
									$config = [
									"height" => "200",
					 
									]
									@endphp
									<x-adminlte-text-editor Label="Over view" name="over_view" :config="$config" />
					 
								</div>
								<div class="form-group">
									<label>Start at</label>
									<input class="form-control" type="text"  name="start_at">
								</div>
								<div class="form-group">
									<label>End at</label>
									<input class="form-control" type="text"  name="end_at">
								</div>
								<div class="form-group">
									<label>Transport</label>
									<input class="form-control" type="text"  name="transport">
								</div>
								<!-- <div class="form-group">
									<label>Duration</label>
									<input class="form-control" type="text"  name="duration">
								</div> -->
								<div class="form-group">
									<label>Trip grade</label>
									<input class="form-control" type="text"  name="trip_grade">
								</div>
								<div class="form-group">
									<label>Max Altitude</label>
									<input class="form-control" type="text"  name="max_altitude">
								</div>
								<div class="form-group">
									<label>Accomodation</label>
									<input class="form-control" type="text"  name="accomodation">
								</div>
								
								<div class="form-group">
									<label>Terms and Conditions</label>
									<textarea class="editor2" name="terms_conditions"></textarea>
								</div>
								{{-- <div class="form-group">
									<label>Equipments</label>
									<textarea class="editor3" name="equipments"></textarea>
								</div> --}}
								<div class="form-group">
									<label>Important Note</label>
					<textarea  class="form-control" name="imp_note[]"></textarea> 

									{{-- <input class="form-control" type="text"  name="trip_month"> --}}
								</div>

								@php
								$config = [
								"height" => "200",

								]
								@endphp
								<x-adminlte-text-editor Label="Essential Information" name="useful_information" :config="$config" />

				<!-- <div class="form-group">
					<label>FAQ's</label>
					<textarea class="editor4" name="faq"></textarea>
				</div> -->

				<div class="form-group">
					<label>Faqs</label>
					<div class="appendfaq">
					<div class="row faq" id="add_faq1">
						<input class="form-control col-md-11"  type="text" name="faq[]" placeholder="write your faq here">
						<a title="delete row" href="" class="col-md-1 clearfaq" height="50" width="50"><i class="fa fa-trash alert alert-danger" ></i></a>
						<textarea class="col-md-11 summernote" placeholder="write answer  here..." name="faq_description[]"></textarea>
						
						
					</div>
					</div>
					<hr>
					<x-adminlte-button type="button"  class="add_faq_input" label="Add Faq" theme="secondary" icon=""/>
				</div>



				<x-adminlte-input label="Slug*" name="slug" value="{{ old('slug') }}" id="slug"/>
				
				<x-adminlte-input-file name="map_image" onchange="loadFileMapImage(event)" igroup-size="sm" placeholder="Choose a file..." label="Upload Map Image">
					<x-slot name="prependSlot">
						<div class="input-group-text bg-lightblue">
							<i class="fas fa-upload"></i>
						</div>
					</x-slot>
				</x-adminlte-input-file>
				<img id="outputmapimage" width="200" />
				<x-adminlte-input-file name="image" igroup-size="sm" onchange="loadFileFeaturedImage(event)" placeholder="Choose a file..." label="Upload Featured Image">
					<x-slot name="prependSlot">
						<div class="input-group-text bg-lightblue">
							<i class="fas fa-upload"></i>
						</div>
					</x-slot>
				</x-adminlte-input-file>
				<img id="outputimage" width="200" />

				<x-adminlte-input label="Video" name="video" value="{{ old('video') }}"/>
				<div class="form-group col-md-8">
					<label>Map Url</label>
					<textarea  class="form-control" name="map_url"></textarea> 
				</div>
				

			</div>
			<div class="tab-pane " id="tab_itineray">
				@include('tour.itinery')
				<!-- itineray -->

			


				<!-- end  itineray -->

			</div>
			<div class="tab-pane " id="tab_includes">

				<!-- includes -->
				<div class="form-group">

					<label>Includes</label>

					<div class="row includes" id="add_include1">
						<input class="form-control col-md-11"  type="text" name="includes[]" placeholder="write your includes">
						<a title="delete row" href="" class="col-md-1 clearincludes"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					</div>
					<hr>
					<x-adminlte-button type="button"  class="add_include_input" label="Add Includes" theme="secondary" icon=""/>
				</div>


				<!-- end includes -->
			</div>
			<div class="tab-pane " id="tab_excludes">
				<!-- excludes -->
				<div class="form-group">
					<label>Excludes</label>
					<div class="row" id="add_exclude1">
						<input class="form-control col-md-11"  type="text" name="excludes[]" placeholder="write your excludes">
						<a title="delete row" href="" class="col-md-1 clearexcludes"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					</div>
					<hr>
					<x-adminlte-button type="button"  class="add_exclude_input" label="Add Excludes" theme="secondary" icon=""/>
				</div>

				<!-- end excludes -->
			</div>
			<div class="tab-pane " id="tab_meta">
				<x-adminlte-input label="Meta Title" name="meta_title" value="{{ old('meta_title') }}"/>
				<x-adminlte-input label="Meta Keyword" name="meta_keyword" value="{{ old('meta_keyword') }}"/>
				<x-adminlte-textarea label="Meta Description" name="meta_description" value="{{ old('meta_description') }}"/>
			</div>
			<div class="tab-pane" id="tab_price_days">
				<x-adminlte-input label="Days" name="days" value="{{ old('days') }}"/>
				<x-adminlte-input type='number' label="Regular Price" name="regular_price" value="{{ old('regular_price') }}"/>
				<x-adminlte-input type="number" label="Offer Price" name="offer_price" value="{{ old('offer_price') }}"/>
				<x-adminlte-input label="Ratings" name="ratings" value="{{ old('ratings') }}"/>
				<p class="text-danger ratingerror"></p>
				<x-adminlte-input label="Address" name="address" value="{{ old('address') }}"/>
				<x-adminlte-input type="number" label="No of reviews" name="no_reviews" value="{{ old('no_reviews') }}"/>
			</div>
			<div class="tab-pane " id="tab_highlghts">

				<!-- includes -->
				<div class="form-group">

					<label>Highlights</label>

					<div class="row includes" id="add_highlight1">
						<input class="form-control col-md-11"  type="text" name="highlights[]" placeholder="write your highlights">
						<a title="delete row" href="" class="col-md-1 clearhighlight"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
					</div>
					<hr>
					<x-adminlte-button type="button"  class="add_hightlight_input" label="Add Highlights" theme="secondary" icon=""/>
				</div>


				<!-- end includes -->
			</div>
			<div class="tab-pane" id="tab_shortcut">
				<x-adminlte-text-editor Label="Itenery" name="short_itenery" :config="$config" />
				<x-adminlte-text-editor Label="Includes" name="short_includes" :config="$config" />
				<x-adminlte-text-editor Label="Excludes" name="short_excludes" :config="$config" />
			</div>

		</div>
	</x-adminlte-card>
</div>


<div class="col-md-4">
	<x-adminlte-card theme="info" theme-mode="outline">
		<div class="form-group">
			<label>Select your Destinations</label>
			<br>
			@foreach($destinations as $destination)
			<input type="radio" name="destinations_id[]" value="{{ $destination->id }}"> &nbsp;&nbsp;{{ $destination->title }}
			<br>
			@endforeach

		</div>
		<div class="form-group allcategories">
			<label>Select your Activities</label>
			<br>
			@foreach($categories as $category)
			<input type="checkbox" name="categories_id[]" value="{{ $category->id }}"> &nbsp;&nbsp;{{ $category->title }}
			<br>
			@endforeach

		</div>
		<x-adminlte-button type="button" label="Add new category" theme="primary" data-toggle="modal" data-target="#exampleModal" />
	</x-adminlte-card>

	<x-adminlte-card theme="info" theme-mode="outline">

		<label for="status">
			Status
		</label>

		<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" />
		<hr>
		
        <label for="status">
            Is Slider
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="is_slider" value="1" />
		<hr>

		<x-adminlte-button type="submit" label="Submit" theme="primary" icon="fas fa-key"/>
	</x-adminlte-card>


</div>
</div>
</form>
</div>


<x-adminlte-card theme="info" theme-mode="outline" class="col-md-8">
	<div class="form-group">
		<label>Gallery image</label>
		<div id="actions" class="row">
			<div class="col-lg-12">
				<div class="btn-group w-100">
					<span class="btn btn-success col fileinput-button">
						<i class="fas fa-plus"></i>
						<span>Add files</span>
					</span>
					<button type="submit" class="btn btn-primary col start">
						<i class="fas fa-upload"></i>
						<span>Start upload</span>
					</button>
					<button type="reset" class="btn btn-warning col cancel">
						<i class="fas fa-times-circle"></i>
						<span>Cancel upload</span>
					</button>
				</div>
			</div>
			<div class="col-lg-12 d-flex align-items-center">
				<div class="fileupload-process w-100">
					<div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
						<div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
					</div>
				</div>
			</div>
		</div>
		<div class="table table-striped files" id="previews">
			<div id="template" class="row mt-2">
				<div class="col-auto">
					<span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span>
				</div>
				<div class="col d-flex align-items-center">
					<p class="mb-0">
						<span class="lead" data-dz-name></span>
						(<span data-dz-size></span>)
					</p>
					<strong class="error text-danger" data-dz-errormessage></strong>
				</div>
				<div class="col-4 d-flex align-items-center">
					<div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
						<div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
					</div>
				</div>
				<div class="col-auto d-flex align-items-center">
					<div class="btn-group">
						<button class="btn btn-primary start">
							<i class="fas fa-upload"></i>
							<span>Start</span>
						</button>
						<button data-dz-remove class="btn btn-warning cancel">
							<i class="fas fa-times-circle"></i>
							<span>Cancel</span>
						</button>
						<!-- <button data-dz-remove class="btn btn-danger delete">
							<i class="fas fa-trash"></i>
							<span>Delete</span>
						</button> -->
					</div>
				</div>
			</div>
		</div>
	</div>
</x-adminlte-card>



<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Add category</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method = "post" action="{{ route('admin.category.store.fromAjax') }}" enctype="multipart/form-data" id="catform">
					

					<x-adminlte-card theme="info" theme-mode="outline">

						<x-adminlte-input label="Title*" name="title" />

						<x-adminlte-textarea name="description" label="Description" rows=5 
						igroup-size="sm" placeholder="Insert description...">
						<x-slot name="prependSlot">
							<div class="input-group-text bg-dark">
								<i class="fas fa-lg fa-file-alt text-warning"></i>
							</div>
						</x-slot>

					</x-adminlte-textarea>
					<x-adminlte-textarea name="excerpt" label="Excerpt" placeholder="your short description..."></x-adminlte-textarea>
					<x-adminlte-input label="Slug*" name="slug" />
					
					<x-adminlte-input label="Meta Title" name="meta_title" />
					<x-adminlte-input label="Meta Keyword" name="meta_keyword" />
					<x-adminlte-textarea name="meta_description" label="Meta Description" placeholder="your short description..."></x-adminlte-textarea>



					<label for="status">
						Status
					</label>
					<!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
					<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" />
					<hr>

				</x-adminlte-card>

			</form>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			<button type="button" class="btn btn-primary add_new_category">Save changes</button>
		</div>
	</div>
</div>
</div>

@stop

@section('js')
<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>

<script>
	$(document).ready(function() {
	    $('.select2').select2();
	});

</script>
<script type="text/javascript">
	var previewNode = document.querySelector("#template")
	previewNode.id = ""
	var previewTemplate = previewNode.parentNode.innerHTML
	previewNode.parentNode.removeChild(previewNode)

	var tour_id = $("input[name='title']").attr('data-id');

	var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
	    url: "upload-multiple-image", // Set the url
	    headers: {
	    	'x-csrf-token': document.head.querySelector('meta[name="csrf-token"]').content,
	    },
	    thumbnailWidth: 80,
	    thumbnailHeight: 80,
	    parallelUploads: 20,
	    previewTemplate: previewTemplate,
	    autoQueue: false, // Make sure the files aren't queued until manually added
	    previewsContainer: "#previews", // Define the container to display the previews
	    clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.
	    success: function(file, response){
	    	
	    	$('.tourform').append('<input type="hidden" name="multiple_image_id[]" value="'+response+'"/>');
	    }
	})
	myDropzone.on("addedfile", function(file) {

		  // Hookup the start button
		  file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
		})

		// Update the total progress bar
		myDropzone.on("totaluploadprogress", function(progress) {
			document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
		})

		myDropzone.on("sending", function(file) {
			
		  // Show the total progress bar when upload starts
		  document.querySelector("#total-progress").style.opacity = "1"
		  // And disable the start button
		  file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
		})

		// Hide the total progress bar when nothing's uploading anymore
		myDropzone.on("queuecomplete", function(progress) {
			// alert(progress);

			document.querySelector("#total-progress").style.opacity = "0"
		})

		// Setup the buttons for all transfers
		// The "add files" button doesn't need to be setup because the config
		// `clickable` has already been specified.
		document.querySelector("#actions .start").onclick = function() {
			myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
		}
		document.querySelector("#actions .cancel").onclick = function() {
			myDropzone.removeAllFiles(true)
		}
		// DropzoneJS Demo Code End




	</script>


<script>
	if($('.itineray').length == 1){
		$('.clearitineray').hide();
	}
</script>

<script>

	// $(".add_itenery_input").click(function(){
		// $('.clearitineray').show();

		// var $div = $('div[id^="add_row"]:last');

	    // Read the Number from that DIV's ID (i.e: 3 from "klon3")
		// And increment that number by 1
		// var num = parseInt( $div.prop("id").match(/\d+/g), 10 ) +1;

  		// Clone it and assign the new ID (i.e: from num 4 to ID "klon4")
  		// var $klon = $div.clone().prop('id', 'add_row'+num );

 		 // Finally insert $klon wherever you want
 		 // $div.after( $klon );
 		 // $("#add_row"+num).find("input").val('');
 		 //  $("#add_row"+num).find("textarea").val('').addClass('summernote'+num).removeClass('summernote').removeClass('summernote'+(num-1));
 		 
 		  // ckeditorappy('summernote'+num);
 		  
 		 // var selectdata = '<div class="col-md-3 sortableSelect"><select class="form-control col-md-11 select2" name="accommodation['+num+'][]" multiple="multiple"><option>--select your accomodation here--</option><option value="one_star">1 star hotel</option><option value="two_star">2 star hotel</option><option value="three_star">3 star hotel</option><option value="four_star">4 star hotel</option><option value="five_star">5 star hotel</option><option value="tea_house">Tea house</option><option value="camping">Camping</option><option value="monastery">Monastery</option></select></div>';
 		 // $("#add_row"+num).find(".sortableSelect").replaceWith(selectdata);
 		 // // $("#add_row"+num).find(".select2-selection__rendered").remove();
 		 // var selectdatameal ='<div class="col-md-3 sortabldeselectmeal"><select class="form-control col-md-11 select2" name="meal[1][]" multiple="multiple" ><option>--select your meal here--</option><option value="no_meal">No meal</option><option value="breakfast">Breakfast</option><option value="launch">Launch</option><option value="dinner">Dinner</option><option value="tea_coffee">Tea/Coffe</option></select></div>';

 		 // $("#add_row"+num).find(".sortabldeselectmeal").replaceWith(selectdatameal);

 		 //  $('.select2').select2();



 		// });
	// function ckeditorappy(className){
	// 	ClassicEditor
 // 		  .create( document.querySelector( className) )
 // 		  .catch( error => {
 // 		  	console.error( error );

 // 		  } );
	// }


		
 	</script>
 	<script>

 		$(".add_include_input").click(function(){
 			var $div = $('div[id^="add_include"]:last');
 			var num = parseInt( $div.prop("id").match(/\d+/g), 10 ) +1;
 			var $klon = $div.clone().prop('id', 'add_include'+num );
 			$div.after( $klon );
 			$("#add_include"+num).find("input").val('');
 		});


 	</script>

 	<script>

 		$(".add_hightlight_input").click(function(){
 			var $div = $('div[id^="add_highlight"]:last');
 			var num = parseInt( $div.prop("id").match(/\d+/g), 10 ) +1;
 			var $klon = $div.clone().prop('id', 'add_highlight'+num );
 			$div.after( $klon );
 			$("#add_highlight"+num).find("input").val('');
 		});


 	</script>
 	<script>

 		$(".add_exclude_input").click(function(){
 			var $div = $('div[id^="add_exclude"]:last');
 			var num = parseInt( $div.prop("id").match(/\d+/g), 10 ) +1;
 			var $klon = $div.clone().prop('id', 'add_exclude'+num );
 			$div.after( $klon );
 			$("#add_exclude"+num).find("input").val('');
 		});


 	</script>
 	<script>
 		$(".add_faq_input").click(function(){
 			var $div = $('div[id^="add_faq"]:last');

 			var num = parseInt( $div.prop("id").match(/\d+/g), 10 ) +1;
 			var html = '<div class="row faq" id="add_faq'+num+'"><input class="form-control col-md-11"  type="text" name="faq[]" placeholder="write your question here" value=""><a title="delete row" href="" class="col-md-1 clearfaq"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a><textarea class="col-md-11 summernote" placeholder="write answer here here..." name="faq_description[]"></textarea></div>';
 			$('.appendfaq').append(html);
 			$('.summernote').summernote();

 			// var $klon = $div.clone().prop('id', 'add_faq'+num );

 			// $div.after( $klon );
 			// $("#add_faq"+num).find("input").val('');
 			// $("#add_faq"+num).find("textarea").val('');

 		});
 	</script>
 	<script>
 		$(document).on('click', '.tourform a', function (e) {

 			e.preventDefault();
 			$(this).closest('div').remove();
 		});

 	</script>
 	<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>


 	<script>
 		  

 		ClassicEditor
 		.create( document.querySelector( '.editor1' ) )
 		.catch( error => {
 			console.error( error );

 		} );

 		ClassicEditor
 		.create( document.querySelector( '.editor2' ) )
 		.catch( error => {
 			console.error( error );

 		} );
 		ClassicEditor
 		.create( document.querySelector( '.editor3' ) )
 		.catch( error => {
 			console.error( error );

 		} );
 		
 	</script>

 	<script>
 		$('.add_new_category').click(function(){

 			$.ajax({
 				method:'post',
 				url:$('#catform').attr('action'),
 				dataType:'json',
 				data:{data:$('#catform').serialize(),"_token": "{{ csrf_token() }}"},
 				success:function(response){
 					$('#exampleModal').modal('hide');

 					var html = '<input type="checkbox" name="categories_id[]" value="'+response.id+'"> &nbsp;&nbsp;'+response.title+'<br>';
 					$('.allcategories').append(html);
 				}
 			});

 		})
 	</script>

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
 		var loadFileMapImage = function(event) {
 			var image = document.getElementById('outputmapimage');
 			image.src = URL.createObjectURL(event.target.files[0]);
 		};
 	</script>
 	<script>
 		
 		var loadFileFeaturedImage = function(event) {
 			var image = document.getElementById('outputimage');
 			image.src = URL.createObjectURL(event.target.files[0]);
 		};

 	</script>
 	@endsection

 	@push('js')
 	<script>
 	$('.summernote').summernote();

	 $("input[name='ratings']").on('input',function(){
 		var inputVal = $(this).val();
 		if( inputVal > 5){
 			$(this).val('5');
 			$('.ratingerror').html('Input number must be less than or equal to 5');
 		}
 	})
 </script>
 	@endpush