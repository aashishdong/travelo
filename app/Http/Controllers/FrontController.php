<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\Fixeddeparture;
use App\Models\PlanningATrip;
use App\Models\Review;
use App\Models\Team;
use App\Models\Teamcategory;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\Tour_multiple_image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
    public function __construct()
    {
        $this->blogs = new Blog;
        $this->tours = new Tour;
    }

    public function index()
    {
        $data = array();
        $data['popular'] = $this->tours->where('status', 1)->where('highlight', 1)->latest()->take(3)->get();
        $data['tours'] = $this->tours->where('status', 1)->latest()->take(4)->get();
        $data['why_us'] = $this->blogs->where('post_type', 'whr')->get();
        $data['destinations'] = Destination::where('status', 1)->orderBy('order_by', 'asc')->take(3)->get();
        $data['activities'] = Category::where('status', 1)->where('show_infront', 1)->latest()->take(6)->get();
        $data['reviews'] = Review::latest()->get()->take(10);
        $data['texts'] = Testimonial::latest()->get()->take(10);
        $data['blogs'] = $this->blogs->where('post_type', 'blog')->latest()->where('status', 1)->take(3)->get();
        $data['sliderfront'] = $this->tours->where('is_slider', 1)->where('status', 1)->latest()->take(5)->get();
        $data['metaData'] = [
            'ogimage' => settingsdata('logo'),
        ];
        return view('front.index', $data);
    }

    public function getDestinationFromAjax()
    {
        $data['destinations'] = Destination::where('status', 1)->orderBy('order_by', 'asc')->take(6)->get();
        return response()->json([
            'html' => view('front.home.destinations_list', $data)->render(),
        ]
        );
    }

    public function getPopularFromAjax()
    {
        $data['popular'] = Tour::where('status', 1)->where('highlight', 1)->latest()->take(6)->get();
        return response()->json([
            'html' => view('front.home.popular_list', $data)->render(),
        ]
        );
    }

    public function slug($slug)
    {
        $teams = Team::where('status', 1)->get();
        if ($slug == 'teams') {
            $teamcategories = Teamcategory::all();
            return view('front.team.team', compact('teams', 'teamcategories'));
        }
        if ($slug == 'about-us') {
            $metaData = array();
            $aboutus = Blog::where('post_type', 'page')->where('slug', 'about-us')->first();
            if (!empty($aboutus)) {
                $metaData = [
                    'meta_title' => $aboutus->meta_title,
                    'meta_keyword' => $aboutus->meta_keyword,
                    'meta_description' => $aboutus->meta_description,
                    'ogimage' => (!empty($aboutus->image)) ? $aboutus->image : settingsdata('logo'),
                ];
            }
            return view('front.about.about', compact('teams', 'aboutus', 'metaData'));
        }
        if ($slug == 'contact-us') {
            return view('front.contact.contact', compact('teams'));
        }

        $slug = Blog::where('post_type', 'page')->where('slug', $slug)->first();
        if (!empty($slug)) {
            $metaData = [
                'meta_title' => $slug->meta_title,
                'meta_keyword' => $slug->meta_keyword,
                'meta_description' => $slug->meta_description,
                'ogimage' => (!empty($slug->image)) ? $slug->image : settingsdata('logo'),
            ];
            return view('front.slug', compact('teams', 'slug', 'metaData'));
        }
        return redirect('/');
    }

    public function blogDetail(Request $request, $slug = null)
    {
        if ($request->ajax()) {
            $searchblog = Blog::where('post_type', 'blog')->where('title', 'LIKE', '%' . $request->searchkey . '%')->latest()->take(5)->get();
            $html = '';
            foreach ($searchblog as $blog) {
                $hrefurl = route('blog_detail', $blog->slug);
                $html .= ' <li>
                    <a href="' . $hrefurl . '"
                        aria-current="page">' . $blog->title . '</a>
                </li>';
            }
            return $html;
        }

        $blog = Blog::where('post_type', 'blog')->where('slug', $slug)->first();
        $latest_blog = Blog::where('post_type', 'blog')->latest()->take(5)->get();
        $metaData = [
            'meta_title' => $blog->meta_title ?? $blog->title,
            'meta_keyword' => $blog->meta_keyword,
            'meta_description' => $blog->meta_description,
            'ogimage' => (!empty($$blog->image)) ? $ogimage : settingsdata('logo'),
        ];

        return view('front.blog.blog_detail', compact('blog', 'latest_blog', 'metaData'));
    }

    public function teamDetail($slug)
    {
        $team = Team::where('slug', $slug)->first();
        return view('front.team.team_detail', compact('team'));
    }

    public function make_enquiry(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'question' => 'required',

        ]);
        $enquiry = Enquiry::create([
            'tour_id' => $request->tour_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->name,
            'tourtype' => $request->tourtype,
            'data' => $request->date,
            'adult_num' => $request->adult_num,
            'child_num' => $request->child_num,
            'question' => $request->question,
        ]);
        return ($enquiry) ? true : false;
    }

    public function bookTrip()
    {
        $destinations = Destination::all();
        return view('front.tours.plan-trip', compact('destinations'));

    }

    public function commonpage()
    {
        return view('front.home.policy');

    }

    public function blogs()
    {
        $data['blogs'] = Blog::where('post_type', 'blog')->paginate(6);
        return view('front.blog.list', $data);
    }

    public function trekHighlight()
    {
        $data['popular'] = tour::where('highlight', 1)->where('status', 1)->paginate(6);
        return view('front.menulist.trekhighlight', $data);
    }

    public function trekdestination()
    {
        $data['destinations'] = Destination::where('status', 1)->orderBy('order_by', 'asc')->paginate(6);
        return view('front.menulist.destinations', $data);

    }

    public function tripDetails($slug)
    {
        $data = array();
        $singledata = Tour::where('slug', $slug)->first();
        if (empty($singledata)) {
            return redirect('/');
        }
        $data['singledata'] = $singledata;

        $begin_with = explode(' ', trim($singledata->title));
        $data['related_trips'] = Tour::where('title', 'LIKE', current($begin_with) . "%")->take(4)->get()->except($data['singledata']->id);
        $data['datepick'] = Fixeddeparture::get();
        $multi_image = $singledata->multiple_image_id;
        $data['multiple_images'] = $multi_image;
        if (isset($multi_image[0])) {
            $ogimage = Tour_multiple_image::where('id', current($multi_image))->first()->image_path ?? '';

        } else {
            $ogimage = $singledata->image;
        }

        $data['metaData'] = [
            'meta_title' => $singledata->meta_title ?? $singledata->title,
            'meta_keyword' => $singledata->meta_keyword,
            'meta_description' => $singledata->meta_description,
            'ogimage' => (!empty($ogimage)) ? $ogimage : settingsdata('logo'),
        ];
        return view('front.tours.tripdetails', $data);
    }

    //////use///
    public function tripBook(Request $request, $slug = null)
    {
        // dd($request->all());
        $startday = $request->day;
        $enddate = $request->last;
        $tour = Tour::where('slug', $slug)->first();
        $tours = Tour::where('status', 1)->get();
        // dd(  $tour);
        return view('front.tours.booking', compact('tour', 'startday', 'enddate', 'tours'));
    }

    public function frontbook(Request $request)
    {
        // dd($request->all());

        $tour_id = $request->tour_id;
        $tour_name = $request->tour_name;
        $carry_price = $request->carry_price;
        $duration = $request->duration;
        $departure_date = $request->departure_date;
        $tours = Tour::where('status', 1)->get();

        // duration
        // dd($tour_name);
        return view('front.tours.frontbook', compact('tour_id', 'tour_name', 'carry_price', 'duration', 'departure_date', 'tours'));
    }

    //////use///
    public function storecontact(Request $request)
    {
        // dd($request->all());
        $data = $request->except(['_token']);
        $details = [
            'website' => 'https://younghat.com/',
            'email' => $request->email,
            'name' => $request->fullname,
            'phone' => $request->phone,
            'address' => $request->address,
            'comments' => $request->comments,

            
            'body' => 'This is for testing email using smtp',
        ];

        Mail::to($request->email)->send(new \App\Mail\SendEmailTrip($details));
        // dd($request->all());
        Contact::create($data);
        return redirect()->back()->with('message', 'Contact Form has been Successfully Send! ');
    }

    //////use///
    public function tourlist(Request $request, $slug = null)
    {
        $tours = new Tour;
        $data = array();
        $start = 0;
        $limit = 15;
        $data['info'] = Destination::where('slug', $slug)->first();
        if (empty($data['info'])) {
            return redirect('/');
        }
        $destination_id = $data['info']->id;
        $data['tourlists'] = $tours->whereJsonContains('destinations_id', (string) $destination_id)->skip($start)->take($limit)->paginate(3);
        $singledata = $data['info'];
        $data['metaData'] = [
            'meta_title' => $singledata->meta_title ?? $singledata->title,
            'meta_keyword' => $singledata->meta_keyword,
            'meta_description' => $singledata->meta_description,
            'ogimage' => (!empty($singledata->image)) ? $singledata->image : settingsdata('logo'),
        ];
        return view('front.listing.triplist', $data, compact('start', 'limit', 'destination_id'));
    }

    //////use///
    public function activitielist($slug)
    {
        $tours = new Tour;
        $data = array();
        $data['info'] = Category::where('slug', $slug)->first();
        if (empty($data['info'])) {
            return redirect('/');
        }
        $categories_id = $data['info']->id;
        $singledata = $data['info'];
        $data['metaData'] = [
            'meta_title' => $singledata->meta_title ?? $singledata->title,
            'meta_keyword' => $singledata->meta_keyword,
            'meta_description' => $singledata->meta_description,
            'ogimage' => (!empty($singledata->image)) ? $singledata->image : settingsdata('logo'),
        ];
        return view('front.listing.list', $data, compact('categories_id'));
    }

    //////use///
    public function searchlist(Request $request)
    {
        $query = Tour::select('*')->where('status', 1);
        if (!empty($request->keyword)) {
            $query->where('title', 'LIKE', "%{$request->keyword}%");
        }
        if (!empty($request->days)) {
            if ($request->days == 1) {
                $query->where('days', '<=', 5)->where('days', '>', 1);
            } elseif ($request->days == 2) {
                $query->where('days', '<=', 10)->where('days', '>', 6);
            } elseif ($request->days == 3) {
                $query->where('days', '<=', 15)->where('days', '>', 10);
            } elseif ($request->days == 4) {
                $query->where('days', '<=', 20)->where('days', '>', 16);
            }

            // $query->where('days', 'LIKE', "%{$request->days}%");
        }
        if (!empty($request->destination)) {
            $dest = (int) $request->destination;
            $query->whereJsonContains('destinations_id', json_encode($dest));

        }
        if (!empty($request->activities)) {
            $activity = (int) $request->activities;
            $query->whereJsonContains('categories_id', json_encode($activity));
        }
        $search = $query->get();
        // dd($search);
        return view('front.searchpage', compact('search'));
    }

    public function categorylist(Request $request, $slug = null)
    {
        $blogs = new Blog;
        $data = array();
        $start = 0;
        $limit = 15;
        $data['info'] = Blogcategory::where('slug', $slug)->first();
        if (empty($data['info'])) {
            return redirect('/');
        }
        $category_id = $data['info']->id;
        $data['cat'] = Blog::where('category_id', $category_id)->where('status', 1)->where('post_type', 'blog')->skip($start)->take($limit)->get();
        // dd($data['cat']);
        $singledata = $data['info'];
        $data['metaData'] = [
            'meta_title' => $singledata->meta_title ?? $singledata->title,
            'meta_keyword' => $singledata->meta_keyword,
            'meta_description' => $singledata->meta_description,
            'ogimage' => (!empty($singledata->image)) ? $singledata->image : settingsdata('logo'),
        ];
        return view('front.blog.blogcategory', $data, compact('start', 'limit', 'category_id'));
    }

    public function tripBooking(Request $request)
    {
        // dd($request->all());
        $data = $request->except(['_token']);
        $details = [
            'website' => 'https://younghat.com/',
            'title' => 'Mail from ItSolutionStuff.com',
            'email' => $request->email,
            'tour_name' => $request->tour_id,

            'phone' => $request->phone,
            'body' => 'This is for testing email using smtp',
        ];

        Mail::to($request->email)->send(new \App\Mail\MyTestMail($details));
        Booking::create($data);

        return redirect()->back()->with('message', 'Form has been Successfully Send! ');
    }

    public function reviewstore(Request $request)
    {
        // $insertdata = $request->except(['_token']);
        $review = new Review();

        $review->tour_id = $request->tour_id;
        $review->rating = $request->rating;
        $review->name = $request->name;
        $review->description = $request->description;
        $review->status = 0;
        $review->save();
        return ['msg' => 'Review has Success'];
    }

    public function planTripSubmission(Request $request)
    {

        // dd($request->all());
        $insertdata = array(
            'first_name' => "young",
            'lastname' => 'hat',
            'contact' => "1111111111",
            'email' => "demo@gmail.com",
            'how_you_travelling' => $request->how_you_travelling,
            'arrival_date' => $request['arrival-date'],
            'arrivaldatetype' => $request->arrivaldatetype,
            'departure-date' => $request['departure-date'],
            'approximate-date' => $request['approximate-date'],
            'destination' => json_encode($request->destination),
            'trip' => '',
            'accommodation' => $request->accommodation,
            // 'budget_range'       => $request->budget_range,
            'budgettype' => json_encode($request->budgettype),
            'queries' => $request->anyquery,
            'information_giver' => $request->information_giver,
            'currentphase' => $request->currentphase,
            'lookingfor' => $request->lookingfor,

        );
        $details = [
            'website' => 'https://younghat.com/',
            'title' => "Plane Trip",
            'first_name' => "young",
            'lastname' => 'hat',
            'contact' => $request->contact,
            'email' => $request->email,
            'how_you_travelling' => $request->how_you_travelling,
            'arrival_date' => $request['arrival-date'],
            'arrivaldatetype' => $request->arrivaldatetype,
            'departure-date' => $request['departure-date'],
            'approximate-date' => $request['approximate-date'],
            'destination' => json_encode($request->destination),
            'trip' => '',
            'accommodation' => $request->accommodation,
            // 'budget_range'       => $request->budget_range,
            'budgettype' => $request->budgettype,
            'queries' => $request->anyquery,
            'information_giver' => $request->information_giver,
            'currentphase' => $request->currentphase,
            'lookingfor' => $request->lookingfor,
        ];

        // Mail::to($request->email)->send(new \App\Mail\SendPlanEmail($details));
        // dd($request->all());
        PlanningATrip::create($insertdata);
        return redirect()->back()->with('success', 'Successfull!  We will inform you soon');
    }

    public function trekslist()
    {
        $treks = Category::where('status', 1)->where('show_infront', 1)->paginate(6);
        return view('front.menulist.treks', compact('treks'));

    }

    public function nepalTour(Request $request)
    {
        $alldest = Destination::where('show_on_menu', 1)->where('status', 1)->first();
        $nepaltour = Tour::whereJsonContains('destinations_id', json_encode($alldest->id))->where('status', 1)->latest()->paginate(6);
        return view('front.menulist.nepaltreks', compact('nepaltour'));
    }
    public function subContinent(Request $request)
    {
        $subcontinent = Destination::where('show_on_menu', 1)->where('status', 1)->get();
        return view('front.menulist.subcontinent', compact('subcontinent'));
    }

    public function bookNow(Request $request)
    {
        // dd($request->all());
        $all = new Booking();

        // use for tour name
        $all->name = $request->tour_name;
        // $all->middle_name = $request->tour_name;

        $all->tour_id = $request->tour_id;
        $all->travellingdate = $request->departure_date;
        $all->no_of_people = $request->no_of_people . '' . $request->discount_applied;
        // $all->no_of_people = $request->discount_applied;

        $all->departureprice = $request->price;
        $all->save();
        // return redirect()->back()->with('success', 'Successfull!  We will inform you soon');
        return ['sucessmsg' => 'Form has been Success'];
    }

    public function getTrekFromDestination(Request $request)
    {
        $slug = $request->destination_id;
        $activities = Category::where('status', 1)->where('destination_id', $slug)->pluck('title', 'id');
        if ($activities) {
            echo json_encode($activities);
        } else {
            echo "No data found";
        }
    }

}
