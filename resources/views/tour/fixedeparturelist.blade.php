@extends('adminlte::page')

@section('title', 'Fixed Departures')

@section('content_header')
    <h1>Fixed Departures</h1>
@stop
@section('content')
@if(Session::has('success'))
   <x-adminlte-callout theme="success" title="Success">
     {{ Session::get('success') }}
</x-adminlte-callout>

@endif



<x-adminlte-datatable id="table" class="datatable" head-theme="light" :heads="$heads" :config="$config">
    @foreach($config['data'] as $row)
        <tr>
            @foreach($row as $cell)
                <td>{!! $cell !!}</td>
            @endforeach
        </tr>
    @endforeach
</x-adminlte-datatable>
@stop


@section('js')

<script>
function myConfirm() {
  var result = confirm("Are you sure your want to delete?");
  if (result==true) {
   return true;
  } else {
   return false;
  }
}


</script>
@stop 
