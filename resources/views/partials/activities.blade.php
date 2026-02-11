<section class="section-activites">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <ul class="activities-icons">
                          @if(App\Models\Category::where('status',1)->where('show_infront',1)->get())
                          @foreach(App\Models\Category::where('status',1)->where('show_infront',1)->get() as $activities)
                          <li class="icon"><a href="{{ route('activities',$activities->slug) }}">
                            <img src="{{ asset('storage/'.$activities->category_icon) }}" alt="Activities" srcset="">
                            <p class="icon-label">{{ $activities->title }}</p>
                          </a></li>
                         
                          @endforeach
                          @endif



                          <li class="icon"><a href="{{route('activities.list')}}">
                            <p class="icon-label">View All →</p>
                          </a></li>

                        </ul>

                    </div>
                </div>

            </div>
        </section>