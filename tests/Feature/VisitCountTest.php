<?php

namespace Tests\Feature;

use App\Models\VisitCount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class VisitCountTest extends TestCase
{
    use RefreshDatabase;

    private const INSTAGRAM_IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/22B83 Instagram 356.0.0.21.107 (iPhone15,3; iOS 18_1; en_IN; en-IN; scale=3.00; 1290x2796; 651456034)';

    private const AD_TOUCH = [
        'landing' => '/?utm_source=instagram&utm_medium=paid&utm_campaign=diwali&fbclid=IwAR0abc',
        'utm_source' => 'instagram',
        'utm_medium' => 'paid',
        'utm_campaign' => 'diwali',
        'click' => 'fbclid',
    ];

    public function test_visit_is_counted_without_cookie_consent_and_without_storing_the_visitor(): void
    {
        $this->travelTo(Carbon::parse('2026-12-13 10:00:00', 'UTC'));

        $response = $this->withHeader('User-Agent', self::INSTAGRAM_IPHONE)
            ->postJson(route('count'), ['touch' => self::AD_TOUCH]);

        $response->assertNoContent();
        $response->assertCookieMissing('10x_vid');
        $this->assertDatabaseHas('visit_counts', [
            'date' => '2026-12-13',
            'source' => 'instagram / paid',
            'campaign' => 'diwali',
            'device' => 'Mobile',
            'page' => '/',
            'visits' => 1,
        ]);
        $this->assertDatabaseCount('visitors', 0);
        $this->assertDatabaseCount('visits', 0);
    }

    public function test_visits_with_the_same_details_add_up_in_one_row_per_day(): void
    {
        $this->withHeader('User-Agent', self::INSTAGRAM_IPHONE);
        $this->travelTo(Carbon::parse('2026-12-13 10:00:00', 'UTC'));

        $this->postJson(route('count'), ['touch' => self::AD_TOUCH]);
        $this->postJson(route('count'), ['touch' => self::AD_TOUCH]);
        $this->travelTo(Carbon::parse('2026-12-14 10:00:00', 'UTC'));
        $this->postJson(route('count'), ['touch' => self::AD_TOUCH]);

        $this->assertDatabaseCount('visit_counts', 2);
        $this->assertDatabaseHas('visit_counts', ['date' => '2026-12-13', 'source' => 'instagram / paid', 'visits' => 2]);
        $this->assertDatabaseHas('visit_counts', ['date' => '2026-12-14', 'source' => 'instagram / paid', 'visits' => 1]);
    }

    public function test_late_evening_utc_visit_counts_for_the_next_day_in_india(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 20:00:00', 'UTC')); // 01:30 on 13 December in India

        $this->postJson(route('count'), ['touch' => self::AD_TOUCH]);

        $this->assertDatabaseHas('visit_counts', ['date' => '2026-12-13', 'visits' => 1]);
    }

    public function test_bots_and_unreadable_requests_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
            ->postJson(route('count'), ['touch' => self::AD_TOUCH])
            ->assertNoContent();
        $this->call('POST', route('count'), content: '{not json')->assertNoContent();
        $this->call('POST', route('count'), content: json_encode(['touch' => ['landing' => '/'.str_repeat('a', 6000)]]))->assertNoContent();

        $this->assertDatabaseCount('visit_counts', 0);
    }

    public function test_long_campaign_tags_are_cut_to_the_column_sizes(): void
    {
        $this->postJson(route('count'), ['touch' => [
            'landing' => '/'.str_repeat('p', 300),
            'utm_source' => str_repeat('s', 100),
            'utm_medium' => str_repeat('m', 100),
            'utm_campaign' => str_repeat('c', 150),
        ]])->assertNoContent();

        $count = VisitCount::sole();
        $this->assertSame(str_repeat('s', 100).' / '.str_repeat('m', 17), $count->source);
        $this->assertSame(str_repeat('c', 100), $count->campaign);
        $this->assertSame('/'.str_repeat('p', 199), $count->page);
    }
}
