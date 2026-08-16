@php
    $socials = [
        'social_tiktok' => 'fa-tiktok',
        'social_instagram' => 'fa-instagram',
        'social_youtube' => 'fa-youtube',
        'social_twitter' => 'fa-x-twitter',
        'social_snapchat' => 'fa-snapchat-ghost',
    ];

    $menuItems = \Illuminate\Support\Facades\Schema::hasTable('menu_items')
        ? \App\Models\MenuItem::topLevel()->where('is_active', true)
            ->with(['children' => fn ($q) => $q->where('is_active', true)])
            ->get()
        : collect();
@endphp
<div class="columns header">
    <nav style="width: 100%;" class="navbar SFProAR-medium" role="navigation" aria-label="main navigation">
        <div style="height: 62px;" class="navbar-brand">
            <a class="logo navbar-item" href="{{ route('home') }}">
                <img class="logo" style="max-height: 120px;" src="{{ asset_url(setting('logo'), 'assets/img/logo.png') }}" alt="تحفيظ بريدة">
            </a>
            <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarMain">
                <span aria-hidden="true"></span><span aria-hidden="true"></span>
                <span aria-hidden="true"></span><span aria-hidden="true"></span>
            </a>
        </div>

        <div id="navbarMain" class="navbar-menu">
            <div class="navbar-start is-align-items-center">
                @foreach($menuItems as $item)
                    @php
                        $children = $item->children;
                        $hasTarget = $item->value && in_array($item->type, ['route', 'page', 'url']);
                    @endphp
                    @if($children->count())
                        <div class="navbar-item has-dropdown is-hoverable">
                            <a class="navbar-link is-arrowless" @if($hasTarget) href="{{ $item->url() }}" @endif>{{ $item->title }}</a>
                            <div class="navbar-dropdown">
                                @if($hasTarget)
                                    <a href="{{ $item->url() }}" class="navbar-item">{{ $item->title }}</a>
                                    <hr class="navbar-divider">
                                @endif
                                @foreach($children as $child)
                                    <a href="{{ $child->url() }}" class="navbar-item">{{ $child->title }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $item->url() }}"
                           class="navbar-item hvr-underline-from-center {{ ($item->type === 'route' && $item->value && request()->routeIs($item->value)) ? 'active' : '' }}">
                            <span>{{ $item->title }}</span>
                        </a>
                    @endif
                @endforeach
            </div>

            <div class="navbar-end">
                <div class="navbar-item">
                    <div style="padding-left: 24px;" class="custom-social-links">
                        @foreach ($socials as $key => $icon)
                            @if (setting($key))
                                <a href="{{ setting($key) }}" target="_blank" class="custom-icon-top"><i class="fab {{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </nav>
</div>
