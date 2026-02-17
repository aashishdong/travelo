<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Tour;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
     public function index()
     {

          $data['destinations'] = Destination::get();
          $data['categories'] = Category::get();
          $data['tours'] = Tour::get();
          $data['blogs'] = Blog::get();
          $data['testimonials'] = Testimonial::get();
          $data['teams'] = Team::get();
          return view('website.extend.home', $data);
     }
     public function category_show($id){
          // dd($id);
          $cs=Category::findorfail($id);
          return view('website.category.categoryshow',compact('cs'));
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
     public function destination_show($id)
     {
          $vs = Destination::findorfail($id);
          return view('website.destination.destination-show', compact('vs'));
     }
     public function blog_show($id){
          $bs = Blog::findorfail($id);
          return view('website.blog.showblog',compact('bs'));
     }
}
