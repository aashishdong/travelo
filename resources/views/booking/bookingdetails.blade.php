@extends('adminlte::page')

@section('title', 'Bookings')

@section('content_header')
    <h1>Bookings</h1>
@stop
@section('content')
    <div class="form-group">

        {{-- <h1 class="text-center">{{$booking->tour->title}}</h1> --}}

    </div>
    {{-- {{dd($booking)}} --}}
    <div class="row text-center">
        <div class="col-md-6">
            <p><b>Name:</b> {{ $booking->name }} {{ $booking->middle_name }} {{ $booking->last_name }}</p>
            @php
                $menu = App\Models\Tour::get();
            @endphp
            @foreach ($menu as $trek)
                @if ($trek->id == $booking->tour_id)
                    <p><b>Tour Name:</b> {{ $trek->title }} </p>
                @endif
            @endforeach

            @if ($booking->email)
                <p><b>Email:</b> {{ $booking->email }}</p>
            @endif
            @if ($booking->phone)
                <p><b>Phone:</b> {{ $booking->phone }}</p>
            @endif
            {{-- @if ($booking->email) --}}
            {{-- <p><b>Departure price:</b> {{$booking->tour->departureprice}}</p> --}}
            {{-- @endif --}}
            @if ($booking->departuredate)
                <p><b>Departure Date:</b> {{ $booking->departuredate }}</p>
            @endif
            @if ($booking->tourtype)
                <p><b>Tour Type:</b> {{ $booking->tourtype == 1 ? 'Group' : 'Private' }}</p>
            @endif
        </div>
        <div class="col-md-6">
            @if ($booking->dateofbirth)
                <p><b>Date of Birth:</b> {{ $booking->dateofbirth }}</p>
            @endif
            @if ($booking->travellingdate)
                <p><b>Travelling Date:</b> {{ $booking->travellingdate }}</p>
            @endif
            @if ($booking->gender)
                <p><b>Gender:</b> {{ $booking->gender }}</p>
            @endif
            @if ($booking->country)
                <p><b>Country:</b> {{ $booking->country }}</p>
            @endif
            @if ($booking->passnumber)
                <p><b>Pass Number:</b> {{ $booking->passnumber }}</p>
            @endif
            @if ($booking->instructions)
                <p><b>Instructions:</b> {{ $booking->instructions }}</p>
            @endif
        </div>
    </div>
@stop
