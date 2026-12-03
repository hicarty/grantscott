@extends('layouts.template')

@section('content')
    <div class='header'>
        <div class="page_ratio">
            <!-- TITLE -->
            <div id="vb_title">
            </div>

            @include('partials/_nav')

        </div>
    </div>
    <!-- body_text -->
    <div class="main_content">
        <div class="vb_album_container"></div>

        <!-- MODELMANAGEMENT.COM PHOTOS -->
        <ul id="vb_thumbs_container">
            @foreach ($photos ?? [] as $photo)
                @include('partials/_photo-item', ['photo' => $photo])
            @endforeach
        </ul>
    </div>
@endsection