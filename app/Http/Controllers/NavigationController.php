<?php

namespace App\Http\Controllers;

use App\Models\NavigationMenu;

class NavigationController extends Controller
{
    public function index()
    {
        $navigations = NavigationMenu::all();
        $heads = [
            'SN',
            'NAME',
            'URL',
            'Parent ID',
            'Order',
            'Status',
            'Icon',
            'Actions' // Optional: add actions column
        ];

        $data = [];
        foreach ($navigations as $navigation) {
            $data[] = [
                $navigation->id,
                $navigation->name,
                $navigation->url,
                $navigation->parent_id ?? 0, // Handle null values
                $navigation->order,
                $navigation->is_active ? 'Active' : 'Inactive', // Format boolean
                $navigation->icon,
                   '<nobr>' .
                    '<button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">' .
                        '<i class="fa fa-lg fa-fw fa-pen"></i>' .
                    '</button>' .
                    '<button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">' .
                        '<i class="fa fa-lg fa-fw fa-trash"></i>' .
                    '</button>' .
                '</nobr>'
            ];
        }
        $config=[
            'data'=>$data,
            'order'=>[[0,'asc']],
            'columns'=>[null,null,null,null,null,null,null,['orderable' => false]]
        ];
        return view('navigation.list',compact('heads','config','navigations'));
    }
}
