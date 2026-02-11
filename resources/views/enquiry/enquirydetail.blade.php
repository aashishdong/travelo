@extends('adminlte::page')

@section('title', 'Enquiry')

@section('content_header')
    <h1>Enquiry</h1>
@stop
@section('content')
<div class="form-group">
	<h1 class="text-center">{{$enquiry->tour->title}}</h1>
	
</div>
<div class="row text-center">
	<div class="col-md-6">
		<p><b>Name:</b> {{$enquiry->name}}</p>
		<p><b>Email:</b> {{$enquiry->email}}</p>
		<p><b>Phone:</b> {{$enquiry->phone}}</p>
		<p><b>Tour Type:</b> {{($enquiry->tourtype == 1)?"Group":'Private'}}</p>
	</div>
	<div class="col-md-6">
		<p><b>Date:</b> {{$enquiry->date}}</p>
		<p><b>Adult:</b> {{$enquiry->adult_num}}</p>
		<p><b>Child:</b> {{$enquiry->child_num}}</p>
		<p><b>Question:</b> {{$enquiry->question}}</p>
	</div>
</div>
@stop