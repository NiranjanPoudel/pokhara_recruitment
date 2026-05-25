<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BaseController;
use Illuminate\Support\Str;


class ApplicationController extends BaseController
{
    protected $base_route = 'admin.application';
    protected $view_path = 'admin.application';
    protected $panel = 'Application';
    protected $folder_path;
    protected $model;


    public function __construct()
    {
        $this->model = new Application();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR;
    }

    public function index()
    {
        $application = $this->model::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.index'), compact('application'));
    }


    public function create()
    {
        $category = Category::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.create'), compact('category'));
    }


    public function store(Request $request)
    {

        $application = $this->model;

        $validatedData = $request->validate(
            [
                'title' => 'required|max:255',
                'image' => 'max:12288|mimes:jpg,jpeg,png,webp',
            ],
            [
                'title.required' => 'Please provide title for the category.',
                'title.max' => 'Title length exceed.',
                'image.mimes' => 'mimes:jpg,jpeg,png,webp',
                'image.max' => 'Image too large',
            ]
        );

        $application->app_title = $request->input('title');
        $application->description = $request->input('description');
        $application->specification = $request->input('specification');
        $application->category_id = $request->input('category_id');
        $application->download_url = $request->input('download_link');
        $application->image_alt_tag = $request->input('alt_tag');

        $application->rate = $request->input('rate');
        $application->slug = Str::slug($request->title);

        if ($request->hasfile('image')){
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move($this->folder_path, $filename);
            $application->image = $filename;
        }

        $application->save();
        $request->session()->flash('success_message', $this->panel . ' successfully added.');
        return redirect()->route($this->base_route);
    }


    public function edit($id)
    {
        $application = $this->model::find($id);
        $category = Category::latest()->select('id', 'title')->get();
        return view(parent::loadDefaultDataToView($this->view_path . '.edit'), compact('application', 'category'));
    }

    public function update(Request $request, $id)
    {
        $application = $this->model::find($id);
        $application->app_title = $request->input('title');
        $application->description = $request->input('description');
        $application->specification = $request->input('specification');
        $application->category_id = $request->input('category_id');
        $application->download_url = $request->input('download_link');
        $application->rate = $request->input('rate');
        $application->image_alt_tag = $request->input('alt_tag');
        $application->slug = Str::slug($request->title);

        $validatedData = $request->validate(
            [
                'title' => 'required|max:255',
                'image' => 'sometimes|max:12288|mimes:jpg,jpeg,png,webp',
            ],
            [
                'title.required' => 'Please provide title for the banner.',
                'title.max' => 'Title length exceed.',
            ]
        );

        if ($request->hasfile('image')) {
            $destination = $this->folder_path . $application->image;
            if (file_exists($destination)) {
                unlink($destination);
            }

            if ($request->hasfile('image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $application->image = $filename;
            }
        }

        $application->update();

        $request->session()->flash('updated_message', $this->panel . ' successfully updated.');
        return redirect()->route($this->base_route);
    }


    public function destroy(Request $request, $id)
    {
        $application = $this->model::find($id);
        $application->delete();
        $request->session()->flash('delete_message', $this->panel . ' successfully deleted.');
        return redirect()->route($this->base_route);
    }
}
