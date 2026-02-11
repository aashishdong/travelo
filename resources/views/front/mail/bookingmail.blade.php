<html>

<head>
    <title>How to send mail using queue in Laravel 7/8 ?</title>
</head>

<body>

    <center>
        <h2 style="padding: 23px;border: 6px red solid;">
            <a href="{{ $details['website'] }}">Visit Our Website : Text</a>
        </h2>
    </center>
    @php
        $menu = App\Models\Tour::get();
    @endphp

    {{-- {{dd($details)}} --}}
    <p>Hi,</p>
    @foreach ($menu as $key => $value)
        @if ($value->id == $details['tour_name'])
            <p>{{ $value->title }}</p>
        @endif
    @endforeach
    {{-- <p>{{$details['email']}}</p>   --}}

    <p>{{ $details['email'] }}</p>
    <p>{{ $details['phone'] }}</p>
    {{-- <p>{{$details['tour_name']}}</p>   --}}


    <strong>Thanks & Regards.</strong>

</body>

</html>
