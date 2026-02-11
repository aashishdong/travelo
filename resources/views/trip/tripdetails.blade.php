@extends('adminlte::page')

@section('title', 'Planning Trips')

@section('content_header')
<h1>Plannng Trips</h1>
@stop
@section('content')
<div class="form-group">
	<h1 class="text-center">{{$singledata->tour->title ?? ""}}</h1>
	
</div>
<div class="row text-center">
	<div class="col-md-6">
		<p><b>Name:</b> {{$singledata->first_name}}</p>
		<p><b>Email:</b> {{$singledata->email}}</p>
		<p><b>Phone:</b> {{$singledata->contact}}</p>
		<!-- <p><b>Address:</b> {{$singledata->address}}</p> -->
		
		@if($singledata->how_you_travelling)
		<p><b>Travel By:</b> {{$singledata->how_you_travelling}}</p>
		@endif
		@if($singledata->arrival_date)
		<p><b>Arrival Date:</b> {{$singledata->arrival_date}}</p>
		@endif
		@if($singledata['departure-date'])
		<p><b>Departure Date:</b> {{$singledata['departure-date']}}</p>
		@endif
		@if($singledata['approximate-date'])
		<p><b>Approximate Date:</b> {{$singledata['approximate-date']}}</p>
		@endif
		@if($singledata->accommodation)
			<p><b>Accommodation:</b> {{$singledata['accommodation']}}</p>
		@endif
		@if(!empty($singledata['destination']))
		@php
		$destination_id = json_decode($singledata['destination']);
		@endphp
		<?php //print_r($destination_id);exit;?>
		@if(!empty($destination_id))
		
			<p><b>Destinations:</b>
			@foreach($destination_id as $key => $dest) 
			{{-- {{dd($destination_id)}} --}}
			{{-- {{$dest}} --}}
				{{App\Models\Destination::where('id',$dest)->first()->title ?? ''}} &nbsp;&nbsp;
			@endforeach
			</p>
		@endif
		
		@endif
		@if($singledata->budget_range)
			<p><b>Budget Range:</b> {{$singledata['budget_range']}}</p>
		@endif
	</div>
	<div class="col-md-6">
		
		
		@if($singledata->budgettype)
			<p><b>Budget Type:</b> {{$singledata['budgettype']}}</p>
		@endif
		@if($singledata->queries)
			<p><b>Quiries:</b> {{$singledata['queries']}}</p>
		@endif
		@if($singledata->currentphase)
			<p><b>Trip Phase:</b> {{$singledata['currentphase']}}</p>
		@endif
		@if($singledata->lookingfor)
			<p><b>Trip looking for:</b> {{$singledata['lookingfor']}}</p>
		@endif
		@if($singledata->information_giver)
			<p><b>information Giver:</b> {{$singledata['information_giver']}}</p>
		@endif
	</div>
</div>
@stop