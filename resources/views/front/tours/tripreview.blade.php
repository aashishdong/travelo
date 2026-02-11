
<div class="rw-content1">
    <div class="mt-30">
        <h3 class="tt-title mb-3" id="message"> Write a Review</h3>
        <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't
            anything embarrassing hidden in the middle of text </p>
        {{-- <form action="{{ route('trip.review.store') }}" method="post" id="review_trip"> --}}
        <form id="review_trip">

            @csrf
            <input type="hidden" id="tour_id" name="tour_id" value="{{ $singledata->id }}">

            <fieldset class="rating_rvw mt-20 clearfix">
                <input type="radio" id="star5" name="rating" value="5">
                <label class="full" for="star5" title="Awesome"></label>
                <input type="radio" id="star4" name="rating" value="4">
                <label class="full" for="star4" title="Pretty good"></label>
                <input type="radio" id="star3" name="rating" value="3">
                <label class="full" for="star3" title="Meh"></label>
                <input type="radio" id="star2" name="rating" value="2">
                <label class="full" for="star2" title="Kinda bad "></label>
                <input type="radio" id="star1" name="rating" value="1">
                <label class="full" for="star1" title="Sucks big time"></label>
            </fieldset>
            <div class="clearfix"></div>
            <div class="form-floating mt-20">
                <input type="text" class="form-control" name="name" id="floatingInputGroup1"
                    placeholder="Full Name">
                <label for="floatingInputGroup1">Full Name</label>
            </div>
            <div class="form-floating mt-20">
                <input type="text" class="form-control" name="email" id="floatingInputGroup1" placeholder="Email">
                <label for="floatingInputGroup1">Email</label>
            </div>


            <div class="form-floating mt-20">
                <textarea class="form-control" placeholder="Leave a comment here" name="description" id="floatingTextarea2"
                    style="height: 100px"></textarea>
                <label for="floatingTextarea2">Comments</label>
            </div>
            <button type="submit" class="btn btn-button get-btn mt-20 rounded-3">Sumit
                Message</button>
        </form>
    </div>

    @php
        $reviews = App\Models\Review::where('status', 1)
            ->where('tour_id', $singledata->id)->take(3)->orderBy('id', 'desc')
            ->get();
    @endphp
    @if (count($reviews) > 0)
    <div class="mt-30">
        <h3 class="tt-title mb-3">Customer Reviews</h3>
        <div class="client-review">
            {{-- {{dd($reviews)}} --}}
            @foreach ($reviews as $key => $val)
                @if ($key == 0)
                    <div class="clearfix mb-30">
                        <div class="review-img">
                            @if($val->image)
                            <img src="{{ asset('storage/') . $val->image }}" alt="img" />
                            @else
                            <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                            @endif

                        </div>
                        <div class="review-info mt-20">
                            <h6 class="fw-normal">{{ $val->name }}</h6>
                            <small class="fw-normal fst-italic">Traveller</small>
                            <p>
                                {!! $val->description !!}

                            </p>
                        </div>
                    </div>
                @endif

                @if ($key == 1)
                    <div class="clearfix mb-30 ms-5">
                        <div class="review-img">
                            
                            @if($val->image)
                            <img src="{{ asset('storage/') . $val->image }}" alt="img" />
                            @else
                            <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                            @endif
                            
                            </div>
                        <div class="review-info mt-20">
                            <h6 class="fw-normal">{{ $val->name }}</h6>
                            <small class="fw-normal fst-italic">Traveller</small>
                            <p>
                                {!! $val->description !!}
                            </p>
                        </div>
                    </div>
                @endif
                @if ($key == 2)
                    <div class="clearfix mb-30">
                        <div class="review-img">
                            
                            @if($val->image)
                            <img src="{{ asset('storage/') . $val->image }}" alt="img" />
                            @else
                            <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                            @endif
                            </div>
                        <div class="review-info mt-20">
                            <h6 class="fw-normal">{{ $val->name }}</h6>
                            <small class="fw-normal fst-italic">Traveller</small>
                            <p>
                                {!! $val->description !!}
                            </p>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>
    @endif
</div>
