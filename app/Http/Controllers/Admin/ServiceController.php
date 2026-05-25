<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BaseController;
use Illuminate\Support\Str;


class ServiceController extends BaseController
{
    protected $base_route = 'admin.service';
    protected $view_path = 'admin.service';
    protected $panel = 'Services';
    protected $folder_path;
    protected $model;


    public function __construct()
    {
        $this->model = new Service();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'service' . DIRECTORY_SEPARATOR;
    }

    public function index()
    {
        $service = $this->model::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.index'), compact('service'));
    }


    public function create()
    {
        $service = Service::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.create'), compact('service'));
    }


    public function store(Request $request)
    {

        $service = $this->model;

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

        $service->title = $request->input('title');
        $service->description = $request->input('description');
        // $service->slug = Str::slug($request->title);

        if ($request->hasfile('image')){
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move($this->folder_path, $filename);
            $service->image = $filename;
        }

        $service->save();
        $request->session()->flash('success_message', $this->panel . ' successfully added.');
        return redirect()->route($this->base_route);
    }


    public function edit($id)
    {
        $service = $this->model::find($id);
        // $category = Category::latest()->select('id', 'title')->get();
        return view(parent::loadDefaultDataToView($this->view_path . '.edit'), compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = $this->model::find($id);
        $service->title = $request->input('title');
        $service->description = $request->input('description');
        // $service->slug = Str::slug($request->title);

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

        // if ($request->hasfile('image')) {
        //     $destination = $this->folder_path . $service->image;
        //     if (file_exists($destination)) {
        //         unlink($destination);
        //     }

            if ($request->hasfile('image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $service->image = $filename;
            }
        // }

        $service->update();

        $request->session()->flash('updated_message', $this->panel . ' successfully updated.');
        return redirect()->route($this->base_route);
    }


    public function destroy(Request $request, $id)
    {
        $service = $this->model::find($id);
        $service->delete();
        $request->session()->flash('delete_message', $this->panel . ' successfully deleted.');
        return redirect()->route($this->base_route);
    }
}
