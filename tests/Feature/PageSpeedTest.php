<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSpeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_screen_needs_no_other_server(): void
    {
        $this->seedStore();

        $this->get('/')->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('<link rel="stylesheet"', false)
            ->assertSee('.hero{', false)
            ->assertSee('images/yt/S1hsY1Xqlfk-720.webp', false)
            ->assertSee('images/sm/problem1-360.webp 360w', false);
    }

    /** Fails when the hero text was changed without rebuilding public/css/hero-font.css (the page still works, with the full font). */
    public function test_inline_hero_font_matches_the_hero_text(): void
    {
        $this->assertStringContainsString("font-family:'Hero Bangla'", hero_font_css());
    }

    public function test_pictures_without_small_copies_use_the_original(): void
    {
        $this->assertSame('', small_srcset('https://example.com/uploads/products/new.webp', 800));
    }

    public function test_self_hosted_font_files_exist(): void
    {
        preg_match_all('/url\(([^)]+)\)/', file_get_contents(public_path('fonts/fonts.css')), $m);
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $file) {
            $this->assertFileExists(public_path('fonts/'.$file));
        }
    }
}
