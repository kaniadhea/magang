@extends('layouts.virtual')

@section('content')
<div class="container-fluid p-0">

  <div class="text-end mt-2 me-3">
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-warning">Logout</button>
    </form>
</div>

<!-- Header Menu -->
<header> 
    <div class="header-logo"></div> 

    <a id="header-menu-trigger" href="#0">
        <span class="header-menu-text">Menu</span>
        <span class="header-menu-icon"></span>
    </a> 

    <nav id="menu-nav-wrap">
        <a href="#0" class="close-button" title="close"><span>Close</span></a>	
        <h3>Virtual Tour</h3>  
        <ul class="nav-list">
            @foreach($scenes as $scene)
                <li><a class="smoothscroll" onclick="loadScene({{ $scene->id }})">{{ $scene->title }}</a></li>
            @endforeach					
        </ul>		
    </nav> 
</header> 

<!-- Slider / Denah -->
<div class="sliderWrap">
    <ul>
        <li class="info">
            <i class="fa fa-map" aria-hidden="true"></i>
            <div class="sliderBar">
                <a onclick="showModal()"><p>Denah Kampus</p></a>
            </div>
        </li>
    </ul>
</div>

<!-- Modal Denah -->
<div class="modal fade" id="denahModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <img src="{{ asset('/img/DenahFT.jpg') }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Pannellum Viewer -->
<section id="pannellum">
    <div class="overlay"></div>
</section>

</div>

<script>
    var load = pannellum.viewer('pannellum', {
        "default": {
            "firstScene": "{{ $fscene ? $fscene->id : '' }}",
            "author": "PT Dahana",
            "autoLoad": true,
            "sceneFadeDuration": 2000,
            "autoRotate": -1,
            "autoRotateInactivityDelay": 30000
        },
        "scenes": { 
            @foreach($scenes as $scene)
            "{{ $scene->id }}": {
                "title": "{{ $scene->title }}",
                "hfov": {{ $scene->hfov ?? 100 }},
                "pitch": {{ $scene->pitch ?? 0 }},
                "yaw": {{ $scene->yaw ?? 0 }},
                "type": "{{ $scene->type ?? 'equirectangular' }}",
                "panorama": "{{ $scene->image ? asset('/img/uploads/' . $scene->image) : '' }}",
                "hotSpots": [
                    @foreach($hotspots->where('sourceScene', $scene->id) as $hotspot)
                    {
                        "pitch": {{ $hotspot->pitch ?? 0 }},
                        "yaw": {{ $hotspot->yaw ?? 0 }},
                        "type": "{{ $hotspot->type }}",
                        "text": "{{ $hotspot->info ?? '' }}",
                        @if($hotspot->type == "scene")
                        "sceneId": "{{ $hotspot->targetScene }}"
                        @endif
                    },
                    @endforeach
                ]
            },
            @endforeach
        }
    });

    function loadScene(clicked_id){
        load.loadScene(clicked_id);
    }

    function showModal(){
        $('#denahModal').modal('show');
    }

    $("#menu-nav-wrap > ul > li > a").on('click', function(){
        $(".close-button").click();
    });
</script>
@endsection
