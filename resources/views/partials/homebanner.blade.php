  @php
  $banner_image = asset('storage/'.settngsdata('banner_image'));

  @endphp

  <section class="section-hero" style='background-image: url({{$banner_image}})'>
      <div class="recommeded-on">
          <h2>Recommended on</h2>
          <ul>
              <li>
                  <img src="{{ asset('img/Recom/tourr-logo.png') }}" alt="Tour Logo">
              </li>
              <li>
                  <img src="{{ asset('img/Recom/lonely-planet.svg') }}" alt="">
              </li>
              <li>
                  <img src="{{ asset('img/Recom/tripadvisor.svg') }}" alt="">
              </li>
              <li>
                  <img src="{{ asset('img/Recom/travel-channel.svg') }}" alt="">
              </li>


          </ul>
      </div>

      <!-- <div class="nav-notify">
      Notifications, Events & Annocements Here...
    </div> -->
      <div class="wrapper header-wrapper ">

          <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
              <a class="navbar-brand" href="{{url('/')}}"><img class="nav-image" src="{{asset('storage/'.settngsdata('logo'))}}" alt="Logo"
                      width=""></a>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                  aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
              </button>

              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav ">
                      <li class="nav-item dropdown active">


                          <a class="nav-link dropdown-toggle nav-menu" href="#" id="navbarDropdown" role="button"
                              data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              DESTINATIONS
                          </a>
                          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                           
                              @foreach($destinations as $destination)
                              <span class="dropdown-item dropdown dropdown-submenu drop-1">
                                
                                  <a class="test" tabindex="-1"
                                      href="{{ url('destinations').'/'.$destination->slug  }}">

                                      {{ $destination->title }}
                                    </a>
                                  
                              </span>
                            @endforeach
                              
                      </li>
                      <li class="nav-item dropdown megamenu"><a id="megamneu" href="" data-toggle="dropdown"
                              aria-haspopup="true" aria-expanded="false"
                              class="nav-link dropdown-toggle font-weight-bold text-uppercase">Nepal Trekking</a>
                          <div aria-labelledby="megamneu" class="dropdown-menu border-0 p-0 m-0">
                              <div class="container">
                                  <div class="row  rounded-0 m-0 ">
                                      <div class="col-lg-12 ">
                                          <div class="p-4">
                                              <div class="row">
                                                  @foreach($trekkinginNepal as $trek)
                                                  <div class="col-lg-4 mb-4">
                                                      <h6 class="font-weight-bold text-uppercase">{{$trek->title}}</h6>
                                                      <ul class="list-unstyled">
                                                          <?php
                            $tours = App\Models\Tour::select('title','slug','destinations_id')->whereJsonContains('categories_id', [(string)$trek->id])->latest()->get()->take(20);
                            ?>
                                                          @foreach($tours as $tour)
                                                          <li class="nav-item text-balack-menu"><a
                                                                  href="{{route('singletour',$tour->slug)}}"
                                                                  class="nav-link text-small pb-0">{{$tour->title}}</a>
                                                          </li>
                                                          @endforeach

                                                      </ul>
                                                  </div>
                                                  @endforeach

                                              </div>
                                          </div>
                                      </div>

                                  </div>
                              </div>
                      </li>
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle nav-menu" href="#" id="navbarDropdown" role="button"
                              data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              ACTIVITIES
                          </a>
                          <!-- <a class="nav-link nav-menu" href="#">ACTIVITIES</a> -->
                          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                              @foreach($activities as $activity)
                              <a class="dropdown-item"
                                  href="{{ route('activities',$activity->slug )}}">{{$activity->title}}</a>
                              @endforeach

                          </div>
                      </li>
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle nav-menu" href="#" id="navbarDropdown" role="button"
                              data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             ABOUT US
                          </a>
                          <!-- <a class="nav-link nav-menu" href="#">ACTIVITIES</a> -->
                          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{route('aboutus')}}">
                              Our Company
                          </a>
                          <a class="dropdown-item" href="{{route('teams')}}">
                              Our Team
                          </a>
                          <a class="dropdown-item" href="{{route('blog.list')}}">
                              Our Blog
                          </a>
                           <a class="dropdown-item" href="{{route('csr')}}">
                              Corporate Social Responsibility
                          </a>
                          <a class="dropdown-item" href="{{route('whr')}}">
                              Why Us
                          </a>

                          </div>
                      </li>
                      <!-- <li class="nav-item">
                          <a class="nav-link nav-menu" href="{{route('aboutus')}}">
                              ABOUT US
                          </a>

                      </li> -->
                      <li class="nav-item dropdown">
                          <a class="nav-link" href="{{route('contact')}}">
                              CONTACT US
                          </a>

                      </li>
                  </ul>
                  <div class="vl vl-large ml-3 "></div>


                  <li class="nav-item dropdown flag-wrapper">
                            <!-- <a class="nav-link dropdown-toggle nav-menu" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="flag" src="img/Tours/nepal.png" alt="">
                              </a> -->
                              <li class="nav-item dropdown nation">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  <span id="selected"><img class="flag flagselected" src="{{asset('img/Tours/nepal.png')}}" alt="">
                                  </a>
                                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">


                                   <a class="dropdown-item nepalnumber" href="#"><img width="16" height="20" src='{{asset("img/Tours/nepal.png")}}'> <span>Nepal</span></a>
                                   <a class="dropdown-item vietnamnumber" href="#"><img src="{{asset('img/vietnam.png')}}"> <span>Vietnam</span></a>
                                   <a class="dropdown-item indonesianumber" href="#"> <img src='{{asset("img/indonesia.png")}}'><span>Indonesia</span></a> 
                                 </div>
                               </li>




                             </li>

                  <!-- <img class="flag" src="img/Tours/nepal.png" alt=""> -->
                  <label class="px-2" for="btn">


                      <span id="nepalnumber">Talk to an Expert <br /> <a href="tel:+977 9851101413"
                              style="color:white !important"> +977 9851101413 </a> </span>
                      <span id="vietnamnumber" style="display:none;">Talk to an Expert <br /> <a
                              href="tel:+977 98123456" style="color:white !important"> +977 9812345622 </a> </span>
                      <span id="indonesianumber" style="display:none;">Talk to an Expert <br /> <a
                              href="tel:+977 911111111" style="color:white !important"> +977 9111111112 </a> </span>

                  </label>
                  <div class="header-social-icons">
                      <ul>

                          <!-- <li>
                              <a href="viber://chat?number=9851101413" target="_blank"><i class="fab fa-viber"></i></a>
                          </li> -->
                          <li>
                              <a target="_blank" href="https://api.whatsapp.com/send/?phone=%2B9779851101413&text&app_absent=0"><i class="fa fa-whatsapp"
                                      aria-hidden="true"></i></a>
                          </li>

                      </ul>
                  </div>
                  <a href="{{route('plan-trip')}}" class="btn btn-warning">Plan a Trip</a>
              </div>
          </nav>
      </div>


      <div class="hero-contents homepage-banner">
          <div class="hero-texts">
              <h1 class="hero-title">100% Personalized Holidays In The Himalayas</h1>
              <h2 class="hero-motto desc-white"> Let's Plan and Book Amazing and Small Group Holidays</h2>
          </div>
          <div class="hero-form">
              <form class="d-flex" action="{{route('destination.tourlist')}}" method="get">
                  <span class="form-icon"><input type="text" name="searchkey" id="" placeholder="Keywords"></span>



                  <span> <select class="form-icon" id="exampleFormControlSelect1" name="searchdestination">
                          <option value="">--select--</option>
                          @foreach($destinations as $destination)
                          <option value="{{$destination->id}}">{{$destination->title}}</option>
                          @endforeach

                      </select>
                  </span>
                  <span> <select class="form-icon" id="exampleFormControlSelect2" name="searchduration">
                          <option value="">Durations</option>
                          <option value="2-10">2-10</option>
                          <option value="10-20">10-20</option>
                          <option value="20-30">20-30</option>
                          <option value="30-35">30-35</option>
                      </select>
                  </span>





                  <span class="vl vl-large ml-4"></span>
                  <span class="form-icon"><input class="btn btn-warning rounded-0 button-head" type="submit" name=""
                          id="" value="Search"></span>
              </form>
          </div>


      </div>

  </section>