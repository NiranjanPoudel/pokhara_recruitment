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
                    <a href="{{ route($_base_route.'.create') }}" class="btn btn-success btn-md"><i class="fa fa-plus"> Create </i></a>
                </div>
                <table class="table table-bordered table-striped" id="executiveTable">
                    <thead>
                        <tr role="row">
                            <th >#</th>
                            <th style="width: 200px">Image</th>
                            <th >Title</th>
                            <th >Status</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                   
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            @foreach($slider as $slider)
                            <tr>
                                <td>{{$slider->id}}</td>
                                <td>
                                    <img src="{{ asset('image/slider/'.$slider->image) }}" alt="" style="width:150px; height:70px">
                                </td>
                                <td>{{$slider->title }}</td>
                                <td>{{$slider->status }}</td>
                                <td>
                                <div class="btn-group">
                                    <a href="{{ route($_base_route.'.edit',$slider->id) }}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                    <a href="{{ route($_base_route.'.delete',$slider->id) }}" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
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
    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" ></script>
    <script>
        $(document).ready( function () {
            $('#executiveTable').DataTable();
        } );
    </script>
@endpush
