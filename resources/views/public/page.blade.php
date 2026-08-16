@extends('public.layouts.app')

@section('title', $page->title)

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><a href="#" aria-current="page">{{ $page->title }}</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">{{ $page->title }}</h1>
        </div>
    </div>

    <div class="container" style="padding: 32px 24px 64px;">
        @if($page->content)
            <div class="page-content content">
                {!! $page->content !!}
            </div>
        @endif

        @foreach(($page->blocks ?? []) as $block)
            @php $type = $block['type'] ?? ''; @endphp

            @if($type === 'heading')
                <h2 class="page-block-heading">{{ $block['text'] ?? '' }}</h2>

            @elseif($type === 'text')
                <div class="page-content content">{!! $block['html'] ?? '' !!}</div>

            @elseif($type === 'image' && !empty($block['src']))
                <figure class="page-block-image">
                    <img src="{{ asset($block['src']) }}" alt="{{ $block['caption'] ?? '' }}">
                    @if(!empty($block['caption']))
                        <figcaption>{{ $block['caption'] }}</figcaption>
                    @endif
                </figure>

            @elseif($type === 'video' && !empty($block['url']))
                @php
                    $url = $block['url'];
                    $vid = null;
                    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
                        $vid = $m[1];
                    }
                @endphp
                <div class="page-block-video">
                    @if($vid)
                        <iframe src="https://www.youtube.com/embed/{{ $vid }}" title="video" allowfullscreen loading="lazy"></iframe>
                    @else
                        <a href="{{ $url }}" target="_blank" class="button is-info">مشاهدة الفيديو</a>
                    @endif
                </div>

            @elseif($type === 'pdf' && !empty($block['src']))
                <div class="page-block-pdf">
                    <button type="button" class="button is-info doc-view-btn"
                            data-doc-url="{{ asset($block['src']) }}" data-doc-type="pdf"
                            data-doc-title="{{ $block['title'] ?? 'مستند' }}">
                        <span class="icon"><i class="fas fa-file-pdf"></i></span>
                        <span>{{ $block['title'] ?? 'عرض المستند' }}</span>
                    </button>
                </div>

            @elseif($type === 'cards' && !empty($block['items']))
                <div class="page-block-cards">
                    @foreach($block['items'] as $card)
                        <div class="page-card">
                            @if(!empty($card['title']))<h3>{{ $card['title'] }}</h3>@endif
                            @if(!empty($card['text']))<p>{{ $card['text'] }}</p>@endif
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
@endsection
