<?php

namespace Tests\Feature;

use App\Models\EngagementCount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EngagementCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_steps_are_counted_without_cookie_consent_and_without_storing_the_visitor(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 20:00:00', 'UTC')); // 01:30 on 13 December in India

        $this->postJson(route('engagement'), ['steps' => [['scroll', '25'], ['section', 'pricing']]])
            ->assertNoContent()
            ->assertCookieMissing('10x_vid');
        $this->postJson(route('engagement'), ['steps' => [['scroll', '25'], ['action', 'whatsapp']]]);

        $this->assertDatabaseCount('engagement_counts', 3);
        $this->assertDatabaseHas('engagement_counts', ['date' => '2026-12-13', 'metric' => 'scroll', 'step' => '25', 'visits' => 2]);
        $this->assertDatabaseHas('engagement_counts', ['metric' => 'section', 'step' => 'pricing', 'visits' => 1]);
        $this->assertDatabaseHas('engagement_counts', ['metric' => 'action', 'step' => 'whatsapp', 'visits' => 1]);
        $this->assertDatabaseCount('visitors', 0);
    }

    public function test_unknown_and_repeated_steps_are_ignored(): void
    {
        $this->postJson(route('engagement'), ['steps' => [
            ['time', '30'], ['time', '30'], ['time', '31'], ['email', 'priya@example.com'], ['scroll', ['25']], ['scroll'], 'scroll', null,
        ]])->assertNoContent();

        $count = EngagementCount::sole();
        $this->assertSame(['time', '30', 1], [$count->metric, $count->step, $count->visits]);
    }

    public function test_bots_and_unreadable_requests_are_not_counted(): void
    {
        $this->call('POST', route('engagement'), content: '{not json')->assertNoContent();
        $this->postJson(route('engagement'), ['steps' => 'scroll'])->assertNoContent();
        $this->postJson(route('engagement'), ['steps' => [['scroll', '25']], 'extra' => str_repeat('a', 6000)])->assertNoContent();
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
            ->postJson(route('engagement'), ['steps' => [['scroll', '25']]])
            ->assertNoContent();

        $this->assertDatabaseCount('engagement_counts', 0);
    }

    public function test_dashboard_shows_the_totals_of_the_range_in_step_order(): void
    {
        $this->travelTo(Carbon::parse('2026-12-13 10:00:00', 'UTC'));
        EngagementCount::factory()->create(['step' => '50', 'visits' => 31]);
        EngagementCount::factory()->create(['step' => '25', 'visits' => 60]);
        EngagementCount::factory()->create(['date' => '2026-12-12', 'step' => '25', 'visits' => 4]);
        EngagementCount::factory()->create(['date' => '2026-12-01', 'step' => '100', 'visits' => 50]); // before the 7 days
        EngagementCount::factory()->create(['metric' => 'action', 'step' => 'whatsapp', 'visits' => 7]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard', ['range' => '7d']))
            ->assertOk()
            ->assertSeeInOrder(['All visits: scroll depth', '25% of the page', '64', '50% of the page', '31'])
            ->assertSeeInOrder(['All visits: actions', 'Tapped WhatsApp', '7'])
            ->assertDontSee('End of the page');
    }
}
