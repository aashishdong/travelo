<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Tour;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index()
    {
        $data['enquries'] = array();
        $data['heads']   = [
            'SN',
            'Tour',
            'Question By',
            'Question',
            'phone',


            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['enquries'],
            'order'      => [[1, 'asc']],
            "columns"    => [
                ["data" => "id"],
                ["data" => "tour_id"],
                ["data" => "name"],
                ["data" => "question"],
                ["data" => "phone"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable"  => false,
            'aTargets'   => [3],
            'paging'     => true,

            'ajax'       => [
                'url'     => route('admin.enquiry.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('enquiry.index', $data);
    }

    public function getData(Request $request)
    {
        $array   = array();
        $data    = [];
        $alldata = Enquiry::where('name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();

        $alldata_count = Enquiry::count();
        if (isset($request->search) && !empty($request->search)) {
           
            $alldata_count = Enquiry::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="view/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-eye"></i>
            </a>';
            // $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            // <i class="fa fa-lg fa-fw fa-trash"></i>
            // </a>';
            $array[$key]['id']   = $key + 1;
            $array[$key]['tour_id'] = (isset($val->tour->title))?$val->tour->title:"";
            $array[$key]['name'] = $val->name;
            $array[$key]['question'] = $val->question;
            $array[$key]['phone'] = $val->phone;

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
        $enquiry = Enquiry::with('tour')->find($id);
        return view('enquiry.enquirydetail',compact('enquiry'));
       
    }

}

