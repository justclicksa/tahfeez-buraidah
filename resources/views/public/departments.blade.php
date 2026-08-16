@extends('public.layouts.app')

@section('title', 'الإدارات التعليمية')

@push('styles')
<style>

    .custom-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        border-radius: 1.5rem;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .custom-card:hover {
        transform: translateY(-5px);
    }

    .card-stats-section {
        background-color: #e6f1f5;
        padding: 1.5rem;
        margin-top: auto;
    }

    .stat-box {
        background: white;
        border-radius: 0.75rem;
        padding: 0.5rem;
        text-align: center;
        height: 100%;
    }

    .stat-label {
        font-size: 0.7rem;
        color: #007497;
        font-weight: 700;
        display: block;
        margin-bottom: 2px;
    }

    .stat-value {
        font-size: 1.1rem;
        font-weight: 800;
        color: #004a61;
    }

    .primary-bg-card {
        background-color: #007497;
        color: white;
        justify-content: center;
        text-align: center;
    }

    .section-title {
        color: #007497;
        font-weight: 800;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 50%;
        transform: translateX(50%);
        width: 60px;
        height: 4px;
        background-color: #007497;
        border-radius: 2px;
    }

    .department-logo {
        max-height: 70px;
        margin-bottom: 1rem;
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
                        <li class="is-active"><a href="#" aria-current="page">عن تحفيظ بريدة</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الإدارات التعليمية</h1>
        </div>
    </div>

    <section class="section">
        <div class="container">

            <div class="columns is-multiline">

                @foreach($departments as $department)
                    <div class="column is-6">
                        <div class="card custom-card">
                            <div class="card-content">
                                @if(!empty($department->logo))
                                    <img class="department-logo" src="{{ asset($department->logo) }}" alt="{{ $department->name }}">
                                @endif
                                <h3 class="card-title is-4 mb-3">{{ $department->name }}</h3>
                                @if(!empty($department->description))
                                    <p class="card-description is-6 has-text-grey leading-relaxed">
                                        {{ $department->description }}
                                    </p>
                                @endif
                            </div>
                            @if(!empty($department->stats) && count($department->stats))
                                <div class="card-stats-section">
                                    <p class="is-size-7 has-text-weight-bold mb-4" style="color: #007497;">{{ $department->name }} | بالأرقام</p>
                                    <div class="columns is-mobile is-multiline is-variable is-1">
                                        @foreach($department->stats as $stat)
                                            <div class="column is-3-tablet is-6-mobile">
                                                <div class="stat-box">
                                                    <span class="stat-label">{{ $stat['label'] }}</span>
                                                    <span class="stat-value">{{ $stat['value'] }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

@endsection
