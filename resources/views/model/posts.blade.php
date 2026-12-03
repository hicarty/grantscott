@extends('model.layout')

@section('content')
    @if ($heading)
        <h1 class="mp-sr-only">{{ $heading }}</h1>
    @endif

    @if (count($posts))
        <ul class="mp-strip">
            @foreach ($posts as $post)
                <li class="mp-strip__item">
                    @include('model.partials._embed', ['post' => $post, 'label' => "{$post['client']} — {$post['category']}"])
                    <div class="mp-caption">
                        <p>{{ $post['client'] }}</p>
                        <p class="mp-muted">{{ $post['category'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="mp-muted mp-notice">{{ $empty }}</p>
    @endif
@endsection
