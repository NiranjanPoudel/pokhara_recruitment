@extends('admin.layouts.app')

@section('content')

    <div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3>Edit {{ $_panel }}</h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                    <a href="{{ route($_base_route) }}" class="btn btn-info btn-md"><i class="fa fa-arrow-left"> Back</i></a>
                </div>
                <br>
                <br>
                <div class=" form">
                    <form class="form-horizontal" method="POST" action="{{route($_base_route.'.update',$events->id)}}" enctype="multipart/form-data">
                        @csrf

                        <div class="col-lg-8 col-md-8 col-xs-8">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Title</label>
                                        <input class=" form-control" type="text" id="title" name="title" value="{{ $events->title }}">
                                        @if ($errors->has('title'))
                                            <span class="help-block" style="color:red">
                                                * <strong>{{ $errors->first('title') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </section>
                        </div>

                        <div class="col-md-4">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="date" class="">Date</label>
                                        <input class=" form-control" type="text" id="release_date" name="event_date" value="{{ $events->event_date }}">
                                        @if ($errors->has('release_date'))
                                            <span class="help-block" style="color:red">
                                                * <strong>{{ $errors->first('release_date') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </section>
                        </div>

                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <div class="form-group ">
                                <label for="image" class="">Image</label>
                                <input class=" form-control" type="file" id="image" name="image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)" value="{{ $events->image }}">
                                <img id="previewImg" src="{{ asset('image/events/'.$events->image) }}" alt="" style="max-width: 130px; margin-top: 20px;">
                                @if ($errors->has('image'))
                                    <span class="help-block" style="color:red">
                                        * <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group ">
                                <label class="description">Description</label>
                                <textarea class=" form-control" name="description" id="article-ckeditor">{{ strip_tags($events->description) }}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block" style="color:red">
                                        * <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-lg-10 ml-4">
                                <input class="btn btn-danger" type="submit" value="Update">
                                <a href="{{ route($_base_route) }}" class="btn btn-default" type="button">Cancel</a>
                            </div>
                        </div>

                    </form>
                </div>
            </section>
        </div>
    </div>

    <!-- ck-editor -->
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'article-ckeditor' );
    </script>
    <script>
        function previewImage(input) {
            var file = $("input[type=file]").get(0).files[0];
            if(file) {
                var reader = new FileReader();
                reader.onload = function() {
                    $('#previewImg').attr("src", reader.result);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
