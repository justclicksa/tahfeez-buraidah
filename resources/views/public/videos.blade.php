@extends('public.layouts.app')

@section('title', 'الإنتاج المرئي')

@push('styles')
<style>
    .video-card { cursor: pointer; transition: 0.3s; border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .video-card:hover { transform: translateY(-10px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
    .video-thumbnail { position: relative; border-radius: 15px 15px 0 0; overflow: hidden; }
    .play-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(43, 108, 176, 0.4); display: flex; align-items: center;
        justify-content: center; opacity: 0; transition: 0.3s;
    }
    .video-card:hover .play-overlay { opacity: 1; }
    .modal-content { width: 95% !important; max-width: 900px; }
    .video-container { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; background: #000; border-radius: 10px; }
    .video-container iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
    /* .section-title { border-right: 5px solid #2b6cb0; padding-right: 15px; } */

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 40px;
        text-align: center;
    }
</style>
@endpush

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('media.center') }}">المركزالإعلامي</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الإنتاج المرئي</h1>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="mb-6">
                <h1 class="section-title">مكتبة الفيديو</h1>
            </div>

            <div class="columns is-multiline">

                @foreach($videos as $v)
                <div class="column is-4">
                    <div class="card video-card" onclick="openVideo('{{ $v->embed_url }}')">
                        <div class="card-image video-thumbnail">
                            <figure class="image is-16by9">
                                <img src="{{ $v->auto_thumbnail }}" alt="{{ $v->title }}">
                                <div class="play-overlay">
                                    <span style="font-size: 16px;" class="tag is-rounded">▶ تشغيل</span>
                                </div>
                            </figure>
                        </div>
                        <div class="card-content">
                            <p class="title is-6">{{ $v->title }}</p>
                            @if($v->category)
                            <p class="subtitle is-7 has-text-info">{{ $v->category }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>

    <div id="video-modal" class="modal">
        <div class="modal-background" onclick="closeVideo()"></div>
        <div class="modal-content">
            <div class="video-container">
                <iframe id="video-frame"
                        src=""
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                </iframe>
            </div>
        </div>
        <button class="modal-close is-large" aria-label="close" onclick="closeVideo()"></button>
    </div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('video-modal');
    const videoFrame = document.getElementById('video-frame');

    function openVideo(url) {
        videoFrame.src = url + "?autoplay=1&rel=0&showinfo=0";
        modal.classList.add('is-active');
        document.documentElement.classList.add('is-clipped');
    }

    function closeVideo() {
        modal.classList.remove('is-active');
        videoFrame.src = "";
        document.documentElement.classList.remove('is-clipped');
    }
</script>
@endpush
