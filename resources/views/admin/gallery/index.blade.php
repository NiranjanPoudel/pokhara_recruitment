@extends('admin.layouts.app')

@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">

@endsection

@section('content')

@include('admin.common.flash_message')

    <div class="row">
        <div class="col-sm-12">
        <section class="panel">
                <header class="panel-heading">
                {{ $_panel }}
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                        <a href="{{ route($_base_route.'.create') }}" class="btn btn-success mb-4"><i class="fa fa-plus"> Create Gallery</i></a>
                    </div>
                    <table class="table table-bordered table-striped" id="executiveTable">
                        <thead>
                            <tr role="row">
                                <th >#</th>
                                <th>Image</th>
                                <th >title</th>
                                <th >Action</th>
                            </tr>
                        </thead>
                        @foreach($galleries as $gallery)

                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                <tr>
                                    <td>{{$gallery->id}}</td>
                                   
                                        <td>
                                            
                                            <div class="image-container">
                                               
                                                    @foreach(json_decode($gallery->image) as $index => $img)
                                                    <figure>
                                                        <img class="gallery-image" src="{{ asset('image/gallery/'.$img) }}" alt="">
                                                        <div class="image-actions">
                                                            <a href="{{ route('admin.gallery.delete', ['gallery_id' => $gallery->id, 'image_index' => $index]) }}" class='btn btn-danger btn-xs' onclick="return confirm('Are you sure you want to delete this image?')"><i class="fa fa-trash-o"></i></a>
                                                            <a href="#" class="btn btn-warning btn-xs edit-image" data-toggle="modal" data-target="#editImageModal" data-gallery-id="{{ $gallery->id }}" data-image-index="{{ $index }}"><i class="fa fa-pencil"></i></a>
                                                        </div>
                                                    </figure>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </td>
                               
                                    <td>{{$gallery->title}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.all.delete',$gallery->id) }}" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
                                        <button class="btn btn-success btn-xs add-image-btn" data-toggle="modal" data-target="#addImageModal" data-gallery-id="{{$gallery->id}}">Add Image</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        @endforeach

                    </table>
                </div>
        </section>
        </div>
    </div>

    <div class="modal fade" id="editImageModal" tabindex="-1" role="dialog" aria-labelledby="editImageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editImageModalLabel">Edit Image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Your editable form goes here -->
                    <form id="editImageForm" action="{{ route('admin.gallery.edit', ['gallery_id' => ':gallery_id', 'image_index' => ':image_index']) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input class="form-control" type="file" name="image">
                        <input type="hidden" id="editGalleryId" name="edit_gallery_id">
                        <input type="hidden" id="editImageIndex" name="edit_image_index">
                        <button type="submit" class="btn btn-primary" style="margin-top:12px;">Update Image</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addImageModal" tabindex="-1" role="dialog" aria-labelledby="addImageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editImageModalLabel">Add Image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addImageForm" action="{{ route('admin.gallery.addImage', ['gallery_id' => ':gallery_id']) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input class="form-control" type="file" name="image[]" multiple>
                        <button type="submit" class="btn btn-primary">Add Image</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#editImageModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var galleryId = button.data('gallery-id');
            var imageIndex = button.data('image-index');

            console.log('Button:', button);
            console.log('galleryId:', galleryId);
            console.log('imageIndex:', imageIndex);

            // Update the action attribute using JavaScript
            var formAction = "{{ route('admin.gallery.edit', ['gallery_id' => ':gallery_id', 'image_index' => ':image_index']) }}";
            formAction = formAction.replace(':gallery_id', galleryId).replace(':image_index', imageIndex);
            $('#editImageForm').attr('action', formAction);

            // Make sure the form method is set to 'post'
            $('#editImageForm').attr('method', 'post');
        });
    });
</script>

<script>
    $(document).ready(function () {
        // Capture the button click event to populate modal data
        $('.add-image-btn').click(function () {
            var galleryId = $(this).data('gallery-id');

            // Set galleryId in the modal form action
            var formAction = "{{ route('admin.gallery.addImage', ['gallery_id' => ':gallery_id']) }}";
            formAction = formAction.replace(':gallery_id', galleryId);
            $('#addImageForm').attr('action', formAction);
        });

        // Clear modal content when the modal is closed
        $('#addImageModal').on('hidden.bs.modal', function () {
            $('#addImageForm').trigger('reset');
        });
    });
</script>




@endsection

