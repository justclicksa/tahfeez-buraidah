@extends('public.layouts.app')

@section('title', 'المركز الإعلامي')

@push('styles')
<style>
    /* --- Individual Card Styling --- */
    .media-card {
        background-color: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        padding: 20px;
        min-height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
        position: relative;
        font-family: Arial, sans-serif;
        text-align: right;
        gap: 20px;
    }

    /* --- Icon Styling (Top Right) --- */
    .card-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        width: calc(24px + 2 * 8px);
        height: calc(24px + 2 * 8px);
        background-color: #9ddae51f;
        border-radius: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        color: #007497;
    }

    /* --- Text Label Styling --- */
    .card-text {
        font-size: 1.1rem;
        font-weight: bold;
        font-family: 'SFProAR';
        color: #000;
        margin-top: auto;
        margin-bottom: 5px;
        width: 100%;
    }

    /* --- Arrow Button Styling (Bottom Left) --- */
    .card-arrow {
        position: absolute;
        bottom: 20px;
        left: 20px;
        width: 60px;
        height: 40px;
        background-color: #f8f8f8;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        content: '';
        font-size: 1.2rem;
        color: #000;
        transition: background-color 0.2s;
    }

    .card-arrow::before {
        content: '←';
    }

    .card-arrow:hover {
        background-color: #e8e8e8;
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
                        <li class="is-active"><a href="#" aria-current="page">المركز الإعلامي</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">المركز الإعلامي</h1>
        </div>
    </div>

    <div style="padding: 48px;padding-bottom: 24px;" class="columns is-multiline">
        @foreach($sections as $s)
            <div class="column is-3">
                <div class="media-card">
                    <div class="card-icon">
                        @if($s->icon)
                            <i class="{{ $s->icon }}"></i>
                        @endif
                    </div>
                    <div class="card-text">{{ $s->title }}</div>
                    <button onclick="window.location.href='{{ $s->link ? url($s->link) : '#' }}'" class="card-arrow" aria-label="التفاصيل"></button>
                </div>
            </div>
        @endforeach
    </div>
@endsection
