@extends('front.layouts.app')
@section('title', settingsdata('meta_title'))
@section('css')
<style>

.hide{
    display:none;
 }
.searchoption{
    color :rgba(0, 0, 0, 0.847);
}
    .tp-control .searchselect {
        background-color: #335859;
        color: aliceblue;
    }
    .slider .item img {
    height: 600px;
    }

    .optiontrek {
        color: black!important;
    }
</style>
@endsection

@section('content')


    @include('front.home.slider')
   
    @include('front.home.welcome')
    @include('front.home.destination')
    @include('front.home.populartrip')
    @include('front.home.testimonial')
    @include('front.home.monthtrip')

    <!-- planing-section -->

    @include('front.home.planning')
    @include('front.home.blog')

@stop

@push('scripts')
<script type="text/javascript">

// $(".explore_blog").on("click", function () {
//     $(".plore_bl").removeClass("hide");
   
// });
</script>

@endpush
