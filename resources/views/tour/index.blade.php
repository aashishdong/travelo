@extends('adminlte::page')

@section('title', 'Tours')

@section('content_header')
    <h1>Tours</h1>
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
                <td>{!! $cell !!}

                </td>
            @endforeach
        </tr>
    @endforeach
</x-adminlte-datatable>
@stop

@section('js')
<script>

$('body').on('click',".delete_tour",function(e){
    e.preventDefault();
    if(confirm('Are you sure your want to delete?')){
    var id = $(this).attr('data-id');
       window.location.href = 'delete/'+id;
   }
});

 var highlight = function(dd) {
    var id = dd.id;
    $.ajax({
        method:'get',
        url:'{{ route('admin.tour.hightlight') }}',
        data:{id:id},
        success:function(response){

           if(response == 'success'){

                dd.className="btn btn-xs btn-default text-success mx-1 shadow passive";
           }else{
             dd.className="btn btn-xs btn-default text-danger mx-1 shadow passive";
           }
        }
    });
    return false;
 
   };
</script>
@stop


