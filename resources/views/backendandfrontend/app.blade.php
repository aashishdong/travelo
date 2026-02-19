<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from live.themewild.com/tavelo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Feb 2026 10:27:34 GMT -->

<head>
    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- title -->
    <title>Tavelo - Travel Booking HTML5 Template</title>
    @include('website.components.headcss')
</head>

<body>
    <h1><button><a href="{{route('form.create')}}">Form</a></button></h1>
    @include('website.components.loader')
    @include('website.components.navigation')
    <main class="main">
        @yield('content')
    </main>
    @include('website.components.footer')
    @include('website.components.js')
</body>


<!-- Mirrored from live.themewild.com/tavelo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Feb 2026 10:27:34 GMT -->

</html>
