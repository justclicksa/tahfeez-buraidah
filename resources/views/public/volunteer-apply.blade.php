@extends('public.layouts.app')

@section('title', 'التقديم على التطوع')

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('volunteer') }}">التطوع</a></li>
                        <li class="is-active"><a href="#" aria-current="page">التقديم على فرصة</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">التقديم على فرصة</h1>
        </div>
    </div>

    <section class="section">
        <div class="container" style="max-width: 500px;">
            <h1 class="title is-5 has-text-right">النموذج الإلكتروني للتطوع</h1>

            @if(session('success'))
                <div class="notification is-success">{{ session('success') }}</div>
            @endif

            <form id="registrationForm" dir="rtl" method="POST" action="{{ route('volunteer.apply.store') }}">
                @csrf

                <div class="field">
                    <label class="label">الاسم</label>
                    <div class="control">
                        <input class="input @error('name') is-danger @enderror" type="text" name="name" id="nameInput" placeholder="أدخل اسمك بالكامل" value="{{ old('name') }}" required>
                    </div>
                    @error('name')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label">رقم الهوية</label>
                    <div class="control">
                        <input class="input @error('national_id') is-danger @enderror" type="text" name="national_id" id="idInput" placeholder="أدخل رقم الهوية (10 أرقام)" value="{{ old('national_id') }}" required pattern="[0-9]{10}">
                    </div>
                    @error('national_id')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label">رقم الجوال</label>
                    <div class="control">
                        <input class="input @error('phone') is-danger @enderror" type="tel" name="phone" id="phoneInput" placeholder="05xxxxxxxx" value="{{ old('phone') }}" required pattern="05[0-9]{8}">
                    </div>
                    @error('phone')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label">الجنس</label>
                    <div class="control" id="genderControl">
                        <label class="radio">
                            <input type="radio" name="gender" value="male" id="maleRadio" {{ old('gender') == 'male' ? 'checked' : '' }} required>
                            ذكر
                        </label>
                        <label class="radio mr-5">
                            <input type="radio" name="gender" value="female" id="femaleRadio" {{ old('gender') == 'female' ? 'checked' : '' }}>
                            أنثى
                        </label>
                    </div>
                    @error('gender')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label">الفرصة التطوعية</label>
                    <div class="control">
                        <div class="select is-fullwidth @error('opportunity_id') is-danger @enderror">
                            <select name="opportunity_id" id="opportunityInput">
                                <option value="">اختر الفرصة التطوعية</option>
                                @foreach($opportunities as $opp)
                                    <option value="{{ $opp->id }}" {{ old('opportunity_id', $opportunity->id ?? '') == $opp->id ? 'selected' : '' }}>{{ $opp->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('opportunity_id')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field is-grouped is-grouped-right">
                    <div class="control">
                        <button style="background-color: #007497;" class="button is-link" type="submit">إرسال</button>
                    </div>
                    <div class="control">
                        <button class="button is-light" type="reset">إلغاء</button>
                    </div>
                </div>
            </form>

        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        document.querySelectorAll('.input').forEach(input => {
            input.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-danger');
                }
            });
        });
    });
</script>
@endpush
