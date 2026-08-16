@extends('public.layouts.app')

@section('title', 'تحفيظ بريدة في أرقام')

@push('styles')
<style>
    .saudi-real-estate-metrics {
        direction: rtl;
        text-align: center;
        padding: 64px 20px 72px 20px;
        font-family: "SFProAR", Helvetica, sans-serif;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 40px;
    }

    .info-icon {
        font-size: 1rem;
        color: #999;
        margin-right: 5px;
        cursor: pointer;
    }

    .metrics-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .metric-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1 1 180px;
        max-width: 200px;
    }

    .metric-icon-box {
        width: 50px;
        height: 50px;
        /* بلا خلفية: الأيقونات صور مفرّغة (مطابق للصفحة الرئيسية) */
        background-color: transparent;
        border-radius: 10px;
        margin-bottom: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .metric-icon-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .metric-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #007497;
        margin-bottom: 3px;
        white-space: nowrap;
    }

    .metric-label {
        font-size: 0.85rem;
        color: #0b220f;
        line-height: 1.3;
    }

    @media (max-width: 768px) {
        .metrics-list, .prize-list {
            gap: 15px;
        }
        .metric-item, .prize-item {
            flex: 1 1 120px;
        }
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
                        <li class="is-active"><a href="{{ route('stats') }}" aria-current="page">بوابة الخدمات</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">تحفيظ بريدة في أرقام</h1>
        </div>
    </div>

    <section class="saudi-real-estate-metrics">
        <h2 data-aos="fade-up" data-aos-duration="2000" class="section-title">
            أرقام و إحصائيات جمعية تحفيظ بريدة لعام 2025
        </h2>

        <ul data-aos="fade-up" data-aos-duration="2000" class="metrics-list">
            @foreach($statistics as $statistic)
                <li class="metric-item">
                    <div class="metric-icon-box">
                        @if(!empty($statistic->icon))
                            {{-- الأيقونة مخزَّنة كصورة مرفوعة من اللوحة (نفس عرض الصفحة الرئيسية) --}}
                            <img src="{{ asset($statistic->icon) }}" alt="{{ $statistic->label }}">
                        @endif
                    </div>
                    <div class="metric-value" data-count>{{ $statistic->value }}</div>
                    <div class="metric-label">{{ $statistic->label }}</div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
