<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Testimonial;

class TestimonialController extends Controller
{

	public function index(){
			 $data['testimonials'] = array();
		    $data['heads']      = [
		        'SN',
		        'Name',

		        ['label' => 'Actions', 'no-export' => true, 'width' => 5],
		    ];

		    $data['config'] = [
		        'data'       => $data['testimonials'],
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
		            'url'     => route('admin.testimonial.ajaxlist'),
		            "dataSrc" => "response",
		        ],
		    ];
		    return view('testimonial.index', $data);
	}

	public function getData(Request $request){
		$array         = array();
	    $data          = [];
	    $alldata       = Testimonial::offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
	    $alldata_count = Testimonial::count();
	    if (isset($request->search) && !empty($request->search)) {
	        $alldata       = Testimonial::where('name', 'LIKE', "%" . $request->search['value'] . "%")->orderBy('id', $request->order[0]['dir'])->get();
	        $alldata_count = Testimonial::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
	    }

	    foreach ($alldata as $key => $val) {
	        $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
	        <i class="fa fa-lg fa-fw fa-pen"></i>
	        </a>';
	        $btnDelete = '<a href="delete/' . $val->id . '")" id="delete"  onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
	        <i class="fa fa-lg fa-fw fa-trash"></i>
	        </a>';
	        $array[$key]['id']    =  $key + 1;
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

	public function create(){
		return view('testimonial.create');
	}

	public function store(Request $request){
		$insertdata = $request->except(['_token','image']);
		if(!empty($request->image)){
		 $insertdata['image'] = upload_image_testimonial($request->image);
		 }
		$insertdata['status'] = (isset($request->status))?1:0;
		
		Testimonial::create($insertdata);
		 $request->session()->flash('success',' Created successfully!');
		return redirect()->back();

	}


    public function edit($id){
    	$data =array();
    	// $data['destinations'] = Destination::where('status',1)->get();
    	// $data['categories'] = Category::where('status',1)->get();
    	$data['singledata'] = Testimonial::findOrFail($id);
    	return view('testimonial.edit',$data);

    }

    public function update(Request $request,$id){
    	$updatedata = $request->except(['_token','image','previous_image']);
    	
    	 if(!empty($request->image)){
    	     $updatedata['image'] = upload_image_testimonial($request->image);
    	 }else{
    	     $updatedata['image'] = $request->previous_image;
    	 }
    	$updatedata['status'] = (isset($request->status))?1:0;
    	
    	Testimonial::where('id',$id)->update($updatedata);
    	 $request->session()->flash('success',' Updated successfully!');
    	return redirect()->back();

    }

    public function delete(Request $request,$id){
    	Testimonial::where('id',$id)->delete();
    	 $request->session()->flash('success',' Deleted successfully!');
    	return redirect()->back();
    }

}