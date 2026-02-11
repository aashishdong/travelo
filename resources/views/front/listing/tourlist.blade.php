<div class="row">
    @foreach ($tourlists as $list)

    <div class="col-12 col-sm-6 col-md-4">
        <div class="popular-wrap d-flex flex-column mt-20">
            <div class="images-holder">
                <a href="{{route('trip_detail', $list->slug)}}">
                    <figure class="content-image popular-img"> <img src="{{getImage($list->image)}}" alt=""
                            class="img-fluid">
                    </figure>
                </a>

            </div>
            <div class="post-holder bg-white pt-3 pb-4 px-3">
                <h4>{{$list->title}}</h4>
                <div class="review"><span><i class="bi bi-star-fill"></i></span> 4.82 <small> 94 reviews</small>
                </div>
                <div class="clearfix">
                    <div class="float-start mt-20">

                        <div class="tp-days">
                            <span class="p-icon"><i class="bi bi-calendar-check"></i></span>
                            <h6 class="tp-info">{{$list->days}}</h6>
                        </div>
                    </div>
                    <div class=" float-end mt-20">
                        <div class="tp-days">
                            <span class="p-icon"><i class="bi bi-speedometer2"></i></span>
                            <h6 class="tp-info">Moderate</h6>
                        </div>
                    </div>
                </div>
                <div class="clearfix">
                    <div class="t-pp float-start mt-20">
                        <span>From</span>
                        $1750 <small>/ Person</small>
                    </div>
                    <div class="float-end">
                        <a href="#" class="btn btn-button mt-20">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endforeach

</div>