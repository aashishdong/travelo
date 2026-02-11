<div class="col-12 col-sm-4 col-md-4 rightSidebar">
    <aside class="theiaStickySidebar">
        {{-- <form id="single_book"> --}}
            <form action="{{ route('frontbook') }}" method="get">
            @csrf
            <div class="nav-sidebar bg-green mt-50">
                <input type="hidden" id="tour_name" name="tour_name" value="{{ $singledata->title }}">
                <input type="hidden" id="tour_id" name="tour_id" value="{{ $singledata->id }}">

                @if ($singledata->regular_price)
                    <div class="pp-tag">
                        <span class="tp-tag-title mb-2">Price From:</span>
                        {{ $singledata->regular_price }}<sub>
                            <span>USD</span>
                            <input type="hidden" id="price" name="price"
                                value="{{ $singledata->regular_price }}">

                        </sub>
                    </div>
                @endif
                <div class="discount_form mt-30">
                    <h3 class="font-20 mb-2" style="color: #F2C035;">Group Discount</h3>
                    <form action="">
                        <div class="mb-2">
                            <label for="exampleFormControlInput1" class="form-label" style="color: #fff;">No of
                                people</label>
                            <input type="number" class="form-control" name="no_of_people" id="no_of_people"
                                placeholder="No of people" value="">
                        </div>
                        <div class="mb-2">
                            <label for="exampleFormControlInput1" class="form-label" style="color: #fff;">Discount
                                Applied (Percentage %)</label>
                            <input type="text" class="form-control" name="discount_applied" id="discount_applied"
                                placeholder="Discount Applied" readonly>
                        </div>
                        <div class="mb-2">
                            <label for="exampleFormControlInput1" class="form-label" style="color: #fff;">Discounted
                                Price</label>
                            <input type="text" class="form-control" name="discount_price" id="discount_price"
                                placeholder="Discounted Price" value="" readonly>
                                <input type="hidden" class="form-control" name="carry_price" id="carry_price"
                                placeholder="Carry Price" value="" readonly>
                        </div>
                    </form>
                </div>
                @if ($singledata->days)
                    <div class="mt-20">
                        <h3 class="font-16" style="color: #F2C035;">Duration</h3>
                        <span class="text-white">{{ $singledata->days }} Days</span>
                        <input type="hidden" id="duration" name="duration" value="{{ $singledata->days }}">
                    </div>
                @endif
                @if ($singledata->trip_grade)
                    <div class="mt-20">
                        <h3 class="font-16" style="color: #F2C035;">Grade</h3>
                        <span class="text-white"> {{ $singledata->trip_grade }}
                        </span>
                        <input type="hidden" id="Grade" name="Grade" value="{{ $singledata->trip_grade }}">
                    </div>
                @endif
                @if (count($date) > 0)
                    <div class="mt-20">
                        <h3 class="font-16" style="color: #F2C035;">Departure Date</h3>
                        @foreach ($date as $key => $value)
                            @php
                                $datelist = explode(' ', $value->date_range);
                                
                            @endphp
                            {{-- {{dd($value)}} --}}
                            @foreach ($datelist as $val)
                                <span class="date_select text-white"> {{ date('M d,Y', strtotime($val)) }}</span>
                                <input type="hidden" id="departure_date" name="departure_date"
                                    value="{{ date('M d,Y', strtotime($val)) }}">
                            @endforeach

                            {{-- {{date('M d,Y', strtotime($val))}} --}}



                            {{-- <span class="date_select text-white">October 7, 2022</span> --}}
                        @endforeach

                    </div>
                @endif
                <button type="submit" class="btn btn-button get-btn w-100 mt-20">Book Now</button>
                {{-- <a href="{{ route('trip_book', $singledata->slug) }}" class="btn btn-button w-100 mt-20">Book Now</a> --}}
            </div>
        </form>

        <div class="sidebar_nav">

            <div class="get-question mt-30">
                <div class="information">
                    <h4 class="text-white fw-normal mb-3">Get a Question?</h4>
                    <p style="font-size:12px;line-height:20px;">Do not hesitage to give us a
                        call. We are an expert team and we are happy to talk to you.</p>
                    <h5 class="text-white mt-3"><i class="fa fa-phone"></i>{{ settingsdata('phone') }}
                    </h5>
                    <h6 class="mt-2" style="font-size:12px;font-weight:400;"><i
                            class="fa fa-envelope"></i>{{ settingsdata('email') }}</h6>
                </div>
            </div>

            <div class="chatwe mt-20">
                <a href="#" class="btn btn-button w-100 ">chat with us</a>
            </div>
        </div>
        <div class="expert-wrap mt-30">
            <h3 class="font-20 mb-20">Speak to expert</h3>
            <div class="expert-box mb-20 clearfix">
                <div class="expert">
                    <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                </div>
                <div class="expert-info">
                    <h6 class="mb-2">Naba (Asia)</h6>
                    <div class="expertdtl">
                        <a href="#" style="color: #25D366;"><i class="fa fa-whatsapp"></i></a>
                        <a href="#" style="color: rgb(61, 80, 103);"><i class="bi bi-telephone"></i></a>
                        {{ settingsdata('contact_one') }}
                    </div>
                </div>
            </div>
            <div class="expert-box mb-20 clearfix">
                <div class="expert">
                    <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                </div>
                <div class="expert-info">
                    <h6 class="mb-2">Naba (Asia)</h6>
                    <div class="expertdtl">
                        <a href="#" style="color: #25D366;"><i class="fa fa-whatsapp"></i></a>
                        <a href="#" style="color: rgb(61, 80, 103);"><i class="bi bi-telephone"></i></a>
                        {{ settingsdata('contact_two') }}
                    </div>
                </div>
            </div>
            <div class="expert-box mb-20 clearfix">
                <div class="expert">
                    <img src="{{ asset('assets/gravity/assets/teams/dummy-profile.jpg') }}" alt="img" />
                </div>
                <div class="expert-info">
                    <h6 class="mb-2">Naba (Asia)</h6>
                    <div class="expertdtl">
                        <a href="#" style="color: #25D366;"><i class="fa fa-whatsapp"></i></a>
                        <a href="#" style="color: rgb(61, 80, 103);"><i class="bi bi-telephone"></i></a>
                        {{ settingsdata('contact_three') }}
                    </div>
                </div>
            </div>
        </div>

    </aside>

</div>


@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $("#no_of_people").keyup(function() {
                var value_no = $(this).val();
                var price = $('#price').val();
                if (value_no == 1) {
                    $("#discount_applied").val(0);
                }
                if (value_no > 1 || value_no > 3) {
                    $("#discount_applied").val(5);
                }
                if (value_no > 4 || value_no > 9) {
                    $("#discount_applied").val(10);
                }
                discount_applied = $('#discount_applied').val();
                carry_price = $('#carry_price').val();
                if (discount_applied == 0) {
                    $('#discount_price').val(price);
                    $('#carry_price').val(price);
                } else {
                    $('#discount_price').val((discount_applied / 100) * price);
                    $('#carry_price').val(price-((discount_applied / 100) * price));
                }
            });
        });
    </script>
@endpush