<?php

namespace Tests\Feature;

use App\Data\StoryRepository;
use Tests\TestCase;

class StorybookTest extends TestCase
{
    public function test_home_route_renders_complete_story_and_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('The Pages of an Unspoken Heart');
        $response->assertSee('Twelve Years,');
        $response->assertSee('One Name.');
        $response->assertSee('A story kept in silence.');
        $response->assertSee('December 2026');
        $response->assertSee('Open The Book');
        $response->assertSee('A JOURNEY THROUGH TIME');
        $response->assertSee('HIDDEN LETTERS');
        $response->assertSee('Sudah dua belas tahun lamanya aku menyimpan perasaan ini untukmu.');
        $response->assertSee('menabrak gerbang musala');
        $response->assertSee('reenvlf menyukai postingan Anda.');
        $response->assertSee('Goodluck for ur TKA, Mal. Hope everything goes well.');
        $response->assertSee('Tunggu aku di masa depan, Rin.');
        $response->assertSee("If fate allows, we'll meet again.");
    }

    public function test_story_api_returns_all_twelve_chapters(): void
    {
        $response = $this->getJson('/api/story');

        $response->assertStatus(200);
        $response->assertJsonCount(12, 'chapters');
        $response->assertJsonCount(9, 'timeline');
        $response->assertJsonPath('meta.author', 'Mal');
        $response->assertJsonPath('meta.dedicatedTo', 'Rin (Airin Yunifal)');
    }

    public function test_book_pages_cover_all_chapters_and_secret_end(): void
    {
        $pages = StoryRepository::bookPages();

        $this->assertGreaterThanOrEqual(14, count($pages));
        $this->assertSame('dedication', $pages[0]['kind']);
        $this->assertSame('secret-end', $pages[count($pages) - 1]['kind']);
    }
}
