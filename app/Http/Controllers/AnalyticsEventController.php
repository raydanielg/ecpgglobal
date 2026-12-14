<?php

namespace App\Http\Controllers;

use App\Services\Analytics\AnalyticsRecorder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Public endpoint for the consent-gated first-party analytics tracker.
 * Accepts only whitelisted event names; stores no IP addresses.
 */
class AnalyticsEventController extends Controller
{
    public function store(Request $request, AnalyticsRecorder $recorder): Response
    {
        $recorder->record($request);

        return response()->noContent();
    }
}
