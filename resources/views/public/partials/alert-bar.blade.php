@php
    use App\Models\Alert;
    $alert = \Illuminate\Support\Facades\Schema::hasTable('alerts') ? Alert::active()->first() : null;
@endphp
@if($alert)
    <div id="topAlertBar" class="top-alert-bar" data-alert-id="{{ $alert->id }}"
         style="background: {{ $alert->bg_color ?: '#007497' }}; color: {{ $alert->text_color ?: '#ffffff' }};">
        <div class="top-alert-content">
            @if($alert->link)
                <a href="{{ $alert->link }}" style="color: inherit; text-decoration: underline;">{{ $alert->content }}</a>
            @else
                <span>{{ $alert->content }}</span>
            @endif
        </div>
        <button type="button" class="top-alert-close" onclick="dismissTopAlert()" aria-label="إغلاق" style="color: inherit;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <script>
        (function () {
            var bar = document.getElementById('topAlertBar');
            if (!bar) return;
            var id = bar.getAttribute('data-alert-id');
            try {
                if (localStorage.getItem('alert_dismissed_' + id)) {
                    bar.style.display = 'none';
                }
            } catch (e) {}
            window.dismissTopAlert = function () {
                bar.style.display = 'none';
                try { localStorage.setItem('alert_dismissed_' + id, '1'); } catch (e) {}
            };
        })();
    </script>
@endif
