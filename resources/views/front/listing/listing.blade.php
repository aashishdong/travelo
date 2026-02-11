@extends('front.layouts.app')
@section('title',$metaData['meta_title'])
@section('content')
<section class="listing-details-wrapper">
        <div class="container">
            <div class='section-title'>
               
                <h2>{{ $info->title }}</h2>
            </div>
            <div class="title-contents">
                <p>{!! $info->description !!}</p>
            </div>
        </div>
    </section>

    <!-- .best-slling-section -listing -->
    <section class='best-selling-section listings-sections'>
        <div class='purple-circles-1 purple-circles-top'>
            <img src='assets/images/purple-circle1.png' alt=''>
        </div>
        <div class='purple-circles-2 purple-circles-top'>
            <img src='assets/images/purple-circle2.png' alt=''>
        </div>
        <div class='purple-circles-3 purple-circles-buttom'>
            <img src='assets/images/purple-circle-3.png' alt=''>
        </div>

        <div class='container'>
            <div class='row loadingmore'>
                @foreach($tourlists as $lists)
                <div class='col-lg-4 col-md-6'>
                    <div class='best-selling-card'>
                        <div class='best-selling-image'>
                            <a href="{{route('tour_detail',$lists->slug)}}"><img src='{{getImage($lists->image)}}' alt='{{$lists->title}}'></a>
                        </div>

                        <h5> <a href="{{route('tour_detail',$lists->slug)}}">{{$lists->title}}</a> </h5>
                        <div class='best-selling-details'>
                            <div class='selling-details-left'>
                                <div class='price'>
                                    @if(!empty($tour->offer_prce) || !empty($tour->regular_price))
                                    <h6>{{(empty($lists->offer_price)) ? priceformat($lists->regular_price) : priceformat($lists->offer_price)}} <span>{{(!empty($lists->offer_price)) ? priceformat($lists->regular_price) : ''}}</span> </h6>
                                    @endif    
                                </div>
                                <div class='buttn'>
                                    <a href="{{route('tour_detail',$lists->slug)}}">Join Now</a>
                                </div>

                            </div>
                            <div class='selling-details-right'>
                                <div class='time'>
                                    <img src='{{asset("assets/images/time.png") }}' alt=''>
                                    <span>{{(int)$lists->days}} days</span>
                                </div>
                                <div class='date'>
                                <img src='{{asset("assets/images/calender.png")}}' alt=''> 
                                    <span>{{$lists->destination($lists->id)}}</span>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
              
                @endforeach
                <input type="hidden" name="start" value="{{$start ?? '' }}">
                <input type="hidden" name="limit" value="{{$limit ?? '' }}">
                <input type="hidden" name="destination_id" value="{{$destination_id ?? '' }}">
                <input type="hidden" name="category_id" value="{{$category_id ?? '' }}">
                
            </div>
        
            <div class="text-center" @if(count($tourlists) < $limit) style="display:none;" @endif>
                    <div class="buttn">
                        <a href="#" class="loadmorebtn">Load more</a>
                    </div>
                </div>
    </section>
@stop

@push('scripts')
<script>
    $(document).on('click','.loadmorebtn',function(e){
        e.preventDefault();
        $(this).append('<i class="fa fa-spinner fa-spin" id="spinner"></i>')
        var start = $("input[name='start']").last().val();
        var limit = $("input[name='limit']").last().val();
        var destination_id = $("input[name='destination_id']").last().val();
        var category_id = $("input[name='category_id']").last().val();
        $.get('{{route("loadMoreAjax")}}',{
            start:start,
            limit:limit,
            destination_id:destination_id,
            category_id:category_id
        },function(response){
          $(".loadingmore").append(response);
          var count = $('input[name="count"]').last().val();
          $('#spinner').remove();
          if(parseInt(count) < parseInt(limit)){
              $('.loadmorebtn').hide();
          }
        });
    })
</script>

@endpush