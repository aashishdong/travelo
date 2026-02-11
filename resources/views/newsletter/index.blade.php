@extends('adminlte::page')

@section('title', 'NewsLetter')

@section('content_header')
<h1>{{ __('Newsletter') }}</h1>
@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif


<form method = "post" action="{{ route('admin.newsletter.send') }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info"  theme-mode="outline">
            	<x-adminlte-select name="selBasic"  label="Emails">
            	  
            	    <option>All Emails</option>
					@foreach($newsletters as $newsletter)
					<option disabled>{{$newsletter->email}}</option>
					@endforeach
            	
            	</x-adminlte-select>
            	@php
            	$config = [
            	    "height" => "500",
            	    
            	]
            	@endphp
            	<x-adminlte-text-editor Label="Message" name="message" :config="$config"/>

                

        </x-adminlte-card>
    </div>
    <div class="col-md-4">
     

 <x-adminlte-card theme="info" theme-mode="outline">
        <x-adminlte-button type="submit" label="Send" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop
@section('js')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

@stop
