@extends('layouts.app')

@section('content')
    {{-- Literary Publisher Loading Screen --}}
    @include('partials.loader')

    {{-- Section 01: Realistic 3D Hardcover Book Cover --}}
    @include('partials.book-cover-3d')

    {{-- Interactive Open Book & Literary Journey (Revealed after opening the book) --}}
    <main id="story-experience" class="relative z-20 hidden">
        @include('partials.flipbook-stage')
        @include('partials.timeline')
        @include('partials.unsent-letters')
    </main>

    {{-- Section 10: The Final Surprise Overlay --}}
    @include('partials.final-surprise')

    {{-- Visible Music Toggle --}}
    @include('partials.music-control')

    {{-- Safe JSON Payload for Vanilla JS Modules --}}
    <script id="story-payload" type="application/json">
        {!! json_encode([
            'chapterStartPages' => $chapterStartPages,
            'timeline' => $timeline,
            'envelopes' => $envelopes,
            'totalPages' => count($bookPages),
        ], JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection
