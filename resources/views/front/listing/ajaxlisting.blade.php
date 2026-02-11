@foreach($tours as $lists)
<div class='col-lg-4 col-md-6'>
    <div class='best-selling-card'>
        <div class='best-selling-image'>
            <a href="{{route('tour_detail',$lists->slug)}}"><img src='{{getImage($lists->image)}}' alt='{{$lists->title}}'></a>
        </div>

        <h5> <a href="{{route('tour_detail',$lists->slug)}}">{{$lists->title}}</a> </h5>
        <div class='best-selling-details'>
            <div class='selling-details-left'>
                <div class='price'>
                <h6>{{(empty($lists->offer_price)) ? priceformat($lists->regular_price) : priceformat($lists->offer_price)}} <span>{{(!empty($lists->offer_price)) ? priceformat($lists->regular_price) : ''}}</span> </h6>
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
<input type="hidden" name="count" value="{{count($tours)}}">
<input type="hidden" name="destination_id" value="{{$destination_id ?? '' }}">
<input type="hidden" name="category_id" value="{{$category_id ?? '' }}">