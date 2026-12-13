<?php

namespace App\Models;

use Database\Factories\VisitCountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Anonymous daily visit total for one source, campaign, device type and landing page (admin dashboard →
 * "All visits"). Holds no personal data, so it counts every visitor, with or without cookie consent.
 * Filled by App\Http\Controllers\VisitCountController.
 */
#[Fillable(['date', 'source', 'campaign', 'device', 'page', 'visits'])]
class VisitCount extends Model
{
    /** @use HasFactory<VisitCountFactory> */
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'visits' => 'integer',
        ];
    }

    /** Adds one visit to today's total (site timezone) for these details, starting the row on the day's first visit */
    public static function add(string $source, string $campaign, string $device, string $page): void
    {
        static::query()->upsert(
            [[
                'date' => now(config('site.timezone'))->toDateString(),
                'source' => $source,
                'campaign' => $campaign,
                'device' => $device,
                'page' => $page,
                'visits' => 1,
            ]],
            ['date', 'source', 'campaign', 'device', 'page'],
            ['visits' => DB::raw('visits + 1')],
        );
    }
}
