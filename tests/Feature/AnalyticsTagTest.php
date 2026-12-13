<?php

namespace Tests\Feature;

use Tests\TestCase;

class AnalyticsTagTest extends TestCase
{
    public function test_homepage_sends_google_tag_data_to_analytics_and_ads(): void
    {
        config(['site.ga_id' => 'G-TEST123', 'site.ads_id' => 'AW-987654321']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee("gtag('config', 'G-TEST123');", false);
        $response->assertSee("gtag('config', 'AW-987654321');", false);
        $response->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123', false);
    }

    public function test_google_tag_falls_back_to_ads_id_when_analytics_is_disabled(): void
    {
        config(['site.ga_id' => '', 'site.ads_id' => 'AW-987654321']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee("gtag('config', 'AW-987654321');", false);
        $response->assertSee('https://www.googletagmanager.com/gtag/js?id=AW-987654321', false);
        $response->assertDontSee("gtag('config', '');", false);
    }

    public function test_quote_and_contact_forms_carry_the_ads_conversion_label(): void
    {
        config(['site.ads_lead_conversion' => 'AW-987654321/TestLabel']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-conversion="AW-987654321/TestLabel" data-endpoint="'.route('lead.store').'" data-lead-form="quote"', false);
        $response->assertSee('data-conversion="AW-987654321/TestLabel" data-endpoint="'.route('lead.store').'" data-lead-form="contact"', false);
    }

    public function test_homepage_does_not_render_google_tag_when_both_ids_are_empty(): void
    {
        config(['site.ga_id' => '', 'site.ads_id' => '']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('googletagmanager.com', false);
    }

    public function test_cookie_banner_hands_the_meta_pixel_id_to_the_script_without_loading_meta(): void
    {
        config(['site.meta_pixel_id' => '123456789012345']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-meta-pixel="123456789012345"', false);
        $response->assertDontSee('connect.facebook.net', false); // loaded by 10xcart.js only after "Accept"
    }

    public function test_meta_pixel_is_off_when_no_id_is_set(): void
    {
        config(['site.meta_pixel_id' => '']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('data-meta-pixel', false);
    }
}
