<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BaseController;
use App\Models\About;


class AboutController extends BaseController
{
    protected $panel = 'admin.about';
    protected $view_path = 'admin.about_us';
    protected $folder_path;
    protected $model;

    public function __construct() {
        $this->model = new About();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'about' . DIRECTORY_SEPARATOR;

    }

    public function index()
    {
        $about = DB::table('about_us')->first();
        

        return view('admin.about_us.index', compact('about'));
    }
    public function create()
    {
        return view($this->view_path.'.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $about = $this->model;

        $about->about_description = $request->input('about_description');
        $about->president_description = $request->input('president_description');

        if ($request->hasfile('president_image')) {
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('president_image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move($this->folder_path, $filename);
            $about->president_image = $filename;
        }

        if ($request->hasfile('about_image')) {
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('about_image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move($this->folder_path, $filename);
            $about->about_image = $filename;
        }

        $about->save();
        $request->session()->flash('success_message', ' successfully added.');
        return redirect()->route('admin.about');
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $about = $this->model::find($id);

        if($request->method() == 'POST'){
            $about->about_description = $request->input('about_description');
            $about->president_description = $request->input('president_description');

            if ($request->hasfile('about_image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('about_image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $about->about_image = $filename;
            }

            if ($request->hasfile('president_image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('president_image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $about->president_image = $filename;
            }

        $about->update();

        $request->session()->flash('success_message', ' successfully updated.');
        return redirect()->route('admin.about');
    }
    return view('admin.about_us.index', compact('about'));

    }

}
