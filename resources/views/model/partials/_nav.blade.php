<ul class="mp-nav">
    @foreach ($navItems as $url => $label)
        <li><a href="{{ $url }}" @if (url()->current() === $url) aria-current="page" @endif>{{ $label }}</a></li>
    @endforeach
</ul>
