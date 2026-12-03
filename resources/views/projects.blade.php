@extends('layouts.template')

@section('content')
  <!-- TITLE -->
  <div id="vb_title">
  </div>

  @include('partials/_nav')

  <!-- BODY_TEXT -->
  <div class="main_content">
    <!-- COLLECTION CONTENT -->
    <ul id="vb_thumbs_container">

        <li class="p_item">
          <div title="Open Antiques Roadshow" style="overflow:hidden;">
            <a href="/album/antiques-roadshow?p=1" target="_self">
              <figure style="margin-top:-72px;margin-left:-13px;border:0" data-src="https://imageproxy.viewbook.com/23228/22adfec36eb9757102b1fd97618a6122_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="480.0"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/antiques-roadshow?p=1" class="vb_presentation_title" target="_self">Antiques Roadshow</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Crash Happy: A Night At The Bangers" style="overflow:hidden;">
            <a href="/album/crash-happy-a-night-at-the-bangers?p=1" target="_self">
              <figure style="margin-top:-122px;margin-left:-19px;border:0" data-src="https://imageproxy.viewbook.com/d529531923561b51c2accc1a7ae3902b_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="330.2634593356243"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/crash-happy-a-night-at-the-bangers?p=1" class="vb_presentation_title" target="_self">Crash Happy: A Night At The Bangers</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Shanghai Sink" style="overflow:hidden;">
            <a href="/album/shanghai-sink?p=1" target="_self">
              <figure style="margin-top:-30px;margin-left:-1px;border:0" data-src="https://imageproxy.viewbook.com/355f4db0e8a1b65c8e19dd4c1d782971_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="240.0"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/shanghai-sink?p=1" class="vb_presentation_title" target="_self">Shanghai Sink</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Walk Series" style="overflow:hidden;">
            <a href="/album/walk-series?p=1" target="_self">
              <figure style="margin-top:-74px;margin-left:-16px;border:0" data-src="https://imageproxy.viewbook.com/bcb386f704aa1f10d97f72b40bcaf674_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="388.5714285714286"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/walk-series?p=1" class="vb_presentation_title" target="_self">Walk Series</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Constructs" style="overflow:hidden;">
            <a href="/album/constructs?p=1" target="_self">
              <figure style="margin-top:0px;margin-left:0px;border:0" data-src="https://imageproxy.viewbook.com/86f26f9300a7db511a991b623aa1e04e_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="320.0"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/constructs?p=1" class="vb_presentation_title" target="_self">Constructs</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Marks" style="overflow:hidden;">
            <a href="/album/marks?p=1" target="_self">
              <figure style="margin-top:0px;margin-left:0px;border:0" data-src="https://imageproxy.viewbook.com/79df9f1e9296e95e23cc11a7a82354ca_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="320.0"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/marks?p=1" class="vb_presentation_title" target="_self">Marks</a></h5>
          </div>
        </li>

        <li class="p_item">
          <div title="Open Rhythmic Observations" style="overflow:hidden;">
            <a href="/album/rhythmic-observations?p=1" target="_self">
              <figure style="margin-top:0px;margin-left:0px;border:0" data-src="https://imageproxy.viewbook.com/43d448252a5f6961b019b802a6d2d376_hd.jpg?fit=max&amp;w=320" data-width="320" data-height="240.0"></figure>
            </a>
          </div>
          <div class="p_specs">
            <h5>
                <a href="/album/rhythmic-observations?p=1" class="vb_presentation_title" target="_self">Rhythmic Observations</a></h5>
          </div>
        </li>

        <!-- MODELMANAGEMENT.COM PHOTOS -->
        @foreach ($photos ?? [] as $photo)
            @include('partials/_photo-item', ['photo' => $photo])
        @endforeach
    </ul>
@endsection