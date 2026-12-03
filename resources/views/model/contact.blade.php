@extends('model.layout')

@section('content')
    <article class="mp-article mp-article--compact">
        <h1>Contact</h1>
        <p>For bookings, castings and enquiries, please get in touch by email.</p>
        <p><a class="mp-link" href="mailto:{{ config('portfolio.email') }}">{{ config('portfolio.email') }}</a></p>
    </article>
@endsection
