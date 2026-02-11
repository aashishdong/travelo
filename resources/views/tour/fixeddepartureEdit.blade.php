@extends('adminlte::page')

@section('title', 'Fixed Departure')

@section('adminlte_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="{{ asset('js/multidatespicker/jquery-ui.multidatespicker.css') }}" rel="stylesheet">
<style type="text/css">
    #demo-counter {
        margin-left: 10px;
    }
</style>
@endsection

@section('content_header')
<h1>{{ __('Add Fixed Departure') }}</h1>
@stop
@section('css')
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" rel="stylesheet">
 <script src="{{ asset('public/js/moment.js') }}" type="text/javascript"></script>
  <link rel="stylesheet" href="{{ asset('css/mobiscroll.jquery.min.css') }}">

@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
 {{ Session::get('success') }}
</x-adminlte-callout>
@endif
<x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable maximizable></x-adminlte-card>

<form method = "post" action="{{ route('admin.tours.fixeddepartures.update',$singledata->id) }}" enctype="multipart/form-data">
	@csrf
    <div class="row">
        <div class=" col-md-8">
            <x-adminlte-card theme="info" theme-mode="outline">
            	<x-adminlte-select name="tour_id"  label="Tour">
            	     <option value="0">--select--</option>
            	  @foreach($alltours as $tour)
            	   
            	    <option value="{{ $tour->id }}" @if($singledata->tour_id == $tour->id) selected="selected"  @endif>{{ $tour->title }}</option>
            	@endforeach
            	</x-adminlte-select>
            
                {{-- dd($singledata) --}}
                <div class="form-group">
                            <label for="demo-counter">
                            Date
                        </label>
                    <div class="input-group">
                    <div id="yh-multi-select-date"></div>
                    <input id="demo-counter" type="text" name="date_range" class="form-control" placeholder="select date..." value=""> 
                    <input type="hidden" id="selected_dates" value="{{ $singledata->date_range }}">
                    </div>
                </div>
                <x-adminlte-input label="Price" name="price" type="number" value="{{ $singledata->price }}" placeholder="" />
                
                <x-adminlte-input label="Quota" name="quota" type="number"  value="{{ $singledata->quota }}" placeholder=""/>
             
        </x-adminlte-card>
    </div>
    <div class="col-md-4">
       <x-adminlte-card theme="info" theme-mode="outline">
        
        <label for="status">
            Status
        </label>
        <!-- <input type="checkbox" label="{{ __('admin.building_name') }}" name="status" value="1"/> -->
        <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1" @if($singledata->status == 1) checked @endif/>
        <hr>


        <x-adminlte-button type="submit" label="Update" theme="primary" icon="fas fa-key"/>
    </x-adminlte-card>
</div>
</div>
</form>


@stop

@section('adminlte_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('js/multidatespicker/jquery-ui.multidatespicker.js') }}"></script>
<script type="text/javascript">
    var date = new Date();
    var selected_dates = $("#selected_dates").val(); //format: mm/dd/YY
    const selected_dates_array = selected_dates.split(",");
    console.log(selected_dates_array);
    $("#yh-multi-select-date").multiDatesPicker({
        altField: '#demo-counter',
        addDates: selected_dates_array
    });
</script>
@endsection
