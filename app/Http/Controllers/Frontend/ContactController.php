<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\SiteSettings;
use Mail;
use App\Mail\Message;
use Illuminate\Support\Facades\Mail as FacadesMail;

class ContactController extends Controller
{
    protected $sitesetting;
    protected $contact;

    public function __construct() {

        $this->sitesetting = new SiteSettings();
        $this->contact = new Contact();

    }

    public function store(Request $request){

        $setting = $this->sitesetting->first();
        $details = $this->contact;
        $details->name = $request->input('name');
  
        $details->email = $request->input('email');
        $details->phone = $request->input('number');
        $details->message = $request->input('message');
        $details->status = $request->input('status') == TRUE ? '1' : '0';

        $details->save();

        // $contact = 'Thank you for your message we will contact you soon.';

        // FacadesMail::to('poudelniranjan60@gmail.com')->send(new Message($details));
        // return back()->with('success', 'Your message has been sent we will contact you soon.' );
   
        return view('frontend.home', compact('setting'));
    }
}
