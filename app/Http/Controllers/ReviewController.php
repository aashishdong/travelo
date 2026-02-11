<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TripReview;
use Illuminate\Http\Request;
use Image;

class ReviewController extends Controller
{
    public function index()
    {
        $data['reviews'] = array();
        $data['heads']   = [
            'SN',
            'Name',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['reviews'],
            'order'      => [[1, 'asc']],
            "columns"    => [
                ["data" => "id"],
                ["data" => "name"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable"  => false,
            'aTargets'   => [3],
            'paging'     => true,

            'ajax'       => [
                'url'     => route('admin.review.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('review.index', $data);
    }

    public function getData(Request $request)
    {
        $array   = array();
        $data    = [];
        $alldata = Review::offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();

        $alldata_count = Review::count();
        if (isset($request->search) && !empty($request->search)) {
            $alldata       = Review::where('name', 'LIKE', "%" . $request->search['value'] . "%")->orderBy('id', $request->order[0]['dir'])->get();
            $alldata_count = Review::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            <i class="fa fa-lg fa-fw fa-trash"></i>
            </a>';
            $array[$key]['id']   = $key + 1;
            $array[$key]['name'] = $val->name;

            $array[$key]['action'] = '<nobr>' . $btnEdit . $btnDelete . '</nobr>';
        }

        $data['iTotalRecords'] = $alldata_count;

        $data['paging']    = true;
        $data['searching'] = true;
        $data['scrollY']   = 100;
        $data['scrollX']   = 100;

        $data['iTotalDisplayRecords'] = $alldata_count;
        $data['response']             = $array;
        // $data['iTotalDisplayRecords'] = 2;

        return json_encode($data);
    }

    public function create()
    {
        $data=[];
        $data['tours'] = Tour::all();
        return view('review.create',$data);
    }

    public function store(Request $request)
    // public function store(ReviewRequest $request)
    {
        // dd($request->all());
        $insertdata = $request->except(['_token']);
        if(!empty($request->image)){
            $insertdata['image'] = upload_image_review($request->image);
            }
        // $insertdata['image'] = upload_image_team($request->image);
        $insertdata['status'] =0;
        Review::create($insertdata);
        $request->session()->flash('success', 'Review created successfully!');
        return redirect()->back();
    }

    public function edit($id){
        $data =array();
        $data['tours'] = Tour::all();
        $data['singledata'] = Review::findOrFail($id);
        return view('review.edit',$data);

    }

    public function update(Request $request,$id){
        $updatedata = $request->except(['_token']);
        $review = Review::find($id);
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_review($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
        // if(!empty($request->image)){
        //     $updatedata['image'] = $this->resizeImagePost($request->image);
        // }else{
        //     $updatedata['image'] = $review->image;
        // }
         $updatedata['status'] = (isset($request->status))?1:0;
        $review->update($updatedata);

        $request->session()->flash('success', 'Review updated successfully!');
        return redirect()->back();
       
    }

    public function destroy(Request $request, $id){
        Review::where('id',$id)->delete();
        $request->session()->flash('success', 'Review deleted successfully!');
        return redirect()->back();

    }

    public function trip_reviews(){
        $data['reviews'] = array();
        $data['heads']   = [
            'SN',
            'Name',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['reviews'],
            'order'      => [[1, 'asc']],
            "columns"    => [
                ["data" => "id"],
                ["data" => "name"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable"  => false,
            'aTargets'   => [3],
            'paging'     => true,

            'ajax'       => [
                'url'     => route('admin.tripreviews.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('review.tripreviews', $data);
    }

    public function getTripReviews(Request $request){
          $array   = array();
        $data    = [];
        $alldata = TripReview::where('name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();

        $alldata_count = TripReview::count();
        if (isset($request->search) && !empty($request->search)) {
            
            $alldata_count = TripReview::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="view/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-eye"></i>
            </a>';
            $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            <i class="fa fa-lg fa-fw fa-trash"></i>
            </a>';
            $array[$key]['id']   = $key + 1;
            $array[$key]['name'] = $val->name;

            $array[$key]['action'] = '<nobr>' . $btnEdit . $btnDelete . '</nobr>';
        }

        $data['iTotalRecords'] = $alldata_count;

        $data['paging']    = true;
        $data['searching'] = true;
        $data['scrollY']   = 100;
        $data['scrollX']   = 100;

        $data['iTotalDisplayRecords'] = $alldata_count;
        $data['response']             = $array;
        // $data['iTotalDisplayRecords'] = 2;

        return json_encode($data);
    }

    public function TripReviewView($id){
        $data =  array();
        $data['singledata'] = TripReview::find($id);
        return view('review.tripReviewView',$data);
    }
    public function TripReviewVerify(Request $request){
        $tripreview = TripReview::find($request->id);
        $tripreview->verified = $request->status;
        $tripreview->save();
    }

    public function resizeImagePost($image)
    {
     
  
        // $image = $request->file('image');
        $input['imagename'] = time().'.'.$image->extension();
     
        $destinationPath = $this->get_file_path('review');
        $img = Image::make($image);
        $img->resize(200, 200, function ($constraint) {
            $constraint->aspectRatio();
        })->resizeCanvas(200, 200)->save($destinationPath.'/'.$input['imagename']);
        
        // $destinationPath = $this->get_file_path('review');
        // $img->move($destinationPath, $input['imagename']);
   
        return '/uploads/review/' .$input['imagename'];
    }

    function get_file_path($folder_name)
    {

        $path = storage_path('app/public/uploads/'). $folder_name;

        \File::makeDirectory($path, $mode = 0777, true, true);

        return $path;
    }

}
