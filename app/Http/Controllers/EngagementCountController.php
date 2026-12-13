<?php

namespace App\Http\Controllers;

use App\Models\EngagementCount;
use App\Support\Leads\UserAgent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EngagementCountController extends Controller
{
    /**
     * Count the steps a visit just reached (sent by public/assets/js/10xcart.js → "Engagement counter"), with or
     * without cookie consent. Only daily totals per step are kept: never an IP address, browser string, cookie or ID.
     */
    public function store(Request $request): Response
    {
        $batch = strlen($request->getContent()) <= 5000 ? json_decode($request->getContent(), true) : null;
        $steps = is_array($batch) ? ($batch['steps'] ?? null) : null;

        if (is_array($steps) && UserAgent::parse((string) $request->userAgent())['device'] !== 'Bot / automated') {
            EngagementCount::add($steps);
        }

        return response()->noContent();
    }
}
