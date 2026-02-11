@extends('adminlte::page')

@section('title', 'Bookings')

@section('content_header')
    <h1>Bookings</h1>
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

 var verified = function(dd) {
    var id = dd.id;
   if(confirm('Are you sure want to make change')){
    $.post('{{route('admin.booking.verifybooking')}}',{'_token':'{{csrf_token()}}',id:id},function(response){
      
        if(response == 1){

            dd.className='btn btn-xs btn-default text-success mx-1 shadow verify';;
        }else{
           
            dd.className='btn btn-xs btn-default text-primary mx-1 shadow verify';
        }

        });
       }
    };
</script>
@endpush

