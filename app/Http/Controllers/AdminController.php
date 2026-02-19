<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $forms = Form::get();
        return view('backendandfrontend.admin.index', compact('forms'));
    }

    public function create()
    {
        return view('backendandfrontend.form.create');
    }
    public function store(Request $request)
    {

        $form = new Form();
        $form->fullname = $request->fullname;
        $form->number = $request->number;
        $form->address = $request->address;
        $form->email = $request->email;
        $form->help = $request->help;
        $form->save();

        return (redirect(route('form.app')));
    }

    public function approve($id) {
        $approve=Form::findorfail($id);
        return view('backendandfrontend.admin.index',compact('approve'));
    }
      public function decline($id) {
        $decline=Form::findorfail($id);
        return view('backendandfrontend.admin.index',compact('decline'));
    }

}
