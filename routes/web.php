<?php

use App\Http\Controllers\FlightController;
use App\Http\Controllers\NavigationController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
@include 'routes2.php';

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

// Route::get('/', function () {
//     return view('index');
// });
Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});
// Route::get('test/email', function(){
  
// 	$send_mail = 'ashishkhinju123456789@gmail.com';
  
//     dispatch(new App\Jobs\SendEmailJob($send_mail));
  
//     dd('send mail successfully !!');
// });



Auth::routes();

Route::get('/ad', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    //destination
    Route::get('destination/create', [App\Http\Controllers\DestinationController::class, 'create'])->name('admin.destination.create');
    Route::post('destination/store', [App\Http\Controllers\DestinationController::class, 'store'])->name('admin.destination.store');
    Route::get('destinations/list', [App\Http\Controllers\DestinationController::class, 'index'])->name('admin.destination.list');
    Route::get('destination/getData', [App\Http\Controllers\DestinationController::class, 'getData'])->name('admin.destination.ajaxlist');
    Route::get('destinations/edit/{id}', [App\Http\Controllers\DestinationController::class, 'edit'])->name('admin.destination.edit');
    Route::post('destinations/update/{id}', [App\Http\Controllers\DestinationController::class, 'update'])->name('admin.destination.update');
    Route::get('destinations/delete/{id}', [App\Http\Controllers\DestinationController::class, 'destroy'])->name('admin.destination.delete');

    //Category
    Route::get('category/create', [App\Http\Controllers\CategoryController::class, 'create'])->name('admin.category.create');
    Route::post('category/store', [App\Http\Controllers\CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('categories/list', [App\Http\Controllers\CategoryController::class, 'index'])->name('admin.category.index');
    Route::get('categories/getData', [App\Http\Controllers\CategoryController::class, 'getData'])->name('admin.categories.ajaxlist');
    Route::get('categories/edit/{id}', [App\Http\Controllers\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('categories/update/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('admin.category.update');
    Route::get('categories/delete/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('admin.category.delete');

    //tour
    Route::get('tour/create', [App\Http\Controllers\TourController::class, 'create'])->name('admin.tour.create');
    Route::post('tour/store', [App\Http\Controllers\TourController::class, 'store'])->name('admin.tour.store');
    Route::get('tours/list', [App\Http\Controllers\TourController::class, 'index'])->name('admin.tour.index');
    Route::get('tours/getData', [App\Http\Controllers\TourController::class, 'getData'])->name('admin.tours.ajaxlist');
    Route::get('tours/edit/{id}', [App\Http\Controllers\TourController::class, 'edit'])->name('admin.tours.edit');
    Route::post('tour/update/{id}', [App\Http\Controllers\TourController::class, 'update'])->name('admin.tour.update');
    Route::get('tours/delete/{id}', [App\Http\Controllers\TourController::class, 'delete'])->name('admin.tour.delete');
    Route::post('ajax/tour/category/store', [App\Http\Controllers\TourController::class, 'categoryStoreAjax'])->name('admin.category.store.fromAjax');
    Route::post('tour/upload-multiple-image', [App\Http\Controllers\TourController::class, 'uploadMultipleImage'])->name('admin.add.tour.multipleimage');
    Route::post('tours/edit/upload-multiple-image', [App\Http\Controllers\TourController::class, 'uploadMultipleImage'])->name('admin.tour.multipleimage');
    Route::get('tours/multipleimage/delete', [App\Http\Controllers\TourController::class, 'deletemultipleImage'])->name('delete.tour.multiple.image');
    Route::get('tour/fixed_departure_date', [App\Http\Controllers\TourController::class, 'fixedDeparture'])->name('admin.fixedDeparture.create');
    Route::post('tour/fixed_departure_datpost/create', [App\Http\Controllers\TourController::class, 'fixedDepartureStore'])->name('admin.fixedDeparture.store');
    Route::get('tour/fixed_departure_date/list', [App\Http\Controllers\TourController::class, 'fixedDepartureList'])->name('admin.fixedDeparture.list');
     Route::get('tours/fixeddepartures/getData', [App\Http\Controllers\TourController::class, 'fixeddeparturesgetData'])->name('admin.tours.fixeddepartures.ajaxlist');
     Route::get('tour/fixed_departure_date/edit/{id}', [App\Http\Controllers\TourController::class, 'fixeddeparturesEdit'])->name('admin.tours.fixeddepartures.edit');
     Route::post('tour/fixed_departure_date/update/{id}', [App\Http\Controllers\TourController::class, 'fixeddeparturesUpdate'])->name('admin.tours.fixeddepartures.update');
     Route::get('tour/fixed_departure_date/delete/{id}', [App\Http\Controllers\TourController::class, 'fixeddeparturesDelete'])->name('admin.tours.fixeddepartures.delete');
     Route::get('tour/changehighlight', [App\Http\Controllers\TourController::class, 'changehighlight'])->name('admin.tour.hightlight');

    //FLIGHT
    Route::get('flights/list',[FlightController::class,'index'])->name('admin.flight');
    Route::get('flights/create',[FlightController::class,'create'])->name('admin.flights.create');
    Route::post('flights/store',[FlightController::class,'store'])->name('admin.flights.store');
    Route::get('flights/edit/{id}',[FlightController::class,'edit'])->name('admin.flights.edit');
    Route::post('flights/update/{id}',[FlightController::class,'update'])->name('admin.flights.update');







    //Navigation
    Route::get('navigations/list',[NavigationController::class,'index'])->name('admin.navigation');
    Route::get('navigation/create',[NavigationController::class,'create'])->name('admin.navigation.create');

    //blog
    Route::get('blog/create', [App\Http\Controllers\BlogController::class, 'create'])->name('admin.blog.create');
    Route::post('blog/store', [App\Http\Controllers\BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('blogs/list', [App\Http\Controllers\BlogController::class, 'index'])->name('admin.blog.index');
    Route::get('blogs/getData', [App\Http\Controllers\BlogController::class, 'getData'])->name('admin.blog.ajaxlist');
    Route::get('blog/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::post('blogs/update/{id}', [App\Http\Controllers\BlogController::class, 'update'])->name('admin.blogs.update');
    Route::get('blogs/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy'])->name('admin.blogs.delete');
    Route::get('blogs/categories/create', [App\Http\Controllers\BlogController::class, 'createCategory'])->name('admin.blog.category.create');
    Route::post('blog/category/store', [App\Http\Controllers\BlogController::class, 'storeCategory'])->name('admin.blog.category.store');
    Route::get('blogs/categories/list', [App\Http\Controllers\BlogController::class, 'getCategory'])->name('admin.blog.category.index');
    Route::get('blogs/categories/getData', [App\Http\Controllers\BlogController::class, 'getDataCat'])->name('admin.blog.categories.ajaxlist');
    Route::get('blogs/categories/edit/{id}', [App\Http\Controllers\BlogController::class, 'editcategory'])->name('admin.blog.categories.edit');
    Route::post('blogs/categories/update/{id}', [App\Http\Controllers\BlogController::class, 'updatecategory'])->name('admin.blog.categories.update');
    Route::get('blogs/categories/delete/{id}', [App\Http\Controllers\BlogController::class, 'deletecategory'])->name('admin.blog.categories.delete');

    //pages
     Route::get('page/create', [App\Http\Controllers\BlogController::class, 'create']);
     Route::get('page/list', [App\Http\Controllers\BlogController::class, 'index']);
     Route::get('page/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit'])->name('admin.blogs.edit');
     Route::get('page/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy']);

     //whr
     Route::get('whr/create', [App\Http\Controllers\BlogController::class, 'create']);
     Route::get('whr/list', [App\Http\Controllers\BlogController::class, 'index']);
     Route::get('whr/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit']);
     Route::get('whr/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy']);


     //csr
      Route::get('csr/create', [App\Http\Controllers\BlogController::class, 'create']);
     Route::get('csr/list', [App\Http\Controllers\BlogController::class, 'index']);
      Route::get('csr/edit/{id}', [App\Http\Controllers\BlogController::class, 'edit']);
      Route::get('csr/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy']);

    //settings
    Route::get('settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('admin.settings');
    Route::post('settings/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('admin.settings.update');

    //reviews
    Route::get('review/create', [App\Http\Controllers\ReviewController::class, 'create'])->name('admin.review.create');
    Route::post('review/store', [App\Http\Controllers\ReviewController::class, 'store'])->name('admin.review.store');
    Route::get('review/list', [App\Http\Controllers\ReviewController::class, 'index'])->name('admin.review.index');
    Route::get('review/getData', [App\Http\Controllers\ReviewController::class, 'getData'])->name('admin.review.ajaxlist');
    Route::get('review/edit/{id}', [App\Http\Controllers\ReviewController::class, 'edit'])->name('admin.review.edit');
    Route::post('review/update/{id}', [App\Http\Controllers\ReviewController::class, 'update'])->name('admin.review.update');
    Route::get('review/delete/{id}', [App\Http\Controllers\ReviewController::class, 'destroy'])->name('admin.review.delete');


    //tripreviews
    Route::get('trip-review/list', [App\Http\Controllers\ReviewController::class, 'trip_reviews'])->name('admin.trip.reviwes');
    Route::get('tripreview/getData', [App\Http\Controllers\ReviewController::class, 'getTripReviews'])->name('admin.tripreviews.ajaxlist');
    Route::get('trip-review/view/{id}', [App\Http\Controllers\ReviewController::class, 'TripReviewView'])->name('admin.tripreview.view');
    Route::get('trip-review/verify', [App\Http\Controllers\ReviewController::class, 'TripReviewVerify'])->name('trip.changeVerify');

    //newsletter
    Route::get('newsletter', [App\Http\Controllers\NewsletterController::class, 'index'])->name('newsletter');
    Route::post('newsletter/send', [App\Http\Controllers\NewsletterController::class, 'send'])->name('admin.newsletter.send');

    Route::get('testimonial/create',[App\Http\Controllers\TestimonialController::class,'create'])->name('testimonial.create');
    Route::post('testimonial/store',[App\Http\Controllers\TestimonialController::class,'store'])->name('admin.testimonial.store');
    Route::get('testimonial/list',[App\Http\Controllers\TestimonialController::class,'index'])->name('admin.testimonial.list');
    Route::get('testimonial/getData', [App\Http\Controllers\TestimonialController::class, 'getData'])->name('admin.testimonial.ajaxlist');
    Route::get('testimonial/edit/{id}', [App\Http\Controllers\TestimonialController::class, 'edit'])->name('admin.testimonial.edit');
    Route::post('testimonial/update/{id}', [App\Http\Controllers\TestimonialController::class, 'update'])->name('admin.testimonial.update');
    Route::get('testimonial/delete/{id}', [App\Http\Controllers\TestimonialController::class, 'delete'])->name('admin.testimonial.delete');

    Route::get('trip/list',[App\Http\Controllers\PlantripController::class,'index'])->name('admin.trip.list');
    Route::get('trip/getData',[App\Http\Controllers\PlantripController::class,'getData'])->name('admin.trips.ajaxlist');
    Route::get('trip/show/{id}',[App\Http\Controllers\PlantripController::class,'show'])->name('admin.trips.show');

    Route::get('enquiry/list',[App\Http\Controllers\EnquiryController::class,'index']);
    Route::get('enquiry/view/{id}', [App\Http\Controllers\EnquiryController::class, 'show'])->name('admin.enquiry.view');
    Route::get('enquiry/getData', [App\Http\Controllers\EnquiryController::class, 'getData'])->name('admin.enquiry.ajaxlist');
  
     Route::get('booking/list',[App\Http\Controllers\BookingController::class,'index']);
     Route::get('booking/getData', [App\Http\Controllers\BookingController::class, 'getData'])->name('admin.booking.ajaxlist');
     Route::get('booking/view/{id}', [App\Http\Controllers\BookingController::class, 'show'])->name('admin.booking.view');
     Route::post('verifybooking', [App\Http\Controllers\BookingController::class, 'verifybooking'])->name('admin.booking.verifybooking');

    Route::get('teams/create',[App\Http\Controllers\TeamController::class,'create'])->name('admin.team.create');
    Route::post('teams/store',[App\Http\Controllers\TeamController::class,'store'])->name('admin.team.store');
    Route::get('team/list',[App\Http\Controllers\TeamController::class,'index'])->name('admin.team.list');
     Route::get('team/getData',[App\Http\Controllers\TeamController::class,'getData'])->name('admin.teams.ajaxlist');
     Route::get('team/edit/{id}',[App\Http\Controllers\TeamController::class,'edit'])->name('admin.team.edit');
     Route::post('team/update/{id}',[App\Http\Controllers\TeamController::class,'update'])->name('admin.team.update');
     Route::get('team/delete/{id}',[App\Http\Controllers\TeamController::class,'delete'])->name('admin.team.delete');

     Route::get('team/category',[App\Http\Controllers\TeamController::class,'categoryCreate'])->name('admin.team.category');
     Route::post('team/category/store',[App\Http\Controllers\TeamController::class,'categoryStore'])->name('admin.team.categoryStore');
     Route::get('team/category/list',[App\Http\Controllers\TeamController::class,'categoryList'])->name('admin.team.category.list');
    Route::get('team/categorygetData',[App\Http\Controllers\TeamController::class,'categorygetData'])->name('admin.teamcategory.ajaxlist');
    Route::get('team/category/edit/{id}',[App\Http\Controllers\TeamController::class,'categoryEdit'])->name('admin.teamcategory.edit');
    Route::post('team/category/update/{id}',[App\Http\Controllers\TeamController::class,'categoryUpdate'])->name('admin.team.categoryUpdate');
    Route::get('team/category/delete/{id}',[App\Http\Controllers\TeamController::class,'categoryDelete'])->name('admin.team.categoryDelete');
});

Route::prefix('front')->group(function () {

Route::get('/',[App\Http\Controllers\FrontController::class,'index']);

Route::get('pay',[App\Http\Controllers\PayController::class,'create'])->name('paycard');

Route::get('tour/{slug}',[App\Http\Controllers\FrontController::class,'tripDetails'])->name('trip_detail');
Route::get('tripbooking/{slug}',[App\Http\Controllers\FrontController::class,'tripBook'])->name('trip_book');
Route::get('booking',[App\Http\Controllers\FrontController::class,'frontbook'])->name('frontbook');

Route::get('policy',[App\Http\Controllers\FrontController::class,'commonpage'])->name('policy');
Route::get('getDestinationFromAjax',[App\Http\Controllers\FrontController::class,'getDestinationFromAjax'])->name('getDestinationFromAjax');
Route::get('getPopularFromAjax',[App\Http\Controllers\FrontController::class,'getPopularFromAjax'])->name('getPopularFromAjax');


Route::post('booknow', [App\Http\Controllers\FrontController::class, 'bookNow'])->name('book_now');

// Route::post('sendnewsletter',[App\Http\Controllers\FrontController::class,'sendnewsletter'])->name('sendnewsletter');
// Route::get('loadMoreAjax',[App\Http\Controllers\FrontController::class,'tourlisting'])->name('loadMoreAjax');
// Route::post('contactus/send',[App\Http\Controllers\FrontController::class,'contactusajax'])->name('contactusajax');

Route::get('trek-from-destination', [App\Http\Controllers\FrontController::class, 'getTrekFromDestination'])->name('get.treks.from.destination');
Route::get('blog/{slug?}',[App\Http\Controllers\FrontController::class,'blogDetail'])->name('blog_detail');
Route::get('blogs',[App\Http\Controllers\FrontController::class,'blogs'])->name('blogs');
Route::get('flagship-trek',[App\Http\Controllers\FrontController::class,'trekHighlight'])->name('trekHighlight');
Route::get('trekdestination',[App\Http\Controllers\FrontController::class,'trekdestination'])->name('trekDestination');


Route::get('treks',[App\Http\Controllers\FrontController::class,'trekslist'])->name('trekslist');
Route::get('nepalTour',[App\Http\Controllers\FrontController::class,'nepalTour'])->name('nepalTour');
Route::get('subcontinent',[App\Http\Controllers\FrontController::class,'subContinent'])->name('subcontinent');
Route::get('team/{slug}',[App\Http\Controllers\FrontController::class,'teamDetail'])->name('team_detail');
Route::get('book/{slug}',[App\Http\Controllers\FrontController::class,'booking'])->name('booking');
Route::get('plan-trip',[App\Http\Controllers\FrontController::class,'bookTrip'])->name('plan-trip');
Route::post('planTripSubmission',[App\Http\Controllers\FrontController::class,'planTripSubmission'])->name('planTripSubmission');
Route::post('booking/store',[App\Http\Controllers\FrontController::class,'bookingStore'])->name('booking.store');
Route::get('search/tour',[App\Http\Controllers\FrontController::class,'searchlist'])->name('search.list');
Route::post('enquiryajax',[App\Http\Controllers\FrontController::class,'make_enquiry'])->name('enquiryajax');
Route::get('tripdestination/{slug}',[App\Http\Controllers\FrontController::class,'tourlist'])->name('trip_list');
Route::get('bloglist/{slug}',[App\Http\Controllers\FrontController::class,'categorylist'])->name('category_list');
Route::get('activities/{slug}',[App\Http\Controllers\FrontController::class,'activitielist'])->name('activit_list');
Route::get('{slug}',[App\Http\Controllers\FrontController::class,'slug'])->name('slug');
Route::post('contact',[App\Http\Controllers\FrontController::class,'storecontact'])->name('contact.store');
Route::get('trip/booking',[App\Http\Controllers\FrontController::class,'tripBooking'])->name('tripBooking');
Route::post('tripreview', [App\Http\Controllers\FrontController::class, 'reviewstore'])->name('trip.review.store');

});


require __DIR__ . '/website.php';
require __DIR__ . '/website2.php';
require __DIR__ . '/form.php';

