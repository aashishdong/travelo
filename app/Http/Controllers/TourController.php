<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TourRequest;
use App\Models\Destination;
use App\Models\Category;
use App\Models\Tour;
use App\Models\TripReview;
use App\Models\Fixeddeparture;
use App\Models\Tour_multiple_image;



class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    	 $data['tours'] = array();
        $data['heads']      = [
            'SN',
            'Title',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data'       => $data['tours'],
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
                'url'     => route('admin.tours.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('tour.index', $data);

    }

    public function getData(Request $request){
    	$array         = array();
        $data          = [];
        $alldata       = Tour::where('title', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
        $alldata_count = Tour::count();
        if (isset($request->search) && !empty($request->search)) {
            
            $alldata_count = Tour::where('title', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {

             $highlight = ($val->highlight == 1)?'success':'danger';
            $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
            <i class="fa fa-lg fa-fw fa-pen"></i>
            </a>';
            $btnDelete = '<a href="#" id="delete" data-id="'.$val->id.'"  onclick="return myConfirm();" class="btn btn-xs btn-default text-danger mx-1 shadow delete_tour" title="Delete">
            <i class="fa fa-lg fa-fw fa-trash"></i>
            </a>';
            $btnHighlight = '<a href="#" id="'.$val->id.'" class="btn btn-xs btn-default text-'.$highlight.' mx-1 shadow passive" title="Highlight" onclick="return highlight(this);">
            <i class="fa fa-lg fa-fw fa-highlighter"></i>
            </a>';
            $array[$key]['id']    =  $key + 1;
            $array[$key]['title'] = $val->title;

            $array[$key]['action'] = '<nobr>' . $btnHighlight . $btnEdit . $btnDelete . '</nobr>';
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
    	$data =array();
    	$data['destinations'] = Destination::where('status',1)->get();
    	$data['categories'] = Category::where('status',1)->orderBy('order_num','asc')->get();
    	return view('tour.create',$data);
    }

    public function store(TourRequest $request){
        
        $shortcuts = array();
        $shortcuts['itenery']=$request->short_itenery;
        $shortcuts['includes']=$request->short_includes;
        $shortcuts['excludes']=$request->short_excludes;
        $daymeta = array();
        $daymeta['accommodation'] = json_encode($request->accommodation);
        $daymeta['meal'] = json_encode($request->meal);
        $daymeta['altitude'] = $request->altitude;
        $daymeta['distance'] = $request->distance;
        $daymeta['location'] = $request->location;
        $daymeta['grade'] = $request->grade;

        

    	$insertdata = array();

    	$insertdata['title'] = $request->title;
    	$insertdata['destinations_id'] = json_encode($request->destinations_id);
    	$insertdata['categories_id'] = json_encode($request->categories_id);
    	$insertdata['over_view'] = $request->over_view;
        // $insertdata['over_view'] = storeSummernote($request->over_view);

        $insertdata['start_at'] = $request->start_at;
        $insertdata['end_at'] = $request->end_at;
        $insertdata['transport'] = $request->transport;
        $insertdata['duration'] = $request->duration;
        $insertdata['trip_grade'] = $request->trip_grade;
        $insertdata['max_altitude'] = $request->max_altitude;
        // $insertdata['accomodation'] = json_encode($request->accommodation);
        if(!empty($request->image)){
            $insertdata['image'] = upload_image_tour($request->image);
        }
        if(!empty($request->map_image)){
            $insertdata['map_image'] = upload_image_tour($request->map_image);
        }
    	$insertdata['itineray'] = json_encode($request->itineray);
    	$insertdata['itineray_description'] = json_encode($request->itineray_description);
    	$insertdata['includes'] = json_encode($request->includes);
    	$insertdata['excludes'] = json_encode($request->excludes);
        $insertdata['highlights'] = json_encode($request->highlights);
    	$insertdata['terms_conditions'] = $request->terms_conditions;
    	// $insertdata['equipments'] = $request->equipments;
        $insertdata['useful_information'] = $request->useful_information;
    	$insertdata['faq'] =  json_encode($request->faq);
        $insertdata['faq_description'] =  json_encode($request->faq_description);
    	$insertdata['slug'] =$request->slug;
        $insertdata['meta_title'] =$request->meta_title;
        $insertdata['meta_keyword'] =$request->meta_keyword;
        $insertdata['meta_description'] =$request->meta_description;
        $insertdata['day_meta'] = json_encode($daymeta);
        $insertdata['days'] = $request->days;
        $insertdata['regular_price'] =$request->regular_price;
        $insertdata['offer_price'] = $request->offer_price;
        $insertdata['ratings'] = $request->ratings;
        $insertdata['address'] = $request->address;
        $insertdata['no_reviews'] = $request->no_reviews;
        $insertdata['video'] = $request->video;
        $insertdata['map_url'] = $request->map_url;
        $insertdata['imp_note'] = $request->imp_note;
        $insertdata['shortcuts'] = json_encode($shortcuts);

        if(isset($request->multiple_image_id)){
        // $insertdata['multiple_image_id'] = json_encode($request->multiple_image_id);
        $insertdata['multiple_image_id'] = $request->multiple_image_id;
         }
    	$insertdata['status'] = (isset($request->status))?$request->status:0;
        $insertdata['is_slider'] = (isset($request->is_slider))?$request->is_slider:0;
    	$insert = Tour::create($insertdata);
    	$request->session()->flash('success', 'Tour created successfully!');
        return redirect()->route('admin.tours.edit',$insert->id);
    }

    public function edit($id){
    	$data =array();
    	$data['destinations'] = Destination::where('status',1)->get();
    	$data['categories'] = Category::where('status',1)->orderBy('order_num','asc')->get();
    	$data['singledata'] = Tour::findOrFail($id);

        // $data['tour']=[];
        // $daymeta = json_decode($data['singledata']->day_meta);
        // // $data['tour']=$data['singledata']->title;
        // $data['itenary']=json_decode($data['singledata']->itineray);
        // dd($data['itenary']);


        // dd(json_decode($data['singledata']->itineray));
        // $array=$arr=[];
        // foreach (json_decode($data['singledata']->itineray) as $key => $itenary){

        //     if (!is_array($daymeta->accommodation)) {
        //         $accommodation = (array) json_decode($daymeta->accommodation);
        //     } else {
        //         $accommodation[$key + 1] = [];
        //     }
            
        //     if (!is_array($daymeta->meal)) {
        //         $meal = (array) json_decode($daymeta->meal);
        //     } else {
        //         $meal[$key + 1] = [];
        //     }

        //     if (!empty($daymeta) && isset($daymeta->accommodation[$key])) { 
        //         $arr['altidue']= $daymeta->altitude[$key];
        //         $arr['distance']= $daymeta->distance[$key];

        //       }

        //     $array[$itenary]=$arr;
        // }   
        // dd($array);


        
       
    	return view('tour.edit',$data);

    }

    public function update(TourRequest $request, $id){
        // print_r($request->faq_description);exit;
      
        $daymeta = array();
        $daymeta['accommodation'] =  json_encode($request->accommodation);
        $daymeta['meal'] = json_encode($request->meal);
        $daymeta['altitude'] = $request->altitude;
        $daymeta['distance'] = $request->distance;
        $daymeta['location'] = $request->location;
        $daymeta['grade'] = $request->grade;

       // print_r($daymeta);exit;
    	$updatedata = array();

    	$updatedata['title'] = $request->title;
    	$updatedata['destinations_id'] = json_encode($request->destinations_id);
    	$updatedata['categories_id'] = json_encode($request->categories_id);
    	
        $updatedata['over_view'] = $request->over_view;
        // $updatedata['over_view'] = storeSummernote($request->over_view);


        $updatedata['start_at'] = $request->start_at;
        $updatedata['end_at'] = $request->end_at;
        $updatedata['transport'] = $request->transport;
        $updatedata['duration'] = $request->duration;
        $updatedata['trip_grade'] = $request->trip_grade;
        $updatedata['max_altitude'] = $request->max_altitude;
        $updatedata['accomodation'] = $request->accomodation;
        if(!empty($request->image)){
            $updatedata['image'] = upload_image_tour($request->image);
        }else{
            $updatedata['image'] = $request->previous_image;
        }
        if(!empty($request->map_image)){
            $updatedata['map_image'] = upload_image_tour($request->map_image);
        }else{
            $updatedata['map_image'] = $request->previous_map_image;
        }


    	$updatedata['itineray'] = json_encode($request->itineray);
    	$updatedata['itineray_description'] = json_encode($request->itineray_description);
    	$updatedata['includes'] = json_encode($request->includes);
    	$updatedata['excludes'] = json_encode($request->excludes);
        $updatedata['highlights'] = json_encode($request->highlights);
    	$updatedata['terms_conditions'] = $request->terms_conditions;
    	// $updatedata['equipments'] = $request->equipments;
        $updatedata['useful_information'] = $request->useful_information;
    	$updatedata['faq'] =  json_encode($request->faq);
        $updatedata['faq_description'] =  json_encode($request->faq_description);
    	$updatedata['slug'] = $request->slug;
        $updatedata['meta_title'] =$request->meta_title;
        $updatedata['meta_keyword'] =$request->meta_keyword;
        $updatedata['meta_description'] =$request->meta_description;
        $updatedata['day_meta'] = json_encode($daymeta);
        $updatedata['days'] = $request->days;
        $updatedata['regular_price'] =$request->regular_price;
        $updatedata['offer_price'] = $request->offer_price;
        $updatedata['ratings'] = $request->ratings;
        $updatedata['address'] = $request->address;
        $updatedata['no_reviews'] = $request->no_reviews;
        $updatedata['video'] = $request->video;
        $updatedata['map_url'] = $request->map_url;
        $updatedata['imp_note'] = $request->imp_note;

         $shortcuts = array();
        $shortcuts['itenery']=$request->short_itenery;
        $shortcuts['includes']=$request->short_includes;
        $shortcuts['excludes']=$request->short_excludes;
        $updatedata['shortcuts'] = json_encode($shortcuts);

        if(isset($request->multiple_image_id)){
        $updatedata['multiple_image_id'] = $request->multiple_image_id;
         }
        
    	 $updatedata['status'] = (isset($request->status))?1:0;
         $updatedata['is_slider'] = (isset($request->is_slider))?$request->is_slider:0;
    	Tour::where('id',$id)->update($updatedata);
    	$request->session()->flash('success', 'Tour Updated successfully!');
        return redirect()->back();
    }

    public function delete(Request $request, $id){
    	Tour::where('id',$id)->delete();
    	$request->session()->flash('success', 'Tour deleted successfully!');
        return redirect()->back();
    }

    public function categoryStoreAjax(Request $request){

       $allrequestString = explode('&',$request->data);
       $newarray = array();
       foreach($allrequestString as $string){
        $value = explode('=',$string);
        $newarray[$value[0]] = $value[1]; 
       }
      


       $insert = Category::create([
        'title'=>$newarray['title'],
        'description'=>$newarray['description'],
        'excerpt'=>$newarray['excerpt'],
        'slug'=>$newarray['slug'],
        'meta_title'=>$newarray['meta_title'],
        'meta_description'=>$newarray['meta_description'],
        'meta_keyword'=>$newarray['meta_keyword'],
        'status'=>(isset($newarray['status']))?:0,

       ]);

      return json_encode(Category::where('id',$insert->id)->first());
        
    }

    public function uploadMultipleImage(Request $request){
       $filename = upload_image_tour($request->file);
       $insert = Tour_multiple_image::create([
      
        'image_path'=>$filename,
       ]);
       
       return $insert->id;
    }

    public function deletemultipleImage(Request $request){
        $dataarray =array();
       $tour = Tour::where('id',$request->tour_id)->first();
      $images_ids = $tour->multiple_image_id;
      foreach($images_ids as $image){
        if($image == $request->id){
            continue;
        }
        $dataarray[] = $image;
      }

      $tour->update(['multiple_image_id'=>$dataarray]);

      Tour_multiple_image::where('id',$request->id)->delete();
        
    }

    public function fixedDeparture(Request $request){
       $data = array();
       $data['alltours'] = Tour::all();
       return view('tour.fixedeparture',$data);
    }
    public function fixedDepartureStore(Request $request){
       $insertdata = $request->except(['_token']);

      
      
       Fixeddeparture::create($insertdata);
       $request->session()->flash('success', 'Created successfully!');
        return redirect()->back();
    }

    public function fixedDepartureList(){
             $data['fixeddepartures'] = array();
            $data['heads']      = [
                'SN',
                'Tour',

                ['label' => 'Actions', 'no-export' => true, 'width' => 5],
            ];

            $data['config'] = [
                'data'       => $data['fixeddepartures'],
                'order'      => [[1, 'asc']],
                "columns"    => [
                    ["data" => "id"],
                    ["data" => "tour_id"],

                    ["data" => "action"],

                    // [ "data" => "rent" ],
                ],

                'processing' => true,
                'serverSide' => true,

                "bSortable"  => false,
                'aTargets'   => [3],
                'paging'     => true,

                'ajax'       => [
                    'url'     => route('admin.tours.fixeddepartures.ajaxlist'),
                    "dataSrc" => "response",
                ],
            ];
            return view('tour.fixedeparturelist', $data);
    }

    public function fixeddeparturesgetData(Request $request){
            $array         = array();
            $data          = [];
            $alldata       = Fixeddeparture::offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();
            $alldata_count = Fixeddeparture::count();
            if (isset($request->search) && !empty($request->search)) {
                $alldata       = Fixeddeparture::select('tours.title','fixeddepartures.id','fixeddepartures.tour_id')->join('tours','tours.id','=','fixeddepartures.tour_id')->where('tours.title', 'LIKE', "%" . $request->search['value'] . "%")->orderBy('id', $request->order[0]['dir'])->get();
                $alldata_count = Fixeddeparture::join('tours','tours.id','=','fixeddepartures.tour_id')->where('tours.title', 'LIKE', "%" . $request->search['value'] . "%")->count();
            }

            foreach ($alldata as $key => $val) {

                $btnEdit = '<a href="edit/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                <i class="fa fa-lg fa-fw fa-pen"></i>
                </a>';
                $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
                <i class="fa fa-lg fa-fw fa-trash"></i>
                </a>';
                $array[$key]['id']    =  $key + 1;
                $array[$key]['tour_id'] = $val->tour->title;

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

    public function fixeddeparturesEdit($id){
        $data =array();
        $data['alltours'] = Tour::all();
        $data['singledata'] = Fixeddeparture::findOrFail($id);

        
        return view('tour.fixeddepartureEdit',$data);


    }

    public function fixeddeparturesUpdate(Request $request, $id){
        $updatedata = $request->except(['_token','status']);
        
        $updatedata['status'] = (isset($request->status))?1:0;
       Fixeddeparture::where('id',$id)->update($updatedata);
       $request->session()->flash('success', 'Update successfully!');
        return redirect()->back();
    }

    public function fixeddeparturesDelete(Request $request, $id){
        Fixeddeparture::where('id',$id)->delete();
        $request->session()->flash('success',"Deleted successfully");
        return redirect()->back();


    }

    public function changehighlight(Request $request){
        $tour = Tour::select('highlight')->where('id',$request->id)->first();
        if($tour->highlight == 1){
            $highlight = 0;
            $success = 'danger';
        }else{
            $highlight = 1;
            $success = 'success';
        }


       Tour::where('id',$request->id)->update(['highlight'=>$highlight]);
       return $success;
    }

    public function tripreviewStore(Request $request){
        $insertreview = $request->except(['_token']);
        TripReview::create($insertreview);

        return redirect()->back()->with('success',"You post your reviews Successfully");
        
    }


}