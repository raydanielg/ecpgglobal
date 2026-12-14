<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Support\PolicyRenderer;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function index(): View
    {
        $policies = Policy::published()->orderBy('sort_order')->orderBy('title')->get();

        return view('legal.index', [
            'groups' => $policies->groupBy('group'),
            'groupLabels' => Policy::GROUPS,
        ]);
    }

    public function show(string $slug): View
    {
        $policy = Policy::where('slug', $slug)->firstOrFail();
        abort_unless($policy->isPublished(), 404);

        return view('legal.show', [
            'policy' => $policy,
            'sections' => PolicyRenderer::sections($policy->content),
            'related' => $this->related($policy),
        ]);
    }

    public function pdf(string $slug): HttpResponse
    {
        $policy = Policy::where('slug', $slug)->firstOrFail();
        abort_unless($policy->isPublished(), 404);

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('legal.pdf', [
            'policy' => $policy,
            'sections' => PolicyRenderer::sections($policy->content),
        ])->setPaper('a4');

        return $pdf->download('ecpg-global-'.$policy->slug.'.pdf');
    }

    private function related(Policy $policy): Collection
    {
        return Policy::published()
            ->whereKeyNot($policy->id)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
    }
}
