@extends('public.layouts.app')

@section('title', 'الشكاوى والاقتراحات')

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><a href="{{ route('complaints') }}" aria-current="page">الشكاوي و الإقتراحات</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الشكاوي و الإقتراحات</h1>
        </div>
    </div>

    <div class="columns container">
        <div class="column is-6-desktop is-offset-3">
            <form id="validation-form" action="{{ route('complaints.store') }}" method="POST" dir="rtl" style="margin: 40px auto; padding: 40px;">
                @csrf
                <h2 class="title is-5 has-text-right">نموذج تقديم شكوى أو اقتراح</h2>

                @if(session('success'))
                    <div class="notification is-success">{{ session('success') }}</div>
                @endif

                <div style="font-size: 14px;" class="field">
                    <label class="label has-text-right">الإسم:</label>
                    <div class="control">
                        <input class="input is-medium is-size-6 @error('full_name') is-danger @enderror" type="text" id="full-name" name="full_name" required dir="rtl" placeholder="أدخل اسمك الكامل" value="{{ old('full_name') }}">
                    </div>
                    <p class="help is-danger" id="error-name" style="display: none;"></p>
                    @error('full_name')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">رقم التواصل:</label>
                    <div class="control">
                        <input class="input is-medium is-size-6 @error('contact_number') is-danger @enderror" type="tel" id="contact-number" name="contact_number" required dir="rtl" pattern="[0-9]{9,15}" placeholder="05xxxxxxxx" value="{{ old('contact_number') }}">
                    </div>
                    <p class="help is-danger" id="error-phone" style="display: none;"></p>
                    @error('contact_number')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">هل أنت؟</label>
                    <div class="control" id="user-type-control" style="display: flex; flex-wrap: wrap; gap: 20px;">
                        <label class="radio"><input type="radio" name="user_type" value="student" required @checked(old('user_type') === 'student')> طالب</label>
                        <label class="radio"><input type="radio" name="user_type" value="teacher" @checked(old('user_type') === 'teacher')> معلم</label>
                        <label class="radio"><input type="radio" name="user_type" value="parent" @checked(old('user_type') === 'parent')> ولي أمر</label>
                        <label class="radio"><input type="radio" name="user_type" value="staff" @checked(old('user_type') === 'staff')> منسوب</label>
                        <label class="radio"><input type="radio" name="user_type" value="other" @checked(old('user_type') === 'other')> غير ذلك</label>
                    </div>
                    <p class="help is-danger" id="error-usertype" style="display: none;"></p>
                    @error('user_type')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="label has-text-right">الشكوى أو الإقتراح:</label>
                    <div class="control">
                        <textarea class="textarea is-medium is-size-6 @error('message') is-danger @enderror" id="complaint-suggestion" name="message" rows="6" required dir="rtl" placeholder="اكتب شكواك أو اقتراحك بالتفصيل هنا...">{{ old('message') }}</textarea>
                    </div>
                    <p class="help is-danger" id="error-message" style="display: none;"></p>
                    @error('message')
                        <p class="help is-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field is-grouped" style="margin-top: 30px;">
                    <div class="control">
                        <button style="background-color: #007497;" type="submit" class="button is-link">إرسال</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/complaints.js') }}"></script>
@endpush
