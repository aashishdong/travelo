<footer class="pt-50">
    <div class="container">
        <div class="foterinner pb-50">
            <div class="associted-payment">
                <div class="row">
                    <div class="col-12 col-sm-4 col-md-4">
                        <div class="accreditations-wrap mb-30">
                            <div class="title-widet_1 mb-3">
                                <h3 class="font-16">Accreditations</h3>
                            </div>
                            <div class="social-widgets mt-2">
                                <ul>
                                    <li> <a href="{{ settingsdata('facebook') }}" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a></li>
                                    <li> <a href="{{ settingsdata('twitter') }}" target="_blank"><i
                                                class="fab fa-twitter"></i></a> </li>
                                    <li> <a href="{{ settingsdata('instagram') }}" target="_blank"><i
                                                class="fab fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4">
                        <div class="accreditations-wrap mb-30">
                            <div class="title-widet_1 mb-3">
                                <h3 class="font-16">We are associated with </h3>
                            </div>
                            <div class="social-widgets mt-2">
                                <ul>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/1.png') }}"alt="people" style="margin-top: 5px;"></a>
                                    </li>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/2.png') }}"alt="people"style="margin-top: 5px;"></a>
                                    </li>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/3.png') }}"alt="people"style="margin-top: 5px;"></a>
                                    </li>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/4.png') }}"alt="people"style="margin-top: 5px;"></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4">
                        <div class="accreditations-wrap weaccept clearfix mb-30">
                            <div class="title-widet_1 mb-3">
                                <h3 class="font-16">Payment Methods</h3>
                            </div>
                            <div class="social-widgets mt-2">
                                <ul>
                                    {{-- <li> <a href="{{route('paycard')}}" target="_blank"><img src="{{ asset('assets/gravity/assets/icons/visa.png') }}" style=" margin-top: 11px; "alt="people"></a> --}}
                                        <li> <a href="#" target="_blank"><img src="{{ asset('assets/gravity/assets/icons/visa.png') }}" style=" margin-top: 11px; "alt="people"></a>
                                  
                                    </li>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/master.png') }}"style=" margin-top: 11px; "alt="people"></a>
                                    </li>
                                    <li> <a href="#"><img src="{{ asset('assets/gravity/assets/icons/union.png') }}" style=" margin-top: 11px; "alt="people"></a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-xs-6 col-sm-6 col-md-4">
                    <div class="footer-info mt-30">
                        <h3>Contact us</h3>
                        <div class="contact-info clearfix mt-2">
                            <div class="cnt-icon"> <i class="bi bi-geo-alt"></i> </div>
                            <div class="cont-dtl">
                                {{ settingsdata('address') }}
                            </div>
                        </div>
                        <div class="contact-info clearfix mt-2">
                            <div class="cnt-icon"> <i class="bi bi-telephone"></i> </div>
                            <div class="cont-dtl">
                                {{ settingsdata('phone') }}
                                +977-015775575
                            </div>
                        </div>
                        <div class="contact-info clearfix mt-2">
                            <div class="cnt-icon"> <i class="bi bi-envelope"></i> </div>
                            <div class="cont-dtl">
                                {{ settingsdata('email') }}
                            </div>
                        </div>
                    </div>
                </div>
                @php
                $popuplars = App\Models\Tour::where('status', 1)
                    ->where('highlight', 1)
                    ->latest()
                    ->take(4)
                    ->get();
            @endphp
            <div class="col-12 col-xs-6 col-sm-6 col-md-2">
                <div class="footer-info mt-30">
                    <h3>Popuplar Trip</h3>
                    <ul class="fot-list">
                        @foreach ($popuplars as $popuplar)
                            <li><a href="{{ route('trip_detail', $popuplar->slug) }}">{{ $popuplar->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
                @php
                    $alldest = App\Models\Destination::where('show_on_menu', 1)
                        ->where('status', 1)
                        ->take(4)
                        ->get();
                @endphp
                <div class="col-12 col-xs-6 col-sm-6 col-md-2">
                    <div class="footer-info mt-30">
                        <h3>Destinations</h3>
                        <ul class="fot-list">
                            @foreach ($alldest as $dest)
                                <li><a href="{{ url('tripdestination/' . $dest->slug) }}">{{ $dest->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
      
                @php
                    $act = App\Models\Category::where('footerstatus', 1)
                        ->where('status', 1)
                        ->first();
                    $list = App\Models\Tour::whereJsonContains('categories_id', json_encode($act->id))
                        ->latest()
                        ->get();
                @endphp
                <div class="col-12 col-xs-6 col-sm-6 col-md-2">
                    <div class="footer-info mt-30">
                        <h3>{{ $act->title }}</h3>
                        <ul class="fot-list">
                            @foreach ($list as $acts)
                                <li><a href="{{ route('trip_detail', $acts->slug) }}">{{ $acts->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
    
                @php
                    $actl = App\Models\Category::where('footerstatus', 1)
                        ->where('status', 1)
                        ->take(2)
                        ->get();
                @endphp
                <div class="col-12 col-xs-6 col-sm-6 col-md-2">
                    <div class="footer-info mt-30">
                        @foreach ($actl as $key => $act)
                            @if ($key == 1)
                                <h3>{{ $act->title }}</h3>
                            @endif
                        @endforeach
                        @php
                            $list = App\Models\Tour::whereJsonContains('categories_id', json_encode($act->id))
                                ->latest()
                                ->take(4)
                                ->get();
                        @endphp

                        <ul class="fot-list">
                            @foreach ($list as $lists)
                                <li><a href="{{ route('trip_detail', $lists->slug) }}">{{ $lists->title }}</a></li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>

        </div>


    </div>
    <div class="ft-bottom clearfix">
        <div class="container">
            <div class="copy-right text-center">
                <p><img src="{{ asset('assets/gravity/assets/images/footer-logo.png') }}" alt="logo" /> © 2022 by
                    trekgravity Pvt.Ltd. All rights reserved
                    Powered By: <a href="https://younghat.com/">younghat</a></p>
            </div>
        </div>

    </div>
</footer>

</body>

</html>
