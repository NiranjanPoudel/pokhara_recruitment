<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\ExecutiveCommittee;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\BaseController;
use App\Models\Events;
use App\Models\PressRelease;
use Illuminate\Support\Str;


class EventsController extends BaseController
{
    protected $base_route = 'admin.event';
    protected $view_path = 'admin.events'; //path to views
    protected $panel = 'Events'; //redirect name
    protected $folder_path;
    protected $model;

    public function __construct()
    {
        $this->model = new Events();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'events' . DIRECTORY_SEPARATOR;
    }

    public function index()
    {
        $events = $this->model::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.index'), compact('events'));
    }


    public function create()
    {
        $events = Events::all();
        return view(parent::loadDefaultDataToView($this->view_path . '.create'), compact('events'));
    }

    public function store(Request $request)
    {
        $events = $this->model;
        // $validatedData = $request->validate(
        //     [
        //         'title' => 'required|max:255',
        //         'image' => 'max:12288|mimes:jpg,jpeg,png,webp',
        //     ],

        //     [
        //         'title.required' => 'Please provide title for the category.',
        //         'title.max' => 'Title length exceed.',
        //         'image.mimes' => 'mimes:jpg,jpeg,png,webp',
        //         'image.max' => 'Image too large',
        //     ]
        // );

        $events->title = $request->input('title');

        $events->event_date = $request->input('event_date');

        $events->description = $request->input('description');
        $events->slug = Str::slug($request->title);


        if ($request->hasfile('image')){
            parent::createFolderIfNotExist($this->folder_path);
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move($this->folder_path, $filename);
            $events->image = $filename;
        }

        $events->save();
        $request->session()->flash('success_message', $this->panel . ' successfully added.');
        return redirect()->route($this->base_route);
    }


    public function edit($id)
    {
        $events = $this->model::find($id);
        return view(parent::loadDefaultDataToView($this->view_path . '.edit'), compact('events'));
    }

    public function update(Request $request, $id)
    {

        $events = $this->model::find($id);
        $events->title = $request->input('title');
        $events->event_date = $request->input('event_date');
        $events->description= $request->input('description');
        $events->slug = Str::slug($request->title);

        // $validatedData = $request->validate(
        //     [
        //         // 'title' => 'required|max:255',
        //         // 'image' => 'sometimes|max:12288|mimes:jpg,jpeg,png,webp',
        //     ],

        //     [
        //         // 'title.required' => 'Please provide title for the banner.',
        //         // 'title.max' => 'Title length exceed.',
        //     ]

        // );

        // if ($request->hasfile('image')) {
        //     $destination = $this->folder_path . $events->image;
        //     if (file_exists($destination)) {
        //         unlink($destination);
        //     }

            if ($request->hasfile('image')) {
                parent::createFolderIfNotExist($this->folder_path);
                $file = $request->file('image');
                // dd($file);exit;
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move($this->folder_path, $filename);
                $events->image = $filename;
            }
        // }

        $events->update();

        $request->session()->flash('updated_message', $this->panel . ' successfully updated.');
        return redirect()->route($this->base_route);

    }

    public function destroy(Request $request, $id)
    {
        $events = $this->model::find($id);
        $events->delete();
        $request->session()->flash('delete_message', $this->panel . ' successfully deleted.');
        return redirect()->route($this->base_route);
    }
}
