<header>
    <div class="top-header">
        <div class="container">
            <div class="row">
                <div class="col-12 col-sm-4 col-md-4">
                    <div class="social-links">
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
                <div class="col-12 col-sm-8 col-md-8">
                    <div class="top-rit social-links">
                        <ul>
                            @php
                                $aboutpages = App\Models\Blog::where('post_type', 'page')
                                    ->where('status', 1)->orderby('order_num','asc')
                                    ->get();
                                    // dd( $aboutpages);
                            @endphp
                            <li>
                                <div class="dropdown">
                                    <button class="dropbtn"> <i class="bi bi-person"></i>About Us</button>
                                    <div class="dropdown-content">
                                        <a href="{{ route('slug', 'about-us') }}">About Company</a>
                                        @foreach ($aboutpages as $page)
                                            <a href="{{ $page->slug }}">{{ $page->title }}</a>
                                        @endforeach
                                    </div>
                                </div>

                            </li>
                            <li><a href="{{ route('blogs') }}"><i class="bi bi-journals"></i>Blog</a></li>
                            <li><a href="#"><i class="bi bi-telephone"></i>{{ settingsdata('phone') }}</a></li>
                            {{-- <li><a href="#"><i class="bi bi-person"></i>Sign up</a></li> --}}
                            {{-- <li><a href="{{ route('login') }}"><i class="bi bi-download"></i>Login</a></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <nav class="header_area sticky-top clearfix" data-toggle="sticky-onscroll">
        <div class="main_header_area animated">
            <div class="container">
                <nav class="navigation" id="navigation1">
                    <!-- Logo Area Start -->
                    <div class="nav-header">
                        <a class="nav-brand" href="{{ url('/') }}">
                            <img alt="logo" src="{{ asset('storage/' . settingsdata('logo')) }}" />
                        </a>
                        <div class="nav-toggle">
                        </div>
                    </div>
                    @php
                        $alldest = App\Models\Destination::where('show_on_menu', 1)
                            ->where('status', 1)
                            ->get();
                        $activities = App\Models\Category::where('status', 1)
                            ->where('show_infront', 1)
                            ->get();
                    @endphp
                    <!-- Main Menus Wrapper -->
                    <div class="nav-menus-wrapper clearfix">
                        <ul class="nav-menu">
                            <li>
                                <a href="{{ url('/') }}">
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('trekslist') }}">
                                    TREKS
                                </a>
                                <ul class="nav-dropdown">
                                    @foreach ($activities as $key => $activitie)
                                        <li style="background-color: #335859">
                                            <a href="{{ route('activit_list', $activitie->slug) }}">
                                                {{ $activitie->title }}
                                            </a>
                                            @php
                                                $menu = App\Models\Tour::whereJsonContains('categories_id', json_encode($activitie->id))
                                                    ->latest()
                                                    ->get();
                                            @endphp
                                            @if (count($menu) > 0)
                                                <ul class="nav-dropdown">

                                                    @foreach ($menu as $val)
                                                        <li><a
                                                                href="{{ url('tour/' . $val->slug) }}">{{ $val->title }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif

                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('subcontinent') }}">
                                    SUBCONTINENT TOURS
                                </a>
                                <ul class="nav-dropdown">
                                    @if (count($alldest) > 0)
                                    @foreach ($alldest as $val)
                                        <li>
                                            @if ($val->title != 'Nepal')
                                                <a href="{{ url('tripdestination/' . $val->slug) }}">
                                                    {{ $val->title }}
                                                </a>
                                            @endif
                                            @php
                                                $menu = App\Models\Tour::whereJsonContains('destinations_id', json_encode($val->id))
                                                    ->latest()
                                                    ->get();
                                            @endphp
                                            @if (count($menu) > 0)
                                                <ul class="nav-dropdown">

                                                    @foreach ($menu as $subcon)
                                                        <li><a
                                                                href="{{ url('tour/' . $subcon->slug) }}">{{ $subcon->title }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif

                                        </li>
                                    @endforeach
                                    @endif
                                </ul>
                            </li>

                            <li>
                                <a href="{{ route('nepalTour') }}">
                                    NEPAL TOURS
                                </a>
                                @foreach ($alldest as $val)
                                    @php
                                        $menu = App\Models\Tour::whereJsonContains('destinations_id', json_encode($val->id))
                                            ->where('status', 1)
                                            ->get();
                                
                                    @endphp
                                        @if ($val->title == 'Nepal')
                                            <ul class="nav-dropdown">
                                                @foreach ($menu as $val)
                                                    <li>
                                                        <a href="{{ url('tour/' . $val->slug) }}">
                                                            {{ $val->title }}
                                                        </a>
                                                    </li>
                                                @endforeach

                                            </ul>
                                        @endif
                                @endforeach

                            </li>
                            {{-- <li><a href="{{ route('slug', 'about-us') }}">About Us</a></li> --}}
                            <li><a href="{{ route('frontbook') }}">Book Now</a></li>
                            <li><a href="{{ route('slug', 'contact-us') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </nav>
    <div class="plan_trip-wrap">
        <div class="octagonWrap">
            <div class="hexagon">
                <div class="dot-bg">
                </div>
                <a href="{{ route('plan-trip') }}">
                    <div class="plan-trip">
                        <p>
                            Plan your
                            <span>
                                Trip
                            </span>
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</header>
