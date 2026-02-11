@extends('adminlte::page')

@section('title', 'Trip Review')

@section('content_header')
    <h1>Trip Review</h1>
@stop
@section('css')
<style>
   .btn-primary {
   	background-color: green;
   }
   .btn-primary:hover{
   	background-color: green;
   }
</style>
@stop
@section('content')
@if(Session::has('success'))
   <x-adminlte-callout theme="success" title="Success">
     {{ Session::get('success') }}
</x-adminlte-callout>


@endif
 <x-adminlte-card theme="info" theme-mode="outline">
 	<div calss='form-group'>
		{{-- {{dd($singledata)}} --}}
 		{{-- <h2 class="text-center">{{$singledata->tour->title}}</h2> --}}
 	</div>
 	<div class="row">
 		<div class="col-md-12 text-center">
 			<p><b>Name:</b> {{$singledata->name}}</p>
 			<p><b>Address:</b> {{$singledata->address}}</p>
 			<p><b>Title:</b> {{$singledata->title}}</p>
 			<p><b>Detail:</b> {{$singledata->detail}}</p>
 			
 		</div>
 		
 	</div>

 </x-adminlte-card>
  <x-adminlte-card theme="info" theme-mode="outline">
  	<div class='form-group row'>
  		<div class="col-md-10">
 		  <h2 class="text-center">Ratings</h2>
 	    </div>
 	    <div class="col-md-2">
	 		<label for="status">
	 		    Verified Status
	 		</label>
	 		<input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="verified" value="1" @if($singledata->verified == 1) checked @endif/>
	 		<input type="hidden" name="tripreviewId" value="{{$singledata->id}}"> 
 		</div>
 	</div>
 	<div class="row">
 		<div class="col-md-4 text-center">
 			<p><b>Pre trip info:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->trip_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
			<p><b>Meals:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->meal_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
			<p><b>Guides:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->guide_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
 		</div>
 		<div class="col-md-4 text-center">
 			<p><b>Transportation:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->transportation_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
 			<p><b>Value for Money:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->money_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
			<p><b>Accommodation:</b> 
 				<span class="rating-stars">
					@for($i=0;$i<$singledata->accommodation_rating;$i++)
					<i class="fas fa-star" style="color:#f29c06;"></i>
					@endfor
				</span>
			</p>
		</div>
 	</div>
  </x-adminlte-card>
@stop

@section('js')
<script>
	$("#chkSwitch").change(function() {
   
        var id = $('input[name="tripreviewId"]').val();
        if(this.checked) {
        	var status = 1;
        }else{
        	var status = 0;
        }
        $.get("{{route("trip.changeVerify")}}",{id:id,status:status},function(response){

        })
        
    
});
</script>
@stop