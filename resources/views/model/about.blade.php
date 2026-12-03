@extends('model.layout')

@section('content')
    <article class="mp-article">
        <h1>{{ config('portfolio.name') }}</h1>
        <p>{{ config('portfolio.description') }}</p>
        @foreach ($sections as $section)
            <section>
                <h2>{{ $section['title'] }}</h2>
                <p>
                    @foreach ($section['clients'] as $slug => $client)
                        <span><a class="mp-link" href="{{ route('model.client', $slug) }}">{{ $client['name'] }}</a>@if (! $loop->last), @endif</span>
                    @endforeach
                </p>
            </section>
        @endforeach
        <p><a class="mp-link" href="{{ route('model.contact') }}">Bookings &amp; enquiries &rarr;</a></p>
    </article>
@endsection
