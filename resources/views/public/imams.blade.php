@extends('public.layouts.app')

@section('title', 'أئمة بريدة')

@push('styles')
<style>
    .imams-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
        padding: 48px;
    }
    .imam-card {
        background: #fff;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .imam-card:hover { transform: translateY(-5px); box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12); }
    .imam-photo {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #9DDAE5;
        margin-bottom: 14px;
        background: #f4f6f8;
    }
    .imam-photo--placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.6rem;
        color: #fff;
        background: linear-gradient(135deg, #007497, #005f7a);
        border-color: transparent;
    }
    .imam-name { color: #072C49; font-weight: bold; font-size: 16px; }
    .imam-mosque { color: #007497; font-size: 13px; margin-top: 4px; }
    .imam-audio { width: 100%; margin-top: 14px; }
    .imam-map-btn { margin-top: 12px; }
</style>
@endpush

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><a href="#" aria-current="page">أئمة بريدة</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">أئمة بريدة</h1>
        </div>
    </div>

    @if($imams->count())
        <div class="imams-grid">
            @foreach($imams as $imam)
                <div class="imam-card">
                    @if($imam->photo)
                        <img class="imam-photo" src="{{ asset($imam->photo) }}" alt="{{ $imam->name }}">
                    @else
                        <div class="imam-photo imam-photo--placeholder">{{ mb_substr($imam->name, 0, 1) }}</div>
                    @endif

                    <div class="imam-name">{{ $imam->name }}</div>
                    @if($imam->mosque_name)
                        <div class="imam-mosque"><i class="fa-solid fa-mosque"></i> {{ $imam->mosque_name }}</div>
                    @endif

                    @if($imam->audio)
                        <audio class="imam-audio" controls preload="none" src="{{ asset($imam->audio) }}"></audio>
                    @endif

                    @if($imam->mosque_location)
                        <a class="button is-small is-info is-light imam-map-btn" href="{{ $imam->mosque_location }}" target="_blank" rel="noopener">
                            <span class="icon is-small"><i class="fa-solid fa-location-dot"></i></span>
                            <span>موقع المسجد</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div style="padding: 64px; text-align: center;">
            <p class="has-text-grey">سيتم إضافة الأئمة قريباً.</p>
        </div>
    @endif
@endsection
