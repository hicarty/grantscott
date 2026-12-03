<li class="p_item">
  <div title="View {{ $photo['title'] }} on {{ $photo['source_name'] }}" style="overflow:hidden;">
    <a href="{{ $photo['source_url'] }}" target="_blank" rel="noopener">
      <img src="{{ URL::to($photo['src']) }}" alt="{{ $photo['alt'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" loading="lazy" style="display:block;width:100%;height:100%;object-fit:cover;object-position:center top;border:0">
    </a>
  </div>
  <div class="p_specs">
    <h5>
        <a href="{{ $photo['source_url'] }}" class="vb_presentation_title" target="_blank" rel="noopener">{{ $photo['title'] }}</a></h5>
    <p>Source: <a href="{{ $photo['source_url'] }}" target="_blank" rel="noopener">{{ $photo['source_name'] }}</a></p>
  </div>
</li>
