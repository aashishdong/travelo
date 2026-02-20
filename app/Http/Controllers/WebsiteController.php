<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\FlightMenu;
use App\Models\FlightMenuu as ModelsFlightMenuu;
use App\Models\NavigationMenu;
use App\Models\NavigationMenuu as ModelsNavigationMenuu;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Tour;

class WebsiteController extends Controller
{   
// public function index()
     // {
     //      // dd('da');
     //      $data['destinations'] = Destination::get();
     //      $data['categories'] = Category::get();
     //      $data['tours'] = Tour::get();
     //      $data['blogs'] = Blog::get();
     //      $data['testimonials'] = Testimonial::get();
     //      $data['teams'] = Team::get();
     //      $data['navigation_menus'] = NavigationMenu::get();

     //      // return view('website.extend.home', $data);
     //      return view('website.try',$data);
     // $data['flightMenus'] = FlightMenu::where('parent_id', 2)->where('is_active', 1)->get();
     // $data['navbars'] = NavigationMenu::whereNull('parent_id')->where('is_Active', 1)->get();
     // // where('parent_id', null)->where('is_active', 1)->
// }
public function index()
     {
          $data['flightMenus']=ModelsFlightMenuu::where('parent_id',1)->where('is_active',1)->get();
          $data['navigationMenus']=ModelsNavigationMenuu::wherenull('parent_id')->where('is_active',1)->get();

          return view('website.try2', $data);
     }

     public function category_show($id)
     {
          // dd($id);
          $cs = Category::findorfail($id);
          // return view('website.category.categoryshow',compact('cs'));
     }
     public function tour_show($id)
     {
          // dd($id);
          $ts = Tour::findorfail($id);
          return view('website.tour.show', compact('ts'));
     }
     public function home_one()
     {
          return view('website.extend.home-one');
     }
     public function home_hotel()
     {
          return view('website.extend.home-hotel');
     }
     public function home_flight()
     {
          return view('website.extend.home-flight');
     }
     public function home_activity()
     {
          return view('website.extend.home-activity');
     }
     public function destination()
     {
          $data['destinations'] = Destination::get();
          return view('website.destination.index', $data);
     }
     public function destination_show($id)
     {
          $ds = Destination::findorfail($id);
          return view('website.destination.show', compact('ds'));
     }
     public function blog_show($id)
     {
          $bs = Blog::findorfail($id);
          return view('website.blog.show', compact('bs'));
     }
}
