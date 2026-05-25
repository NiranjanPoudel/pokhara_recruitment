@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3>{{ $_panel }}</h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                        <a href="{{ route($_base_route) }}" class="btn btn-info btn-xs"><i class="fa fa-arrow-left">
                                Back</i></a>
                    </div>
                    <br>
                    <br>
                    <div class=" form">
                        <form class="form-horizontal" method="POST"
                            action="{{ route($_base_route . '.update', $application->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group ">
                                <label for="image" class="control-label col-lg-2">App Image(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="file" id="image" name="image"
                                        accept="image/png, image/gif, image/jpeg ,image/webp" onchange="previewImage(this)"
                                        value="{{ $application->image }}">
                                    <img id="previewImg" src="{{ asset('image/application/' . $application->image) }}"
                                        alt="" style="max-width: 130px; margin-top: 20px;">
                                    @if ($errors->has('image'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('image') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="alt" class="control-label col-lg-2">Image Alt Tag(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="alt_tag" name="alt_tag"
                                        value="{{ $application->image_alt_tag }}">
                                    @if ($errors->has('alt_tag'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('alt_tag') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="name" class="control-label col-lg-2">Title(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="title" name="title"
                                        value="{{ $application->app_title }}">
                                    @if ($errors->has('title'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group ">
                                <label class="control-label col-lg-2">Description</label>
                                <div class="col-lg-10">
                                    <textarea class=" form-control" name="description" id="article-ckeditor">{{ strip_tags($application->description) }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group ">
                                <label class="control-label col-lg-2">Specification</label>
                                <div class="col-lg-10">
                                    <textarea class=" form-control" name="specification" id="subscription-ckeditor">{!! $application->specification !!}</textarea>
                                    @if ($errors->has('specification'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('specification') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="image" class="">Select Category</label>
                                <select name="category_id" class="form-control select2" style="width: 100%;">
                                    @foreach ($category as $category)
                                        <option value="{{ $category->id }}"
                                            @if ($category->id === $application->category_id) selected @endif>
                                            {{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div class="form-group ">
                            <label for="status" class="control-label col-lg-2">Status</label>
                            <div class="col-lg-10 col-sm-10">
                                <input type="checkbox"{{ $category->status == "1" ? 'checked' : '' }} style="width: 20px" class="checkbox form-control" id="status" name="status">
                            </div>
                        </div> --}}
                            <div class="form-group ">
                                <div class="col-lg-6">
                                    <label for="category" class="">Rate</label>
                                    <input class=" form-control" type="text" id="rate" name="rate"
                                        value="{{ $application->rate }}">
                                    @if ($errors->has('rate'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('rate') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="name" class="control-label col-lg-2">Download URL(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="download_link" name="download_link"
                                        value="{{ $application->download_url }}">
                                    @if ($errors->has('download_link'))
                                        <span class="help-block" style="color:red">
                                            * <strong>{{ $errors->first('download_link') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-lg-offset-2 col-lg-10">
                                    <div class="pull-right">
                                        <input class="btn btn-danger" type="submit" value="Submit">
                                        <a href="{{ route($_base_route) }}" class="btn btn-default"
                                            type="button">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- ck-editor -->
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('article-ckeditor');
        CKEDITOR.replace('subscription-ckeditor', {
            toolbar: 'standard',
            allowedContent: 'p b i ul li; img[!src]',
            width: "800px",
            height: "300px"
        });
    </script>
    <script>
        function previewImage(input) {
            var file = $("input[type=file]").get(0).files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function() {
                    $('#previewImg').attr("src", reader.result);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
