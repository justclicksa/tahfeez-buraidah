@php
    $footSocials = [
        'social_tiktok' => 'fa-tiktok',
        'social_instagram' => 'fa-instagram',
        'social_youtube' => 'fa-youtube',
        'social_twitter' => 'fa-x-twitter',
        'social_snapchat' => 'fa-snapchat-ghost',
    ];
@endphp
<footer class="columns footer custom-footer" style="background-color: var(--footer-bg) !important;">
    <div class="container is-max-widescreen">
        <div class="columns is-multiline is-rtl">
            <div class="column is-5-desktop is-6-tablet">
                <h4 class="title is-cos-4 custom-title-spacing">من نحن</h4>
                <p style="font-size: 14px;">{{ setting('footer_about', 'جمعية خيرية تقدم خدمة تعليم كتاب الله عز و جل لجميع فئات المجتمع') }}</p>
                <p style="font-size: 14px;">تأسست عام {{ setting('founding_year', '1403 هـ') }} بترخيص وزاري رقم {{ setting('license_number', '3104') }}</p>
            </div>

            <div class="column is-2-desktop is-6-tablet">
                <h4 class="title is-cos-4 custom-title-spacing">روابط مهمة</h4>
                <ul class="custom-list">
                    <li><a href="{{ route('transparency') }}" class="custom-link is-size-cos">السياسات و اللوائح</a></li>
                    <li><a href="{{ route('about') }}" class="custom-link is-size-cos">عن الجمعية</a></li>
                    <li><a href="{{ route('donate.accounts') }}" class="custom-link is-size-cos">الحسابات البنكية</a></li>
                    <li><a href="{{ route('jobs') }}" class="custom-link is-size-cos">التوظيف</a></li>
                </ul>
            </div>

            <div class="column is-2-desktop is-6-tablet">
                <h4 class="title is-cos-4 custom-title-spacing">تواصل معنا</h4>
                <ul class="custom-list">
                    <li><a href="{{ route('visit-request') }}" class="custom-link is-size-cos">طلب زيارة</a></li>
                    <li><a href="{{ route('complaints') }}" class="custom-link is-size-cos">الشكاوي و الإقتراحات</a></li>
                    @if (setting('contact_phone'))
                        <li><a href="tel:{{ setting('contact_phone') }}" class="custom-link is-size-cos">{{ setting('contact_phone') }}</a></li>
                    @endif
                </ul>
            </div>

            <div class="column is-3-desktop is-6-tablet is-flex is-flex-direction-column">
                <h4 class="title is-cos-4 custom-title-spacing">وسائل التواصل الإجتماعي</h4>
                <div class="custom-social-links">
                    @foreach ($footSocials as $key => $icon)
                        @if (setting($key))
                            <a href="{{ setting($key) }}" target="_blank" class="custom-icon"><i class="fab {{ $icon }}"></i></a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <hr class="custom-hr">

        <div class="columns mt-0 is-vcentered is-rtl is-mobile custom-bottom-row">
            <div class="column is-8-desktop is-6-mobile is-flex is-align-items-center">
                <div class="custom-logo-container">
                    <img class="pl-4" style="max-height: 80px; padding: 0px;" src="{{ asset_url(setting('logo_white'), 'assets/img/logo-white2.png') }}" alt="">
                    <span class="pt-4 custom-logo-text">{{ setting('association_name', 'الجمعية الخيرية لتحفيظ القرآن الكريم ببريدة') }}</span>
                </div>
            </div>
            <div class="column is-4-desktop is-6-mobile has-text-right-desktop has-text-centered-mobile">
                <p style="padding-top: 1.5rem;" class="custom-copyright is-size-cos">
                    {{ setting('copyright', 'جميع الحقوق محفوظة لتحفيظ البريدة © 2025') }}
                </p>
                <div class="license-badge-wrap">
                    <button type="button" class="license-badge" onclick="openLicense()">
                        <img src="{{ asset_url(setting('ncnp_logo'), 'assets/img/ncnp-logo.svg') }}" alt="المركز الوطني لتنمية القطاع غير الربحي" class="license-badge-logo" style="height: {{ setting('ncnp_logo_size', '72') }}px">

                        <span>ترخيص الجمعية رقم {{ setting('license_number', '3104') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</footer>

<div id="licenseModal" class="license-modal" onclick="closeLicense(event)">
    <div class="license-modal-inner">
        <button type="button" class="license-modal-close" onclick="closeLicense(event, true)" aria-label="إغلاق">&times;</button>
        <img src="{{ setting('license_image') ? asset(setting('license_image')) : asset('assets/img/ncnp-logo.svg') }}" alt="ترخيص الجمعية">
    </div>
</div>
<script>
        function openLicense() {
            document.getElementById('licenseModal').classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
        function closeLicense(e, force) {
            if (force || e.target.id === 'licenseModal') {
                document.getElementById('licenseModal').classList.remove('is-open');
                document.body.style.overflow = '';
            }
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var m = document.getElementById('licenseModal');
                if (m && m.classList.contains('is-open')) {
                    m.classList.remove('is-open');
                    document.body.style.overflow = '';
                }
            }
        });
    </script>
