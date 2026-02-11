<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Teamcategory;
use Illuminate\Http\Request;

class TeamController extends Controller
{

    public function index()
    {
        $data['teams'] = array();
        $data['heads'] = [
            'SN',
            'Name',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['teams'],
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
                'url'     => route('admin.teams.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('team.index', $data);
    }

    public function getData(Request $request){
    	$array         = array();
        $data          = [];
        $alldata       = Team::where('name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Team::count();
        if (isset($request->search) && !empty($request->search)) {
            
            $alldata_count = Team::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {

          
            $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/'.$val->id.'" id="delete" onclick="return myConfirm();"  data-id="'.$val->id.'" class="btn btn-xs btn-default text-danger mx-1 shadow delete_tour" title="Delete">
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

    public function create()
    {
        $data =array();
        $data['teamcategories'] = Teamcategory::where('status',1)->get();
        return view('team.create',$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'designation' => 'required',
        ]);
        $insertupdatedata = $request->except('_token', 'image');
        if (!empty($request->image)) {
            $insertupdatedata['image'] = upload_image_team($request->image);
        }
        $insertupdatedata['status'] = $request->status ?? 0;
        $insertupdatedata['is_expert'] = $request->is_expert ?? 0;
        Team::create($insertupdatedata);
        return redirect()->back()->with('success', 'Successfully created');
    }
    public function edit($id){
    	$data =array();
        $data['teamcategories'] = Teamcategory::where('status',1)->get();
    	$data['singledata'] = Team::findOrFail($id);
    	return view('team.edit',$data);
    }

    public function update(Request $request,$id){
    	$insertupdatedata = $request->except('_token', 'image','previous_image');
        if (!empty($request->image)) {
            $insertupdatedata['image'] = upload_image_team($request->image);
        }else{
        	$insertupdatedata['image'] = $request->previous_image;
        }
        $insertupdatedata['status'] = $request->status ?? 0;
        $insertupdatedata['is_expert'] = $request->is_expert ?? 0;
        Team::where('id',$id)->update($insertupdatedata);
        return redirect()->back()->with('success', 'Successfully update');
    }

    public function delete($id){
    	Team::where('id',$id)->delete();
    	 return redirect()->back()->with('success', 'Successfully delete');
    }

    public function categoryCreate(){
        return view('team.categoryCreate');
    }

    public function categoryStore(Request $request){
         $insertupdatedata = $request->except('_token');
        
        $insertupdatedata['status'] = $request->status ?? 0;
        Teamcategory::create($insertupdatedata);
        return redirect()->back()->with('success', 'Successfully created');
    }
    public function categoryList(){
        $data['teamcategories'] = array();
        $data['heads'] = [
            'SN',
            'Name',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['teamcategories'],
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
                'url'     => route('admin.teamcategory.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('team.categorylist', $data);
    }

    public function categorygetData(Request $request){

        $array         = array();
        $data          = [];
        $alldata       = Teamcategory::where('name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Teamcategory::count();
        if (isset($request->search) && !empty($request->search)) {
            
            $alldata_count = Teamcategory::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {

          
            $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/'.$val->id.'" id="delete"  onclick="return myConfirm();" data-id="'.$val->id.'" class="btn btn-xs btn-default text-danger mx-1 shadow delete_tour" title="Delete">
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

    public function categoryEdit($id){
            $data =array();
    
        $data['singledata'] = Teamcategory::findOrFail($id);
        return view('team.categoryedit',$data);
    }
    public function categoryUpdate(Request $request, $id){
        $insertupdatedata = $request->except('_token');
        
        $insertupdatedata['status'] = $request->status ?? 0;
        Teamcategory::where('id',$id)->update($insertupdatedata);
        return redirect()->back()->with('success', 'Successfully update');
    }

    public function categoryDelete($id){
        Teamcategory::where('id',$id)->delete();

         return redirect()->back()->with('success', 'Successfully deleted');
    }

}
