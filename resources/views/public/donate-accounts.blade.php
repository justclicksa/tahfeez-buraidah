@extends('public.layouts.app')

@section('title', 'أرقام الحسابات')

@push('styles')
<style>
    .account-card {
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: none;
        text-align: center;
        height: 100%;
    }
    .bank-logo {
        background-color: #e0e0e0;
        width: 128px;
        height: 128px;
        margin: 0 auto 1.5rem auto;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        border-radius: 8px;
        overflow: hidden;
    }
    .bank-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .bank-title {
        color: #008ca7;
        font-size: 1rem;
        margin-bottom: 1.5rem !important;
    }
    .info-row {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        gap: 10px;
    }
    .info-label {
        font-size: .9rem;
        color: #4a4a4a;
    }
    .info-value {
        font-size: .8rem;
        color: #666;
    }
    .copy-btn {
        color: #999;
        cursor: pointer;
        transition: color 0.2s;
    }
    .copy-btn:hover {
        color: #008ca7;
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
            <h1 style="margin-top: 1rem;" class="title is-3">أرقام الحسابات</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="is-flex is-flex-wrap-wrap is-justify-content-center is-align-items-center container">
        <div class="columns is-multiline is-centered">

            @foreach ($accounts as $acc)
            <div class="column is-4">
                <div class="card account-card">
                    <div class="card-content">
                        <div class="bank-logo">
                            @if ($acc->bank_logo)
                                <img src="{{ asset($acc->bank_logo) }}" alt="{{ $acc->name }}">
                            @else
                                128 &times; 128
                            @endif
                        </div>
                        <p class="bank-title">{{ $acc->name }}</p>

                        <div class="info-row">
                            <i class="far fa-copy copy-btn" title="نسخ" onclick="copyText('{{ $acc->account_number }}', this)"></i>
                            <span class="info-label">رقم الحساب :</span>
                            <span class="info-value">{{ $acc->account_number }}</span>
                        </div>

                        <div class="info-row">
                            <i class="far fa-copy copy-btn" title="نسخ" onclick="copyText('{{ $acc->iban }}', this)"></i>
                            <span class="info-label">رقم الآيبان :</span>
                            <span class="info-value">{{ $acc->iban }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>

@endsection

@push('scripts')
<script>
    function copyText(text, el) {
        navigator.clipboard.writeText(text).then(function () {
            el.classList.replace('far', 'fas');
            setTimeout(function () {
                el.classList.replace('fas', 'far');
            }, 1000);
        });
    }
</script>
@endpush
