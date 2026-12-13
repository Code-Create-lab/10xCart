<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EngagementCount;
use App\Models\Lead;
use App\Models\Visit;
use App\Models\VisitCount;
use App\Models\Visitor;
use App\Models\VisitorEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Range key => [label, days back (0 = since midnight)] */
    public const RANGES = [
        'today' => ['Today', 0],
        '7d' => ['7 days', 6],
        '30d' => ['30 days', 29],
        '90d' => ['90 days', 89],
    ];

    public function __invoke(Request $request): View
    {
        $range = array_key_exists($request->query('range'), self::RANGES) ? $request->query('range') : '7d';
        $timezone = config('site.timezone');
        $from = now($timezone)->subDays(self::RANGES[$range][1])->startOfDay()->utc();

        $visits = Visit::where('started_at', '>=', $from);
        $visitorsInRange = Visitor::where('last_seen_at', '>=', $from);
        $visitCount = (clone $visits)->count();
        $visitorCount = (clone $visits)->distinct()->count('visitor_id');
        $leadCount = Lead::where('created_at', '>=', $from)->count();
        // Anonymous daily totals: every visitor, also those who never answered the cookie banner
        $fromDate = $from->copy()->setTimezone($timezone)->toDateString();
        $allVisits = VisitCount::where('date', '>=', $fromDate);

        return view('admin.dashboard', [
            'range' => $range,
            'stats' => [
                'All visits' => number_format((clone $allVisits)->sum('visits')),
                'Visitors' => number_format($visitorCount),
                'New visitors' => number_format(Visitor::where('first_seen_at', '>=', $from)->count()),
                'Visits' => number_format($visitCount),
                'Page views' => number_format((clone $visits)->sum('page_views')),
                'Avg. engaged time' => $this->duration($visitCount ? intdiv((int) (clone $visits)->sum('engaged_seconds'), $visitCount) : 0),
                'Leads' => number_format($leadCount),
                'Conversion' => $visitorCount ? round($leadCount / $visitorCount * 100, 1).'%' : '–',
            ],
            'liveCount' => Visit::where('last_activity_at', '>=', now()->subMinutes(5))->count(),
            'chart' => $this->chart($range, $from, $timezone),
            'tops' => [
                'All visits: sources' => $this->top(clone $allVisits, 'source', total: 'sum(visits)'),
                'All visits: campaigns' => $this->top((clone $allVisits)->where('campaign', '!=', ''), 'campaign', total: 'sum(visits)'),
                'All visits: devices' => $this->top(clone $allVisits, 'device', total: 'sum(visits)'),
                'All visits: scroll depth' => $this->engagement('scroll', $fromDate),
                'All visits: sections reached' => $this->engagement('section', $fromDate),
                'All visits: time on page' => $this->engagement('time', $fromDate),
                'All visits: actions' => $this->engagement('action', $fromDate),
                'Sources' => $this->top(clone $visits, 'source'),
                'Campaigns' => $this->top((clone $visits)->whereNotNull('utm_campaign'), 'utm_campaign'),
                'Cities' => $this->top((clone $visitorsInRange)->whereNotNull('city'), 'city'),
                'Countries' => $this->top((clone $visitorsInRange)->whereNotNull('country'), 'country'),
                'Devices' => $this->top((clone $visitorsInRange)->whereNotNull('device'), 'device'),
                'Browsers' => $this->top((clone $visitorsInRange)->whereNotNull('browser'), 'browser'),
                'Operating systems' => $this->top((clone $visitorsInRange)->whereNotNull('os'), 'os'),
                'Networks (ISP)' => $this->top((clone $visitorsInRange)->whereNotNull('network'), 'network'),
                'Sections reached' => $this->top(VisitorEvent::where('type', 'section')->where('created_at', '>=', $from), 'name', 12),
                'Clicks' => $this->top(VisitorEvent::where('type', 'click')->where('created_at', '>=', $from), 'name', 12),
            ],
            'formStarts' => VisitorEvent::where('type', 'form_start')->where('created_at', '>=', $from)->count(),
            'latestLeads' => Lead::latest()->limit(6)->get(),
            'liveVisits' => Visit::with('visitor')->where('last_activity_at', '>=', now()->subMinutes(5))->latest('last_activity_at')->limit(10)->get(),
        ]);
    }

    /**
     * Visits per hour (today) or per day.
     *
     * @return list<array{label: string, value: int}>
     */
    private function chart(string $range, Carbon $from, string $timezone): array
    {
        $hourly = $range === 'today';
        $format = $hourly ? 'H' : 'Y-m-d';
        $counts = Visit::where('started_at', '>=', $from)
            ->pluck('started_at')
            ->countBy(fn (Carbon $startedAt) => $startedAt->setTimezone($timezone)->format($format));

        $bars = [];
        $cursor = $from->copy()->setTimezone($timezone);
        $end = now($timezone);

        while ($cursor <= $end) {
            $bars[] = [
                'label' => $hourly ? $cursor->format('ga') : $cursor->format('D j M'),
                'value' => $counts[$cursor->format($format)] ?? 0,
            ];
            $hourly ? $cursor->addHour() : $cursor->addDay();
        }

        return $bars;
    }

    /**
     * @param  string  $total  SQL aggregate per label: count(*) for rows, sum(visits) for the anonymous visit totals
     * @return array<string, int> label => total, most common first
     */
    private function top(Builder $query, string $column, int $limit = 8, string $total = 'count(*)'): array
    {
        return $query->toBase()
            ->selectRaw("{$column} as label, {$total} as total")
            ->groupBy($column)
            ->orderByDesc('total')
            ->limit($limit)
            ->pluck('total', 'label')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Anonymous totals of one metric, in the order visitors reach the steps.
     *
     * @return array<string, int> label => visits
     */
    private function engagement(string $metric, string $fromDate): array
    {
        $totals = $this->top(EngagementCount::where('metric', $metric)->where('date', '>=', $fromDate), 'step', 20, 'sum(visits)');
        $rows = [];

        foreach (EngagementCount::STEPS[$metric] as $step => $label) {
            if (isset($totals[$step])) {
                $rows[$label] = $totals[$step];
            }
        }

        return $rows;
    }

    private function duration(int $seconds): string
    {
        return $seconds < 60 ? "{$seconds}s" : intdiv($seconds, 60).'m '.($seconds % 60).'s';
    }
}
