<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Clients;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Admin\BaseController;
use Illuminate\Http\UploadedFile;

class ClientController extends BaseController
{
    protected $base_route = 'admin.clients';
    protected $view_path = 'admin.clients';
    protected $panel = 'Clients';
    protected $folder_path;
    protected $model;


    public function __construct() {
        $this->model = new Clients();
        $this->folder_path = getcwd() . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'clients' . DIRECTORY_SEPARATOR;

    }

    public function index()
    {
        $clients = Clients::all(); // Fetch all clients
        return view(parent::loadDefaultDataToView($this->view_path.'.index'), compact('clients'));
    }

    public function create()
    {
        return view(parent::loadDefaultDataToView($this->view_path.'.create'));
    }

    public function edit(Request $request , $clients_id, $image_index)
    {
       
    $clientId = $clients_id;
    $imageIndex = $image_index;

    $clients = Clients::findOrFail($clientId);
    $images = json_decode($clients->image);

    // Ensure the image index exists in the array
    if (isset($images[$imageIndex])) {
        $oldImage = $images[$imageIndex];

        // Upload and replace the old image with the new image
        if ($request->hasFile('image')) {
            $newImage = $request->file('image');

            // Ensure $newImage is an instance of Illuminate\Http\UploadedFile
            if ($newImage instanceof \Illuminate\Http\UploadedFile) {
                $newImageName = time() . '_' . $newImage->getClientOriginalName();
                $newImage->move('image/clients/', $newImageName);

                // Delete the old image file
                if (File::exists('image/clients/' . $oldImage)) {
                    File::delete('image/clients/' . $oldImage);
                }

                // Update the image name in the array
                $images[$imageIndex] = $newImageName;
            } else {
                // Handle the case where $newImage is not an UploadedFile instance
                // (e.g., validation failed, or the input name is incorrect)
                // You might want to return an error response or redirect back with an error message.
            }
        }

        // Update the gallery model with the modified images array
        $clients->image = json_encode($images);
        $clients->save();
    }

 
    $request->session()->flash('success_message', $this->panel . ' successfully updated.');
    return redirect()->route($this->base_route);
    }

    public function store(Request $request)
    {
        $title = $request->input('title');

        if($request->hasfile('image') ){
            $images = [];
            foreach ($request->file('image') as $img) {

                parent::createFolderIfNotExist($this->folder_path);
                $filename = $img->getClientOriginalName();
                $img->move($this->folder_path, $filename);
                $images[] = $filename;
            }
            
            $imgData = new Clients();
            $imgData->title = $title;
            $imgData->image = json_encode($images); // Store as JSON
            // Or store as serialized string: $imgData->images = serialize($images);
            $imgData->save();
        }

        $request->session()->flash('success_message', $this->panel . ' successfully added.');
        return redirect()->route($this->base_route);
    }
    

    public function addImage(Request $request, $client_id) {

        // Check if new images are provided
        if ($request->hasfile('image')) {
            $clients = $this->model::find($client_id);    
            // Retrieve the existing image array from the database
            $existingImages = json_decode($clients->image, true) ?: [];
    
            foreach ($request->file('image') as $newImage) {
                // Store the new image
                $filename = $newImage->getClientOriginalName();

                $newImage->move($this->folder_path, $filename);
                // Append the new image filename to the existing array
                $existingImages[] = $filename;
            }
    
            // Update the database with the updated image array
            $clients->update([
                'image' => json_encode($existingImages),
            ]);
    
            $request->session()->flash('success_message', $this->panel . ' successfully added.');
            return redirect()->route($this->base_route);
        }
    
        return redirect()->back(); // No new images provided
    }




    public function destroy($client_id, $image_index)
    {
        $clients = Clients::findOrFail($client_id);
        $images = json_decode($clients->image);

        // Ensure the image index exists in the array
        if (isset($images[$image_index])) {
            $imageToDelete = $images[$image_index];
            // Delete the image file
            if (File::exists('image/clients/' . $imageToDelete)) {
                File::delete('image/clients/' . $imageToDelete);
            }
            // Remove the image from the array
            unset($images[$image_index]);
            // Update the clients model with the modified images array
            $clients->image = json_encode(array_values($images)); // Reindex the array after deletion
            $clients->save();
        }
        return back();
    }

    public function delete(Request $request, $id)
    {
        $clients = $this->model::find($id);
        $clients->delete();
        $clients->session()->flash('delete_message', $this->panel . ' successfully deleted.');
        return redirect()->route($this->base_route);
    }

}
