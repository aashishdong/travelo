<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Destination;

class CategoryController extends Controller
{
    public function index()
    {
        $data['categories'] = array();
        $data['heads']      = [
            'SN',
            'Title',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['categories'],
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
                'url'     => route('admin.categories.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        // dd($data);
        return view('category.index', $data);
    }

    public function getData(Request $request)
    {
        $array         = array();
        $data          = [];
        $alldata       = Category::where('title', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Category::count();
        if (isset($request->search) && !empty($request->search)) {
           
            $alldata_count = Category::where('title', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/' . $val->id . '")" id="delete"  onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            <i class="fa fa-lg fa-fw fa-trash"></i>
            </a>';
            $array[$key]['id']    = $key + 1;
            $array[$key]['title'] = $val->title;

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
        // dd($data);
        return json_encode($data);
    }

    public function create()
    {
        $destinations = Destination::select('id','title')->get();
       
        $categories = Category::select('id','title')->get();
        return view('category.create',compact('destinations','categories'));
    }

    public function store(CategoryRequest $request)
    {
       
        $insertdata          = $request->except(['_token', 'image']);
        if(!empty($request->image)){
         $insertdata['image'] = upload_image_category($request->image);
         }
         if(!empty($request->image)){
         $insertdata['category_icon'] = upload_image_category($request->category_icon);
         }
          $insertdata['status'] = (isset($request->status))?1:0;
          $insertdata['show_infront'] = (isset($request->show_infront))?1:0;
          $insertdata['footerstatus'] = (isset($request->footerstatus))?1:0;
        $insert = Category::create($insertdata);


        $request->session()->flash('success', 'Category created successfully!');
        return redirect()->route('admin.categories.edit',$insert->id);

    }

    public function edit($id){
       
        $data = array();
       $data['singledata'] = Category::findOrFail($id);
      $data['destinations'] = Destination::select('id','title')->get();
      $data['categories'] = Category::select('id','title')->get();
       return view('category.edit',$data);
    }

    public function update(Request $request,$id){
       
        $updatedata = $request->except(['_token','image','previous_image','previous_cat_icon']);
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_category($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
        if(!empty($request->category_icon)){
            $updatedata['category_icon'] = upload_image_category($request->category_icon);
        }else{
            $updatedata['category_icon'] = $request->previous_cat_icon;
        }
         $updatedata['status'] = (isset($request->status))?1:0;
          $updatedata['show_infront'] = (isset($request->show_infront))?1:0;
          $updatedata['footerstatus'] = (isset($request->footerstatus))?1:0;

        Category::where('id',$id)->update($updatedata);

        $request->session()->flash('success', 'Category updated successfully!');
        return redirect()->back();
       
    }

    public function destroy(Request $request, $id){
        Category::where('id',$id)->delete();
        $request->session()->flash('success', 'Category deleted successfully!');
        return redirect()->back();

    }
}
