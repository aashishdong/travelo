@extends('adminlte::page')

@section('title', 'Team')

@section('content_header')
    <h1>Team</h1>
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
@push('js')
<script>
$('body').on('click',".text-danger",function(e){
    e.preventDefault();
    if(confirm('Are you sure your want to delete?')){
    var id = $(this).attr('data-id');
       window.location.href = 'delete/'+id;
   }
});
</script>
@endpush

