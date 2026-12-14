<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnershipEnquiry;
use Illuminate\Http\Request;

class AnalyticsAdminController extends Controller
{
    public function index(Request $request)
    {
        $days = (int) $request->query('days', 30);
        abort_unless(in_array($days, [1, 7, 30, 90], true), 404);
        $since = now()->subDays($days)->startOfDay();

        $trend = PartnershipEnquiry::where('created_at', '>=', $since)
            ->selectRaw('date(created_at) as day, count(*) as n')
            ->groupBy('day')->orderBy('day')->pluck('n', 'day');

        $byCountry = PartnershipEnquiry::where('created_at', '>=', $since)
            ->selectRaw('country, count(*) as n')
            ->groupBy('country')->orderByDesc('n')->take(8)->pluck('n', 'country');

        $byInterest = PartnershipEnquiry::where('created_at', '>=', $since)
            ->selectRaw('interest, count(*) as n')
            ->groupBy('interest')->orderByDesc('n')->pluck('n', 'interest');

        return view('admin.analytics.index', [
            'days' => $days,
            'trend' => $trend,
            'byCountry' => $byCountry,
            'byInterest' => $byInterest,
            'total' => PartnershipEnquiry::where('created_at', '>=', $since)->count(),
        ]);
    }
}
