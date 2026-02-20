<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FlightMenu;

class FlightController extends Controller
{
    public function index()
    {
        // Get your flights data
        $flights = FlightMenu::all(); // or however you're getting the data

        // Prepare headers for the datatable
        $heads = [
            'SN',
            'NAME',
            'URL',
            'Parent ID',
            'Status',
            'Icon',
            'Actions' // Optional: add actions column
        ];

        // Prepare the data in the format AdminLTE expects
        $data = [];
        foreach ($flights as $flight) {
            $data[] = [
                $flight->id,
                $flight->name,
                $flight->url,
                $flight->parent_id ?? '-', // Handle null values
                $flight->is_active ? 'Active' : 'Inactive', // Format boolean
                $flight->icon ?? '<i class="fas fa-plane"></i>', // Default icon if null
                // Optional: Add action buttons
                '<nobr>' . 
                '<button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">' . 
                '<a href="'. route('admin.flights.edit',$flight->id) .'"><i class="fa fa-lg fa-fw fa-pen"></i></a>' . 
                '</button>' . '<button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">' . 
                '<i class="fa fa-lg fa-fw fa-trash"></i>' . 
                '</button>' . 
                '</nobr>'
            ];
        }
        $config = [
            'data' => $data,
            'order' => [[0, 'asc']], // Sort by first column (SN) ascending
            'columns' => [null, null, null, null, null, null, ['orderable' => false]], // Disable ordering for actions column
        ];

        // Configure the datatable          

        return view('flight.index', compact('heads', 'config', 'flights'));
    }

    public function create()
    {
        $flights = FlightMenu::get();
        $maxes=FlightMenu::max('order');
        return view('flight.create',compact('flights','maxes'));
    }
    public function edit(Request $request,$id) {
        $flight_edit = FlightMenu::findorfail($id);
      return view('flight.edit',compact('flight_edit'));
    }


    public function store(Request $request)
    {
        // dd('ads');
        $fs = new FlightMenu();
        $fs->name = $request->name;
        $fs->url = $request->url;
        $fs->parent_id = $request->parent_id;
        $fs->is_active = $request->is_active;
        $fs->icon = $request->icon;

        $fs->save();

        return redirect()->route('admin.flight');
    }
    public function update(Request $request,$id){
        $flight_update = FlightMenu::findorfail($id);
        $flight_update->name=$request->name;
        $flight_update->url=$request->url;
        $flight_update->parent_id=$request->parent_id;
        $flight_update->icon=$request->icon;
        $flight_update->is_active=$request->is_active;

        $flight_update->save();
        return redirect()->route('admin.flight');
    }
    //same database name rw form ko name same bhayo bhani yo use garna pauxa
    //     public function update(Request $request,$id){
//   $updatedata = $request->except(['_token']);
//         FlightMenu::where('id',$id)->update($updatedata);
//         return redirect()->route('admin.flight');
//     }


}
