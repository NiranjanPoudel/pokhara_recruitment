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
                        <a href="{{ route($_base_route . '.create') }}" class="btn btn-success btn-xs"><i
                                class="fa fa-plus">Add
                                App</i></a>
                    </div>
                    <table class="table table-bordered table-striped" id="sliderTable">
                        <thead>
                            <tr role="row">
                                <th style="width:25px">#</th>
                                <th>Image</th>
                                <th style="width:250px">Title</th>
                                <th>Category</th>
                                <th>Rate</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                            <tbody>
                                @foreach ($application as $app)
                                <tr>
                                    <td>{{ $app->id }}</td>

                                    {{-- <td>{!! str_limit($app->description, 150) !!}</td> --}}
                                    <td>
                                        <img src="{{ asset('image/application/' . $app->image) }}" alt=""
                                            height="100" width="100">
                                    </td>
                                    <td>{{ $app->app_title }}</td>
                                    <td>{{ $app->categories->title }}</td>
                                    <td>{{ $app->rate }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route($_base_route . '.edit', $app->id) }}"
                                                class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                            <a href="{{ route($_base_route . '.delete', $app->id) }}"
                                                class="btn btn-danger btn-xs"
                                                onclick="return confirm('Are you sure you want to delete?')"><i
                                                    class="fa fa-trash-o"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" ></script>
    {{-- <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js">
    </script> --}}
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js">
    </script>
    <script>
        $(document).ready(function() {
            $('#sliderTable').DataTable();
        });
    </script>
@endpush
