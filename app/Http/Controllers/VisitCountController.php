<?php

namespace App\Http\Controllers;

use App\Models\VisitCount;
use App\Support\Leads\UserAgent;
use App\Support\Leads\VisitorContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class VisitCountController extends Controller
{
    /**
     * Count a visit that just started (sent by public/assets/js/10xcart.js → "Visit counter"), with or without
     * cookie consent. Only the day, where the visit came from, the device type and the landing page are kept,
     * as a daily total: never an IP address, browser string, cookie or ID.
     */
    public function store(Request $request): Response
    {
        $batch = strlen($request->getContent()) <= 5000 ? json_decode($request->getContent(), true) : null;
        $device = UserAgent::parse((string) $request->userAgent())['device'];

        if (is_array($batch) && $device !== 'Bot / automated') {
            $touch = VisitorContext::touch($batch['touch'] ?? null) ?? [];

            // Cut to the column sizes: a source can join two tags ("instagram / paid") and cleaned values may end in "…"
            VisitCount::add(
                source: Str::limit($touch['source'] ?? 'Direct', 120, ''),
                campaign: Str::limit($touch['utm_campaign'] ?? '', 100, ''),
                device: $device,
                page: Str::limit(Str::start((string) parse_url($touch['landing'] ?? '/', PHP_URL_PATH), '/'), 200, ''),
            );
        }

        return response()->noContent();
    }
}
