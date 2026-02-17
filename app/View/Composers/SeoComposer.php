<?php

namespace App\View\Composers;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\View\View;

class SeoComposer
{
    private const SLUG_MAP = [
        'welcome' => 'fooldal',
        'munkaink' => 'munkaink',
    ];

    public function compose(View $view): void
    {
        $viewName = $view->getName();
        $slug = self::SLUG_MAP[$viewName] ?? null;

        if ($slug) {
            $page = Page::where('slug', $slug)->first();
            if ($page) {
                $view->with('metaTitle', $page->meta_title);
                $view->with('metaDescription', $page->meta_description);
            }
        }

        $settings = cache()->remember('site_settings', 3600, function () {
            return Setting::instance();
        });

        $view->with('gaTrackingId', $settings->ga_tracking_id);
        $view->with('googleSearchConsoleMeta', $settings->google_search_console_meta);
        $view->with('facebookPixelId', $settings->facebook_pixel_id);
        $view->with('customHeadScripts', $settings->custom_head_scripts);
        $view->with('customBodyScripts', $settings->custom_body_scripts);
    }
}
