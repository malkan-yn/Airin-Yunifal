import './bootstrap';
import {
    createIcons,
    BookOpen,
    RotateCcw,
    List,
    Bookmark,
    Compass,
    Mail,
    ChevronsLeft,
    ArrowLeft,
    ArrowRight,
    ChevronsRight,
    X,
    Sparkles,
    ArrowUpRight,
    VolumeX,
    Volume2,
} from 'lucide';
import { initParticles } from './modules/particles';
import { initSoundEffects } from './modules/soundEffects';
import { initBookCover3D } from './modules/book3d';
import { initFlipbook } from './modules/flipbook';
import { initTimeline } from './modules/timeline';
import { initEnvelopes } from './modules/envelopes';
import { initFinalSurprise } from './modules/finalSurprise';
import { initMusicToggle } from './modules/music';

document.addEventListener('DOMContentLoaded', () => {
    // Render all Lucide icons cleanly (tree-shaken)
    createIcons({
        icons: {
            BookOpen,
            RotateCcw,
            List,
            Bookmark,
            Compass,
            Mail,
            ChevronsLeft,
            ArrowLeft,
            ArrowRight,
            ChevronsRight,
            X,
            Sparkles,
            ArrowUpRight,
            VolumeX,
            Volume2,
        },
    });

    // Parse Laravel story payload
    let payload = {
        chapterStartPages: {},
        timeline: [],
        envelopes: [],
        totalPages: 1,
    };
    const payloadScript = document.getElementById('story-payload');
    if (payloadScript?.textContent) {
        try {
            payload = JSON.parse(payloadScript.textContent);
        } catch {
            // fallback safely
        }
    }

    initParticles();
    initMusicToggle();
    const sfx = initSoundEffects();

    let flipbookApi = null;
    let bookCoverApi = null;

    const surpriseApi = initFinalSurprise({
        sfx,
        onReturnCover: () => {
            bookCoverApi?.returnToCover(() => {
                flipbookApi?.hideReader();
            });
        },
    });

    flipbookApi = initFlipbook({
        payload,
        sfx,
        onReachEnd: () => {
            surpriseApi.openSurprise();
        },
        onReturnCover: () => {
            bookCoverApi?.returnToCover(() => {
                flipbookApi?.hideReader();
            });
        },
    });

    bookCoverApi = initBookCover3D({
        sfx,
        onBookOpened: () => {
            flipbookApi?.openReader(0);
        },
    });

    initTimeline({
        timeline: payload.timeline,
        sfx,
        onOpenChapter: (chapterNumber) => {
            flipbookApi?.turnToChapter(chapterNumber);
        },
    });

    initEnvelopes({
        envelopes: payload.envelopes,
        sfx,
    });
});
