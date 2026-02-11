<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Http\Requests\DestinationRequest;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['destinations'] = array();
        $data['heads'] = [
            'SN',
            'Title',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['destinations'],
            'order'      => [[1, 'asc']],
            "columns"    => [
                ["data" => "id"],
                ["data" => "title"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable"  => false,
            'aTargets'   => [3],
            'paging'     => true,

            'ajax'       => [
                'url'     => route('admin.destination.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('destination.index', $data);
    }

    public function getData(Request $request){
          $array       = array();
        $data        = [];
        $alldata       = Destination::where('title','LIKE',"%".$request->search['value']."%")->offset($request->start)->limit($request->length)->orderBy('order_by','asc')->orderBy('id',$request->order[0]['dir'])->get();
        $alldata_count = Destination::count();
        if(isset($request->search) && !empty($request->search)){
            
             $alldata_count = Destination::where('title','LIKE',"%".$request->search['value']."%")->count();
        }
       
        
        foreach ($alldata as $key => $room) {
            $btnEdit = '<a href="edit/' . $room->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/' . $room->id . '")"  id="delete" onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            <i class="fa fa-lg fa-fw fa-trash"></i>
            </a>';
            $array[$key]['id']      =  $key + 1;
            $array[$key]['title'] = $room->title;
           
            $array[$key]['action']  = '<nobr>' . $btnEdit . $btnDelete . '</nobr>';
        }

       
        $data['iTotalRecords']        = $alldata_count;
      
        $data['paging']        = true;
        $data['searching']        = true;
        $data['scrollY']        = 100;
        $data['scrollX']        = 100;
      
        $data['iTotalDisplayRecords'] = $alldata_count;
         $data['response']             = $array;
        // $data['iTotalDisplayRecords'] = 2;
        return json_encode($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      return view('destination.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DestinationRequest $request)
    {
        $insertdata = $request->except('_token','image');
        // if($request->description){
        //     $insertdata['description'] = storeSummernote($request->description);
        // }
        if(!empty($request->image)){
         $insertdata['image'] = upload_image_destination($request->image);
         }
        $insert = Destination::create($insertdata);
        $request->session()->flash('success', 'Destination created successfully!');
        return redirect()->route('admin.destination.edit',$insert->id);
       
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
    $data = array();
       $data['singledata'] = Destination::findOrFail($id);
      
       return view('destination.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DestinationRequest $request, $id)
    {
        $updatedata = $request->except('_token','image','previous_image');
        // if($request->description){
        //     $insertdata['description'] = storeSummernote($request->description);
        // }
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_destination($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
        $updatedata['status'] = (isset($request->status))?1:0;
        
        Destination::where('id',$id)->update($updatedata);
        $request->session()->flash('success', 'Destination update successfully!');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        Destination::where('id',$id)->delete();
        $request->session()->flash('success', 'Destination delete successfully!');
        return redirect()->back();
    }
}
