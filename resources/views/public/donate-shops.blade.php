@extends('public.layouts.app')

@section('title', 'المتاجر الإلكترونية')

@push('styles')
<style>
    .donate-box {
        cursor: pointer; gap: 20px; background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px;
    }

    .donate-box p {
        font-size: 1rem; font-weight: bold; color: #333; margin-bottom: 10px;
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
                        <li class="is-active"><a href="#" aria-current="page">تبرع معنا</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">المتاجر الإلكترونية</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="is-flex is-flex-wrap-wrap is-justify-content-center is-align-items-center container">
        @foreach($stores as $store)
            <div class="column">
                <div onclick="window.open('{{ $store->url }}')" class="donate-box is-flex is-flex-direction-column is-justify-content-center is-align-items-center">
                    <figure class="image is-128x128">
                        @if($store->logo)
                            <img src="{{ asset($store->logo) }}" alt="{{ $store->name }}" />
                        @endif
                    </figure>
                    <div class="is-flex is-align-items-baseline">
                        <p class="ml-2">{{ $store->name }}</p>
                        <i style="font-size: 14px;" class="fa fa-external-link" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
