{{-- MINIMALIST SPEAKER MUSIC TOGGLE (No Autoplay — Starts Only on User Click) --}}
<div class="fixed bottom-5 left-5 z-[80]">
    <audio id="custom-bg-audio" preload="none" loop>
        <source src="{{ asset('audio/theme.mp3') }}" type="audio/mpeg">
    </audio>

    <button id="music-toggle-btn"
            type="button"
            aria-label="Toggle background music"
            aria-pressed="false"
            class="btn-editorial h-11 w-11 p-0">
        <span id="music-icon-off">
            <i data-lucide="volume-x" class="h-4 w-4 text-[#988D84]"></i>
        </span>
        <span id="music-icon-on" class="hidden">
            <i data-lucide="volume-2" class="h-4 w-4 text-[#C8AA78]"></i>
        </span>
    </button>
</div>
