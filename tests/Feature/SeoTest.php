<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_local_seo_markup(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('<meta name="google-site-verification" content="YgFVA1JnsFJyJN-GoM4-xWPl4jUU7BAVz3TipP-CmBg">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('"@type":"AutomotiveBusiness"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('<h1 class="hero-badge">Prémium autókozmetika Kispesten', false);
    }

    public function test_references_page_is_served_on_ascii_url(): void
    {
        $this->get('/munkaink')
            ->assertOk()
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_old_accented_url_redirects_permanently(): void
    {
        $this->get('/munk%C3%A1ink')->assertRedirect('/munkaink')->assertStatus(301);
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('munkaink'), false);
    }
}
