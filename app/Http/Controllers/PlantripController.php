<?php

namespace App\Http\Controllers;

use App\Models\PlanningATrip;
use Illuminate\Http\Request;
use Mail;

class PlantripController extends Controller
{

	public function index(){
        // print_r(PlanningATrip::all());exit;
		 $data['trips'] = array();
        $data['heads']      = [
            'SN',
            'Name',
            'Travelling By',
            'Budget Range',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['trips'],
            'order'      => [[1, 'asc']],
            "columns"    => [
                ["data" => "id"],
                ["data" => "first_name"],
                ["data" => "how_you_travelling"],
                ["data" => "budget_range"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable"  => false,
            'aTargets'   => [3],
            'paging'     => true,

            'ajax'       => [
                'url'     => route('admin.trips.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('trip.index', $data);
	}
	 public function getData(Request $request){
    	$array         = array();
        $data          = [];
        $alldata       = PlanningATrip::orWhere('first_name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = PlanningATrip::count();
        if (isset($request->search) && !empty($request->search)) {
            
            $alldata_count = PlanningATrip::where('first_name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
           
            $btnEdit = '<a href="show/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-eye"></i>
            </a>';
            // $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            // <i class="fa fa-lg fa-fw fa-trash"></i>
            // </a>';
           
            $array[$key]['id']    =  $key + 1;
            $array[$key]['first_name'] = $val->first_name;
            $array[$key]['how_you_travelling'] = $val->how_you_travelling;
            $array[$key]['budget_range'] = $val->budget_range;

            $array[$key]['action'] = '<nobr>' . $btnEdit . '</nobr>';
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

    public function show($id){
        $singledata = PlanningATrip::find($id);
        return view('trip.tripdetails',compact('singledata'));

    }

}