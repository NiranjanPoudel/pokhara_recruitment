<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Category;
use App\Models\Slider;
use App\Models\Gallery;
use App\Models\Clients;
use App\Models\Events;
use App\Models\Service;

use App\Models\SiteSettings;
use App\Models\About;

class SiteController extends Controller
{
    protected $category;
    protected $posts;
    protected $sitesetting;
    protected $slider;
    protected $events;
    protected $gallery;
    protected $service;
    protected $clients;

    protected $about;


    public function __construct() {
        $this->category = new Category();
        $this->sitesetting = new SiteSettings();
        $this->slider = new Slider();
        $this->events = new Events();
        $this->gallery = new Gallery();
         $this->about = new About();
         $this->service = new Service();
         $this->clients = new Clients();
    }

    public function index() {
        $setting = $this->sitesetting->first();
        $slider = $this->slider::where('status',1)->get();
        $events = $this->events->take(4)->get();
        $gallery = $this->gallery->get();
        $about = $this->about->first();
        $service = $this->service->get();
        $clients = $this->clients->get();
        // $press_release = $this->press_release->take(4)->get();
        // $about = $this->about->first();
        // dd($gallery);exit;

        // $application = Application::with('categories')->get();
        // $limited_app = Application::with('categories')->take(6)->get();
        // $category = $this->category::where('status', 1)->get();
        // $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        return view('frontend.home', compact('setting','slider','events','gallery' ,'about','service','clients'));

    }
    public function about() {
        $setting =  $this->sitesetting->first();
        $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        return view('frontend.about', compact('setting', 'footerPosts'));
    }

    public function contact() {

        $setting =  $this->sitesetting->first();
        $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        return view('frontend.contact', compact('setting', 'footerPosts'));

    }

    public function category() {
        $setting =  $this->sitesetting->first();
        $category = $this->category::where('status', 1)->get();
        $post = $this->posts::all();
        $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        return view('frontend.category', compact('setting', 'post', 'category', 'footerPosts'));
    }

    public function viewCategory($slug) {
        $setting =  $this->sitesetting->first();
        $category = $this->category->get();
        $post = $this->posts::where('status', 1)->where('feature', 1)->get();
        $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        if ($this->category::where('slug', $slug)->exists()) {
            $cate = $this->category::where('slug', $slug)->first();
            $post = $this->posts::where('category_id', $cate->id)->where('status', 1)->where('feature', 1)->get();
            return view('frontend.viewPosts', compact('setting', 'cate', 'post', 'footerPosts','category'));
        } else {
            return view('frontend.category', compact('setting', 'cate', 'post', 'footerPosts','category'));
        }
    }

    public function viewApplication($slug){
        $setting = $this->sitesetting->first();
        $application = Application::with('categories')->get();
        $other_application = Application::where('slug' ,'!=',$slug)->take(4)->get();
        $category = $this->category::where('status', 1)->get();
        $footerPosts = $this->posts::where('feature', 1)->take(4)->get();
        if (Application::where('slug', $slug)->exists()) {

            $application = Application::where('slug',$slug)->first();
            return view('frontend.application_detail', compact('setting', 'application','other_application','category'));
        }else{
            return view('frontend.home', compact('setting','footerPosts', 'category' , 'application', 'other_application'));
        }
    }

    public function viewEvents($slug){
        $setting = $this->sitesetting->first();
        $events = $this->events->get();
        $other_events = Events::where('slug' ,'!=',$slug)->take(4)->get();

        if (Events::where('slug', $slug)->exists()) {

            $events = Events::where('slug',$slug)->first();
            return view('frontend.events_detail', compact('setting','events','other_events'));
        }else{
            return view('frontend.home', compact('setting', 'events', 'other_events'));
        }
    }

    public function applicationLists($slug){
        $setting = $this->sitesetting->first();
        $category= $this->category->get();
        $cat = $this->category::where('slug',$slug)->first();
        $application = Application::where('category_id',$cat->id)->get();
        return view('frontend.app_lists', compact('setting', 'application','category','cat'));
    }

    public function eventDetails($slug){
        $setting = $this->sitesetting->first();
        $events = Events::where('slug',$slug)->first();
        $other_events = Events::where('slug' ,'!=',$slug)->take(4)->get();
        return view('frontend.event_detail', compact('setting', 'events','other_events'));
    }

}
