<?php

namespace App\Models;

use App\Support\Leads\VisitorContext;
use Database\Factories\EngagementCountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Anonymous daily total of visits that reached one step: a scroll depth, a section, a time on the page or an
 * action such as tapping WhatsApp (admin dashboard → "All visits"). Holds no personal data and nothing that links
 * the steps of one visit, so it covers every visitor, with or without cookie consent.
 * Filled by App\Http\Controllers\EngagementCountController.
 */
#[Fillable(['date', 'metric', 'step', 'visits'])]
class EngagementCount extends Model
{
    /** @use HasFactory<EngagementCountFactory> */
    use HasFactory;

    /** Metric => [step sent by 10xcart.js => label], in dashboard order. Anything else is ignored. */
    public const STEPS = [
        'scroll' => ['25' => '25% of the page', '50' => '50% of the page', '75' => '75% of the page', '100' => 'End of the page'],
        'section' => VisitorContext::SECTIONS,
        'time' => ['10' => '10 seconds', '30' => '30 seconds', '60' => '1 minute', '180' => '3 minutes'],
        'action' => [
            'quote_form' => 'Started the quote form',
            'contact_form' => 'Started the contact form',
            'whatsapp' => 'Tapped WhatsApp',
            'phone' => 'Tapped the phone number',
            'email' => 'Tapped the email address',
        ],
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'visits' => 'integer',
        ];
    }

    /**
     * Adds one visit to today's total (site timezone) of each step. Unknown and repeated steps are ignored.
     *
     * @param  array<mixed>  $steps  untrusted list of [metric, step] pairs
     */
    public static function add(array $steps): void
    {
        $date = now(config('site.timezone'))->toDateString();
        $rows = [];

        foreach ($steps as $pair) {
            [$metric, $step] = is_array($pair) ? [$pair[0] ?? null, $pair[1] ?? null] : [null, null];

            if (is_string($metric) && is_string($step) && isset(self::STEPS[$metric][$step])) {
                $rows["{$metric}.{$step}"] = ['date' => $date, 'metric' => $metric, 'step' => $step, 'visits' => 1];
            }
        }

        if ($rows) {
            static::query()->upsert(array_values($rows), ['date', 'metric', 'step'], ['visits' => DB::raw('visits + 1')]);
        }
    }
}
