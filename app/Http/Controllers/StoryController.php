<?php

namespace App\Http\Controllers;

use App\Data\StoryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function index(): View
    {
        $meta = StoryRepository::meta();
        $chapters = StoryRepository::chapters();
        $bookPages = StoryRepository::bookPages();
        $timeline = StoryRepository::timeline();
        $envelopes = StoryRepository::envelopes();

        // Build chapterNumber => pageIndex lookup for instant StPageFlip navigation
        $chapterStartPages = [];
        foreach ($bookPages as $page) {
            if ($page['isChapterStart'] && $page['chapterNumber'] !== '00') {
                $chapterStartPages[$page['chapterNumber']] = $page['pageIndex'];
            }
        }

        return view('storybook', [
            'meta' => $meta,
            'chapters' => $chapters,
            'bookPages' => $bookPages,
            'timeline' => $timeline,
            'envelopes' => $envelopes,
            'chapterStartPages' => $chapterStartPages,
        ]);
    }

    public function chaptersJson(): JsonResponse
    {
        return response()->json([
            'meta' => StoryRepository::meta(),
            'chapters' => StoryRepository::chapters(),
            'timeline' => StoryRepository::timeline(),
        ]);
    }
}
