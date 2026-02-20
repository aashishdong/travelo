@extends('adminlte::page')

@section('title', 'Navigation Management')

@section('content_header')
    <h1>Navigation</h1>
@stop

@section('content')
    @if(session('success'))
        <x-adminlte-callout theme="success" title="Success">
            {{ session('success') }}
        </x-adminlte-callout>
    @endif

    <x-adminlte-datatable 
        id="navigation-table" 
        :heads="$heads" 
        :config="$config"
        head-theme="light"
        striped hoverable
        with-buttons
    />
@stop