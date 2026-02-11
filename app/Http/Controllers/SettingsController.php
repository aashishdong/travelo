<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
    // dd('hi');

        $data                 = array();
        $data['tours'] = Tour::where('status',1)->get();
        $alldata              = Setting::get()->toArray();
        $data['arrangeddata'] = array_column($alldata, 'value', 'name');


        return view('settings.index', $data);
    }

    public function update(Request $request)
    {

        $updatedata = $request->except(['_token', 'logo', 'previous_logo', 'banner_image']);

        $updatedata['team_banner_image'] = '';
        if (isset($request->previous_team_banner)) {
            $updatedata['team_banner_image'] = $request->previous_team_banner;
        }
        if (!empty($request->team_banner_image)) {

            $updatedata['team_banner_image'] = upload_image_team($request->team_banner_image);
        }

        $updatedata['logo'] = '';
        if (isset($request->previous_logo)) {
            $updatedata['logo'] = $request->previous_logo;
        }
        if (!empty($request->logo)) {

            $updatedata['logo'] = upload_logo($request->logo);
        }
        
        $updatedata['experience_logo'] = '';
        if (isset($request->previous_experience_logo)) {
            $updatedata['experience_logo'] = $request->previous_experience_logo;
        }
        if (!empty($request->experience_logo)) {

            $updatedata['experience_logo'] = upload_logo($request->experience_logo);
        }


        $updatedata['banner_image'] = '';
        if (isset($request->previous_banner_logo)) {
            $updatedata['banner_image'] = $request->previous_banner_logo;
        }
        if (!empty($request->banner_image)) {

            $updatedata['banner_image'] = upload_logo($request->banner_image);
        }

        $updatedata['testimonial_image'] = '';
        if (isset($request->previous_testimonial_image)) {
            $updatedata['testimonial_image'] = $request->previous_testimonial_image;
        }
        if (!empty($request->testimonial_image)) {

            $updatedata['testimonial_image'] = upload_logo($request->testimonial_image);
        }
        if (!empty($request->og_image)) {

            $updatedata['og_image'] = upload_logo($request->og_image);
        }
        if (!empty($request->twitter_image)) {

            $updatedata['twitter_image'] = upload_logo($request->twitter_image);
        }

        $updatedata['breadcrumbs_image'] = '';
        if (isset($request->previous_breadcrumbs_image)) {
            $updatedata['breadcrumbs_image'] = $request->previous_breadcrumbs_image;
        }
        if (!empty($request->breadcrumbs_image)) {

            $updatedata['breadcrumbs_image'] = upload_logo($request->breadcrumbs_image);
        }

        foreach ($updatedata as $key => $data) {
            Setting::updateOrCreate(
                ['name' => $key],
                ['value' => $data],
            );
        }

        $request->session()->flash('success', 'Setting updated successfully!');
        return redirect()->back();
    }

}
