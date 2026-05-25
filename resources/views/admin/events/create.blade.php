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
                    <a href="{{ route($_base_route) }}" class="btn btn-info btn-md"><i class="fa fa-arrow-left"> Back</i></a>
                </div>
                <br>
                <br>
                <div class=" form">
                    <form class="form-horizontal" method="POST" action="{{route($_base_route.'.store')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-lg-8 col-md-8 col-xs-8">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Title</label>
                                        <input class=" form-control" type="text" id="title" name="title" value="">
                                        @if ($errors->has('name'))
                                            <span class="help-block" style="color:red">
                                                * <strong>{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>                                    
                                </div>
                            </section>
                        </div>
                        <div class="col-lg-4 col-md-4 col-xs-4">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class=""> Event Date</label>
                                        <input class=" form-control" type="text" id="event_date" name="event_date" value="">
                                        @if ($errors->has('event_date'))
                                            <span class="help-block" style="color:red">
                                                * <strong>{{ $errors->first('event_date') }}</strong>
                                            </span>
                                        @endif
                                    </div>                                    
                                </div>
                            </section>
                        </div>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <div class="form-group ">
                                <label for="image" class="">Image</label>
                                <input class=" form-control" type="file" id="image" name="image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)">
                                <img id="previewImg" alt="" style="max-width: 130px; margin-top: 20px;">
                                @if ($errors->has('image'))
                                    <span class="help-block" style="color:red">
                                        * <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <div class="form-group ">
                                <label class="description">Description</label>
                                <textarea class=" form-control" name="description" id="article-ckeditor"></textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block" style="color:red">
                                        * <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-10 ml-4">
                                <div class="">
                                    <input class="btn btn-danger" type="submit" value="Submit">
                                    <a href="{{ route($_base_route) }}" class="btn btn-default" type="button">Cancel</a>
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
