<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Fixeddeparture;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function index()
    {

        $data['bookings'] = array();
        $data['heads'] = [
            'SN',
            'Tour',
            'Name',

            'phone',

            ['label' => 'Actions', 'no-export' => true, 'width' => 5],
        ];

        $data['config'] = [
            'data' => $data['bookings'],
            'order' => [[1, 'asc']],
            "columns" => [
                ["data" => "id"],
                ["data" => "tour_id"],
                ["data" => "name"],

                ["data" => "phone"],

                ["data" => "action"],

                // [ "data" => "rent" ],
            ],

            'processing' => true,
            'serverSide' => true,

            "bSortable" => false,
            'aTargets' => [3],
            'paging' => true,

            'ajax' => [
                'url' => route('admin.booking.ajaxlist'),
                "dataSrc" => "response",
            ],
        ];
        return view('booking.index', $data);
    }

    public function getData(Request $request)
    {
        $array = array();
        $data = [];
        $alldata = Booking::where('name', 'LIKE', "%" . $request->search['value'] . "%")->offset($request->start)->limit($request->length)->orderBy('id', $request->order[0]['dir'])->get();

        $alldata_count = Booking::count();
        if (isset($request->search) && !empty($request->search)) {

            $alldata_count = Booking::where('name', 'LIKE', "%" . $request->search['value'] . "%")->count();
        }

        foreach ($alldata as $key => $val) {
            $btnEdit = '<a href="view/' . $val->id . '")" class="btn btn-xs btn-default text-primary mx-1 shadow" title="View">
            <i class="fa fa-lg fa-fw fa-eye"></i>
            </a>';
            $verified_text = ($val->verified == 1) ? 'text-success' : 'text-primary';
            $verified_title = ($val->verified == 1) ? 'verified' : 'verify';
            $btnverified = '<a role="button" id="' . $val->id . '" class="btn btn-xs btn-default ' . $verified_text . ' mx-1 shadow verify" title="' . $verified_title . '" onclick="return verified(this);" style="display: none;
        ">
            <i class="fa fa-lg fa-fw fa-edit"></i>
            </a>';
            // $btnDelete = '<a href="delete/' . $val->id . '")" id="delete" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
            // <i class="fa fa-lg fa-fw fa-trash"></i>
            // </a>';
            $array[$key]['id'] = $key + 1;
            $array[$key]['tour_id'] = (isset($val->tour->title)) ? $val->tour->title : "";
            $array[$key]['name'] = $val->name;

            $array[$key]['phone'] = $val->phone;

            $array[$key]['action'] = '<nobr>' . $btnEdit . $btnverified . '</nobr>';
        }

        $data['iTotalRecords'] = $alldata_count;

        $data['paging'] = true;
        $data['searching'] = true;
        $data['scrollY'] = 100;
        $data['scrollX'] = 100;

        $data['iTotalDisplayRecords'] = $alldata_count;
        $data['response'] = $array;
        // $data['iTotalDisplayRecords'] = 2;

        return json_encode($data);
    }

    public function show($id)
    {

        $booking = Booking::with('tour')->find($id);
        // dd( $booking);
        return view('booking.bookingdetails', compact('booking'));

    }

    public function verifybooking(Request $request)
    {
        $booking = Booking::where('id', $request->id)->first();
        $departure = Fixeddeparture::find($booking->departure_id);

        if ($booking->verified == 0) {
            $booking->verified = 1;
            $returndata = 1;

            $departure->update(['quota' => $departure->quota - $booking->no_of_people]);
        } else {

            $booking->verified = 0;
            $returndata = 0;
            $departure->update(['quota' => $departure->quota + $booking->no_of_people]);
        }
        $booking->save();
        return $returndata;

    }

}
