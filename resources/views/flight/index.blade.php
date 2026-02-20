{{-- This is for Flight dropdown listing --}}
@extends('adminlte::page')

@section('title', 'Flight')

@section('content_header')
    <h1>Flight</h1>
@stop

@section('content')
    @if(Session::has('success'))
        <x-adminlte-callout theme="success" title="Success">
            {{ Session::get('success') }}
        </x-adminlte-callout>
    @endif

    {{-- AdminLTE Datatable --}}
    <x-adminlte-datatable id="table" 
        class="datatable" 
        head-theme="light" 
        :heads="$heads" 
        :config="$config"
        striped hoverable 
        with-buttons
    >
        {{-- The component will automatically generate the table body from $config['data'] --}}
        {{-- You don't need the manual @foreach loop anymore --}}
    </x-adminlte-datatable>

    {{-- Optional: Keep your plain table for reference or debugging --}}
    {{--
    <div class="mt-4">
        <h3>Raw Data View</h3>
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>SN</th>
                    <th>NAME</th>
                    <th>URL</th>
                    <th>Parent_id</th>
                    <th>order</th>
                    <th>is_active</th>
                    <th>icon</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($flights as $flight)
                    <tr>
                        <td>{{$flight->id}}</td>
                        <td>{{$flight->name}}</td>
                        <td>{{$flight->url}}</td>
                        <td>{{$flight->parent_id}}</td>
                        <td>{{$flight->order}}</td>
                        <td>{{$flight->is_active}}</td>
                        <td>{{$flight->icon}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    --}}
@stop