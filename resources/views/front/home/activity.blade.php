<section class='tour-places-section'>
    <div class='tours-places-circles1'>
        <img src='assets/images/tours-circle2.png' alt=''>

    </div>
    <div class='tours-places-circles2'>
        <img src='assets/images/tours-circle1.png' alt=''>

    </div>
    <div class='section-title'>
        <h2>What would you like to enjoy?</h2>
    </div>
    <div class='container'>
        <div class='row'>
            @foreach($activities as $activity)
            <div class='col-lg-6 col-md-6'>
                <div class='tour-places-image'>
                    <a href="{{route('activitesdetail',$activity->slug)}}"><img src='{{getImage($activity->image)}}' alt='{{$activity->title}}'></a>
                    <div class='overlay'></div>

                    <div class='tour-places-overlay'>
                        <div class='texts'>
                        <a href="{{route('activitesdetail',$activity->slug)}}"><span>{{$activity->title}}</span></a>

                        </div>
                        <div class='buttn'>
                            <a href="{{route('activitesdetail',$activity->slug)}}">{{App\Models\Tour::whereJsonContains('categories_id',(string)$activity->id)->count()}} Tours</a>
                        </div>

                    </div>

                </div>

            </div>
            @endforeach
 

        </div>
    </div>

</section>