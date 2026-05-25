@extends('frontend.layouts.app')
@section('title', 'Nepal Foreign Trade Association')
@section('content')
<div class="lightbox-gallery">
    <div class="gallery">
        @foreach($gallery as $gal)
            <div class="col-md-12">
                <div class="gallery-title">
                    {{$gal->title}}
                </div>
            </div>
            <div class="gallery-item">
                @foreach(json_decode($gal->image) as $index => $img)
                    {{-- <a href="javascript:(void);" data-lightbox="photos"> --}}
                        <img class="gallery-image img-fluid" src="{{ asset('image/gallery/'.$img) }}">
                    {{-- </a> --}}
                @endforeach
            </div>
        @endforeach
    </div>
</div>

@endsection