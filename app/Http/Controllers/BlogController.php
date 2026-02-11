<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
         $post_type = (isset($request->post_type))?$request->post_type:'blog';

        $data['blogs'] = array();
        $data['heads']      = [
            'SN',
            'Title',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['blogs'],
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
                'data'   => ['post_type'=>$post_type],
                'url'     => route('admin.blog.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        $data['title'] = (isset($request->post_type))?$request->post_type:'Blog';
       
        return view('blog.index', $data);
    }

    public function getData(Request $request)
    {
       
        $array         = array();
        $data          = [];
        $alldata       = Blog::where('post_type',$request->post_type)->where('title', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('order_num','asc')->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Blog::where('post_type',$request->post_type)->count();
        if (isset($request->search) && !empty($request->search)) {
           
            $alldata_count = Blog::where('post_type',$request->post_type)->where('title', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }


        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="'. url('admin/'.$val->post_type.'/edit/'.$val->id.'?post_type='.$val->post_type).'" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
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
        return json_encode($data);
    }

    public function create(Request $request)
    {
      
        $data=array();
        $data['title'] = (isset($request->post_type))?$request->post_type:'blog';
        $data['post_type'] = (isset($request->post_type))?$request->post_type:'blog';
        $data['url'] = route('admin.blog.store');
        $data['categories'] = Blogcategory::all();
        return view('blog.create',$data);
    }

    public function store(BlogRequest $request)
    {
        $insertdata          = $request->except(['_token', 'image']);
        if(!empty($request->description)){
        // $insertdata['description'] = storeSummernote($request->description);
        }
        if(!empty($request->image)){
         $insertdata['image'] = upload_image_blog($request->image);
         }
         if(!empty($request->inner_image)){
         $insertdata['inner_image'] = upload_image_blog($request->inner_image);
         }
         
        $insert = Blog::create($insertdata);

        

        $request->session()->flash('success', ucfirst($request->post_type).' created successfully!');
       
        return redirect('admin/'.$request->post_type.'/edit/'.$insert->id.'?post_type='.$request->post_type);

    }

    public function edit(Request $request,$id){
       
        $data = array();
        $data['title'] = (isset($request->post_type))?$request->post_type:'blog';
        $data['post_type'] = (isset($request->post_type))?$request->post_type:'blog';
        $data['url'] = route('admin.blog.store');
       
        $data['categories'] = Blogcategory::all();
       $data['singledata'] = Blog::findOrFail($id);
      
       return view('blog.edit',$data);
    }

    public function update(Request $request,$id){
        $updatedata = $request->except(['_token','image','previous_image','previous_inner_image']);
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_category($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
        if(!empty($request->inner_image)){
            $updatedata['inner_image'] = upload_image_category($request->inner_image);
        }else{
            $updatedata['inner_image'] = $request->previous_inner_image;
        }
         $updatedata['status'] = (isset($request->status))?1:0;
         $updatedata['is_slider'] = (isset($request->is_slider))?1:0;
        Blog::where('id',$id)->update($updatedata);

        $request->session()->flash('success', ucfirst($request->post_type).' updated successfully!');
        return redirect()->back();
       
    }

    public function destroy(Request $request, $id){
        Blog::where('id',$id)->delete();
        $request->session()->flash('success', 'Deleted successfully!');
        return redirect()->back();

    }

    public function createCategory(){
        return view('blog.create_category');
    }

    public function storeCategory(Request $request){
        $insertdata          = $request->except(['_token', 'image']);
        if(!empty($request->image)){
         $insertdata['image'] = upload_image_category($request->image);
         }
      
        $insert = Blogcategory::create($insertdata);

        $request->session()->flash('success', 'Category created successfully!');
        return redirect()->back();
    }

    public function getCategory(){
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
                'url'     => route('admin.blog.categories.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('blog.list_category', $data);
    }

    public function getDataCat(Request $request){
        $array         = array();
        $data          = [];
        $alldata       = Blogcategory::offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Blogcategory::count();
        if (isset($request->search) && !empty($request->search)) {
            $alldata       = Blogcategory::where('title', 'LIKE', "%" . $request->search['value'] . "%")->orderBy('id', $request->order[0]['dir'])->get();
            $alldata_count = Blogcategory::where('title', 'LIKE', "%" . $request->search['value'] . "%")->count();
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
        return json_encode($data);
    }

    public function editcategory($id){
       
         $data = array();
        $data['singledata'] = Blogcategory::findOrFail($id);
        
        return view('blog.edit_category',$data);
    }

    public function updatecategory(Request $request,$id){
        $updatedata = $request->except(['_token','image','previous_image']);
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_category($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
         $updatedata['status'] = (isset($request->status))?1:0;
        Blogcategory::where('id',$id)->update($updatedata);

        $request->session()->flash('success', 'Category updated successfully!');
        return redirect()->back();
    }

    public function deletecategory(Request $request,$id){
        Blogcategory::where('id',$id)->delete();
        $request->session()->flash('success', 'Category deleted successfully!');
        return redirect()->back();
    }
}
