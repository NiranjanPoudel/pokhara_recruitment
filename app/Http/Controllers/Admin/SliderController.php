<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Slider;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BaseController;
use Illuminate\Support\Str;


class SliderController extends BaseController
{
    protected $base_route = 'admin.slider';
    protected $view_path = 'admin.slider'; //path to views
    protected $panel = 'Slider'; //redirect name
    protected $folder_path;
    protected $model;


    public function __construct()
    {
        $this->model = new Slider();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'slider' . DIRECTORY_SEPARATOR;
    }

    public function index()
    {
        $slider = $this->model::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.index'), compact('slider'));
    }

    public function create()
    {
        $slider = Slider::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.create'), compact('slider'));
    }


    public function store(Request $request)
    {
        $slider = $this->model;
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

        $slider->title = $request->input('title');
        $slider->status = $request->input('status') == TRUE ? '1' : '0';

        if ($request->hasfile('image')){
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move($this->folder_path, $filename);
            $slider->image = $filename;
        }

        $slider->save();
        $request->session()->flash('success_message', $this->panel . ' successfully added.');
        return redirect()->route($this->base_route);
    }

    public function edit($id)
    {
        $slider = $this->model::find($id);
        return view(parent::loadDefaultDataToView($this->view_path . '.edit'), compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = $this->model::find($id);
        $slider->title = $request->input('title');
        $slider->status = $request->input('status') == TRUE ? '1' : '0';

        // $validatedData = $request->validate(
        //     [
        //         'title' => 'required|max:255',
        //         'image' => 'sometimes|max:12288|mimes:jpg,jpeg,png,webp',
        //     ],
        //     [
        //         'title.required' => 'Please provide title for the banner.',
        //         'title.max' => 'Title length exceed.',
        //     ]
        // );

        // if ($request->hasfile('image')) {
        //     $destination = $this->folder_path . $slider->image;
        //     if (file_exists($destination)) {
        //         unlink($destination);
        //     }

            if ($request->hasfile('image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $slider->image = $filename;
            }
        // }

        $slider->update();

        $request->session()->flash('updated_message', $this->panel . ' successfully updated.');
        return redirect()->route($this->base_route);
    }


    public function destroy(Request $request, $id)
    {
        $slider = $this->model::find($id);
        $slider->delete();
        $request->session()->flash('delete_message', $this->panel . ' successfully deleted.');
        return redirect()->route($this->base_route);
    }
}
