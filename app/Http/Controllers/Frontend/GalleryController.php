<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\PressRelease;
use App\Models\SiteSettings;


class GalleryController extends Controller
{
    protected $sitesetting;
    protected $gallery;

    public function __construct() {

        $this->sitesetting = new SiteSettings();
        $this->gallery = new Gallery();

    }

    public function index(){
        $setting = $this->sitesetting->first();

        $gallery = $this->gallery->get();

        return view('frontend.gallery', compact('setting','gallery'));
    }
}
