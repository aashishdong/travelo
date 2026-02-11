<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use Mail;

class NewsLetterController extends Controller
{
    public function index()
    {
        $data                = array();
        $data['newsletters'] = Newsletter::all();
       

        return view('newsletter.index', $data);
    }

    public function send(Request $request)
    {
        if (Newsletter::count() > 0) {
            $data = array("name" => "Younghat", "body" => $request->message);
            foreach (Newsletter::all() as $newsletter) {
                $to_email = $newsletter->email;
                if (filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
                    Mail::send([], $data, function ($message) use ($to_email) {
                        $message->to($to_email)
                            ->subject("Laravel Test Mail");
                        $message->from("preealweb@gmail.com", "Test Mail");
                    });

                }

            }

        }

    }

}
