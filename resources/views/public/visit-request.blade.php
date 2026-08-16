@extends('public.layouts.app')

@section('title', 'طلب زيارة')

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><a href="{{ route('visit-request') }}" aria-current="page">طلب زيارة</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">طلب زيارة</h1>
        </div>
    </div>

    <div class="columns container">
        <div class="column is-6-desktop is-offset-3">
            @if(session('success'))
                <div class="notification is-success">{{ session('success') }}</div>
            @endif

            <form id="visit-form-validation" action="{{ route('visit-request.store') }}" method="POST" dir="rtl" style="margin: 40px auto; padding: 40px;">
                @csrf
                <h2 class="title is-5 has-text-centered">نموذج طلب زيارة</h2>

                <div class="field">
                    <label class="label has-text-right">الاسم:</label>
                    <div class="control">
                        <input class="input @error('name') is-danger @enderror" type="text" id="visitor-name" name="name" value="{{ old('name') }}" required dir="rtl" placeholder="أدخل اسمك الكامل">
                    </div>
                    @error('name')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">رقم التواصل:</label>
                    <div class="control">
                        <input class="input @error('contact_number') is-danger @enderror" type="tel" id="contact-phone" name="contact_number" value="{{ old('contact_number') }}" required dir="rtl" pattern="[0-9]{9,15}" placeholder="05xxxxxxxx">
                    </div>
                    @error('contact_number')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">البريد الإلكتروني:</label>
                    <div class="control">
                        <input class="input @error('email') is-danger @enderror" type="email" id="visitor-email" name="email" value="{{ old('email') }}" dir="ltr" placeholder="example@domain.com">
                    </div>
                    @error('email')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">الجهة:</label>
                    <div class="control">
                        <input class="input @error('organization') is-danger @enderror" type="text" id="visitor-organization" name="organization" value="{{ old('organization') }}" dir="rtl" placeholder="اسم الشركة أو المؤسسة أو الجامعة">
                    </div>
                    @error('organization')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">هدف الزيارة:</label>
                    <div class="control">
                        <textarea class="textarea @error('purpose') is-danger @enderror" id="visit-purpose" name="purpose" rows="4" required dir="rtl" placeholder="اشرح الغرض من الزيارة بالتفصيل...">{{ old('purpose') }}</textarea>
                    </div>
                    @error('purpose')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field is-grouped" style="margin-top: 30px;">
                    <div class="control">
                        <button style="background-color: #007497;" type="submit" class="button is-link">إرسال طلب الزيارة</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
