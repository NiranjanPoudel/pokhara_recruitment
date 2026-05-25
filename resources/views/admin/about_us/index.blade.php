@extends('admin.layouts.app')

@section('content')

@include('admin.common.flash_message')
<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
                <span><b>Pokhara Recruitment Introduction</b></span>
            </header>
            <div class="panel-body">
                <form class=" form-horizontal" method="POST" action="{{ route('admin.about.update',$about->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">About Image(<em
                                style="color:red">*</em>)</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="about_image"
                                accept="image/png, image/gif, image/jpeg ,image/webp" onchange="previewImage(this)"
                                value="{{ $about->about_image }}">
                            <img id="previewImg" src="{{ asset('image/about/' . $about->about_image) }}"
                                alt="" style="max-width: 130px; margin-top: 20px;">
                            @if ($errors->has('image'))
                                <span class="help-block" style="color:red">
                                    * <strong>{{ $errors->first('image') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">About Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="about_description" id="article-ckeditor-mission">{!! $about->about_description !!}</textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">President Image(<em
                                style="color:red">*</em>)</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="president_image"
                                accept="image/png, image/gif, image/jpeg ,image/webp" onchange="previewImage(this)"
                                value="{{ $about->president_image }}">
                            <img id="previewImg" src="{{ asset('image/about/' . $about->president_image) }}"
                                alt="" style="max-width: 130px; margin-top: 20px;">
                            @if ($errors->has('image'))
                                <span class="help-block" style="color:red">
                                    * <strong>{{ $errors->first('image') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">President Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="president_description" id="article-ckeditor-objectives">{!! $about->president_description !!}</textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10">
                            <div class="">
                                <input class="btn btn-danger" type="submit" value="Update">
                                <a href="{{ route('admin.about') }}" class="btn btn-default" type="button">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
       </section>
    </div>
</div>
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>

    <script>
        CKEDITOR.replace( 'article-ckeditor' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-vision' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-mission' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-objectives' );
    </script>
@endsection
