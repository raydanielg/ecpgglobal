<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnershipEnquiry;
use App\Services\Analytics\AnalyticsStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsAdminController extends Controller
{
    public function index(Request $request, AnalyticsStats $stats): View
    {
        $range = (string) $request->query('range', '30d');
        abort_unless(in_array($range, AnalyticsStats::RANGES, true), 404);

        // Cache the aggregation briefly so charts/tables stay consistent
        // and the dashboard stays cheap under repeated refreshes.
        // serializable_classes=false only allows plain arrays in cache.
        $data = Cache::remember("analytics.dash.{$range}", 60, function () use ($stats, $range) {
            [$start, $end] = $stats->range($range);
            $pipeline = $stats->pipeline($start, $end);
            $security = $stats->security($start, $end);

            return [
                'kpis' => $stats->kpis($range),
                'traffic' => $stats->trafficSeries($start, $end)->all(),
                'sources' => $stats->sources($start, $end)->all(),
                'devices' => $stats->devices($start, $end)->toArray(),
                'topPages' => $stats->topPages($start, $end)->toArray(),
                'funnel' => $stats->funnel($start, $end),
                'pipeline' => [
                    'by_status' => $pipeline['by_status']->all(),
                    'by_country' => $pipeline['by_country']->all(),
                    'by_interest' => $pipeline['by_interest']->all(),
                    'recent' => $pipeline['recent']->map(fn ($e) => [
                        'company_name' => $e->company_name,
                        'country' => $e->country,
                        'status' => $e->status,
                        'status_label' => $e->statusLabel(),
                        'received' => $e->created_at->diffForHumans(),
                    ])->all(),
                ],
                'security' => [
                    'logins_ok' => $security['logins_ok'],
                    'logins_failed' => $security['logins_failed'],
                    'admins_total' => $security['admins_total'],
                    'admins_mfa' => $security['admins_mfa'],
                    'by_type' => $security['by_type']->map(fn ($r) => [
                        'type' => $r->type, 'result' => $r->result, 'n' => $r->n,
                    ])->all(),
                ],
            ];
        });

        // Restore collection/object shapes the view expects.
        $data['traffic'] = collect($data['traffic']);
        $data['sources'] = collect($data['sources']);
        $data['devices'] = collect($data['devices'])->map(fn ($d) => (object) $d);
        $data['topPages'] = collect($data['topPages'])->map(fn ($p) => (object) $p);
        $data['pipeline']['by_status'] = collect($data['pipeline']['by_status']);
        $data['pipeline']['by_country'] = collect($data['pipeline']['by_country']);
        $data['pipeline']['by_interest'] = collect($data['pipeline']['by_interest']);
        $data['pipeline']['recent'] = collect($data['pipeline']['recent']);
        $data['security']['by_type'] = collect($data['security']['by_type'])->map(fn ($r) => (object) $r);

        return view('admin.analytics.index', $data + [
            'range' => $range,
            'rangeLabel' => $this->rangeLabel($range),
            'tz' => $stats->timezone(),
            'health' => $stats->health(),
            'seo' => $stats->seoState(),
            'generatedAt' => now(),
        ]);
    }

    /**
     * CSV report export — the same real aggregates, one report per file.
     */
    public function export(Request $request, AnalyticsStats $stats): StreamedResponse
    {
        $range = (string) $request->query('range', '30d');
        abort_unless(in_array($range, AnalyticsStats::RANGES, true), 404);
        $report = (string) $request->query('report', 'overview');
        [$start, $end] = $stats->range($range);

        $build = match ($report) {
            'enquiries' => fn () => $this->exportEnquiries($stats, $start, $end),
            'pages' => fn () => $this->exportPages($stats, $start, $end),
            'sources' => fn () => $this->exportSources($stats, $start, $end),
            'security' => fn () => $this->exportSecurity($stats, $start, $end),
            default => fn () => $this->exportOverview($stats, $start, $end),
        };

        return response()->streamDownload(function () use ($build) {
            $out = fopen('php://output', 'w');
            foreach ($build() as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, "ecpg-{$report}-report-".now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function exportOverview(AnalyticsStats $stats, $start, $end): array
    {
        $rows = [['Metric', 'Value']];
        foreach (['visitors', 'page_views', 'sessions', 'engaged', 'cta_clicks', 'form_starts', 'form_submits', 'form_errors'] as $k) {
            $rows[] = [$k, $stats->webMetrics($start, $end)[$k] ?? 'n/a'];
        }
        foreach ($stats->enquiryMetrics($start, $end) as $k => $v) {
            $rows[] = ["enquiries.{$k}", $v ?? 'n/a'];
        }

        return $rows;
    }

    private function exportEnquiries(AnalyticsStats $stats, $start, $end): array
    {
        $rows = [['id', 'company', 'country', 'interest', 'status', 'assigned_to', 'received_at', 'handled_at']];
        PartnershipEnquiry::with('assignee')->whereBetween('created_at', [$start, $end])->latest()
            ->chunk(200, function ($chunk) use (&$rows) {
                foreach ($chunk as $e) {
                    $rows[] = [$e->id, $e->company_name, $e->country, $e->interest, $e->statusLabel(), $e->assignee?->name, $e->created_at, $e->handled_at];
                }
            });

        return $rows;
    }

    private function exportPages(AnalyticsStats $stats, $start, $end): array
    {
        $rows = [['path', 'views', 'visitors']];
        foreach ($stats->topPages($start, $end, 100) as $p) {
            $rows[] = [$p->path, $p->views, $p->visitors];
        }

        return $rows;
    }

    private function exportSources(AnalyticsStats $stats, $start, $end): array
    {
        $rows = [['source', 'visitors', 'page_views']];
        foreach ($stats->sources($start, $end) as $s) {
            $rows[] = [$s['source'], $s['visitors'], $s['views']];
        }

        return $rows;
    }

    private function exportSecurity(AnalyticsStats $stats, $start, $end): array
    {
        $rows = [['type', 'result', 'count']];
        foreach ($stats->security($start, $end)['by_type'] as $r) {
            $rows[] = [$r->type, $r->result, $r->n];
        }

        return $rows;
    }

    private function rangeLabel(string $range): string
    {
        return [
            'today' => 'Today', 'yesterday' => 'Yesterday', '7d' => 'Last 7 days',
            '30d' => 'Last 30 days', '90d' => 'Last 90 days', 'month' => 'This month',
            'last_month' => 'Last month', 'quarter' => 'This quarter', 'year' => 'This year',
        ][$range] ?? 'Last 30 days';
    }
}
