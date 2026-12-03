@extends('model.layout')

@section('content')
    <h1 class="mp-sr-only">Clients</h1>
    <div class="mp-clients">
        @foreach ($sections as $section)
            <section class="mp-clients__section">
                <h2 class="mp-muted">{{ $section['title'] }}</h2>
                <ul class="mp-clients__grid">
                    @foreach ($section['clients'] as $client)
                        <li class="mp-clients__item">
                            @if ($client['cover'])
                                @include('model.partials._embed', ['post' => $client['cover'], 'label' => $client['name']])
                            @else
                                <a class="mp-clients__placeholder" href="{{ route('model.client', $client['slug']) }}">{{ $client['name'] }}</a>
                            @endif
                            <a class="mp-clients__name" href="{{ route('model.client', $client['slug']) }}">{{ $client['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
@endsection
