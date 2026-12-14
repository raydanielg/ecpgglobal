<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Policy;
use App\Models\PolicyRevision;
use App\Support\PolicyRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LegalAdminController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-legal');

        return view('admin.legal.index', [
            'policies' => Policy::orderBy('group')->orderBy('sort_order')->get(),
        ]);
    }

    public function audit(): View
    {
        Gate::authorize('manage-legal');

        return view('admin.legal.audit', [
            'logs' => AdminAuditLog::with('user')->latest()->paginate(30),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage-legal');

        return view('admin.legal.form', ['policy' => new Policy]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-legal');

        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['status'] = Policy::STATUS_DRAFT;
        $data['last_reviewed_at'] = now();

        $policy = Policy::create($data);
        $policy->snapshot($request->user()->id);
        AdminAuditLog::record('legal.create', $policy, ['title' => $policy->title]);

        return redirect()->route('dashboard.legal.index')->with('status', 'Policy draft created.');
    }

    public function edit(Policy $policy): View
    {
        Gate::authorize('manage-legal');

        return view('admin.legal.form', ['policy' => $policy]);
    }

    public function update(Request $request, Policy $policy): RedirectResponse
    {
        Gate::authorize('manage-legal');

        $data = $this->validated($request);
        $data['last_reviewed_at'] = now();

        // Scheduling a publish date requires publish permission; otherwise
        // status changes only go through the publish/unpublish actions.
        if (($data['status'] ?? null) === Policy::STATUS_SCHEDULED) {
            Gate::authorize('publish-legal');
        } else {
            unset($data['status'], $data['scheduled_for']);
        }

        $policy->update($data);
        $policy->snapshot($request->user()->id);
        AdminAuditLog::record('legal.update', $policy, ['status' => $policy->status]);

        return redirect()->route('dashboard.legal.index')->with('status', 'Policy saved.');
    }

    public function publish(Request $request, Policy $policy): RedirectResponse
    {
        Gate::authorize('publish-legal');

        $policy->update([
            'status' => Policy::STATUS_PUBLISHED,
            'published_at' => $policy->published_at ?? now(),
            'scheduled_for' => null,
        ]);
        AdminAuditLog::record('legal.publish', $policy);

        return back()->with('status', 'Policy published.');
    }

    public function unpublish(Request $request, Policy $policy): RedirectResponse
    {
        Gate::authorize('publish-legal');

        $policy->update(['status' => Policy::STATUS_DRAFT]);
        AdminAuditLog::record('legal.unpublish', $policy);

        return back()->with('status', 'Policy unpublished — now a draft.');
    }

    public function destroy(Request $request, Policy $policy): RedirectResponse
    {
        Gate::authorize('publish-legal');

        AdminAuditLog::record('legal.delete', $policy, ['title' => $policy->title]);
        $policy->delete();

        return redirect()->route('dashboard.legal.index')->with('status', 'Policy deleted.');
    }

    public function preview(Policy $policy): View
    {
        Gate::authorize('manage-legal');

        return view('legal.show', [
            'policy' => $policy,
            'sections' => PolicyRenderer::sections($policy->content),
            'related' => Policy::published()->whereKeyNot($policy->id)->limit(3)->get(),
            'preview' => true,
        ]);
    }

    public function revisions(Policy $policy): View
    {
        Gate::authorize('manage-legal');

        return view('admin.legal.revisions', [
            'policy' => $policy,
            'revisions' => $policy->revisions()->with('author')->paginate(20),
        ]);
    }

    public function restoreRevision(Request $request, Policy $policy, PolicyRevision $revision): RedirectResponse
    {
        Gate::authorize('publish-legal');
        abort_unless($revision->policy_id === $policy->id, 404);

        // Snapshot current state before restoring
        $policy->snapshot($request->user()->id);

        $policy->update([
            'title' => $revision->title,
            'intro' => $revision->intro,
            'content' => $revision->content,
            'meta_title' => $revision->meta_title,
            'meta_description' => $revision->meta_description,
            'last_reviewed_at' => now(),
        ]);
        AdminAuditLog::record('legal.restore', $policy, ['revision_id' => $revision->id]);

        return redirect()->route('dashboard.legal.edit', $policy)->with('status', 'Revision restored. Previous state kept as a new revision.');
    }

    public function pdf(Policy $policy): HttpResponse
    {
        Gate::authorize('manage-legal');

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('legal.pdf', [
            'policy' => $policy,
            'sections' => PolicyRenderer::sections($policy->content),
        ])->setPaper('a4');

        return $pdf->download('ecpg-global-'.$policy->slug.'.pdf');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9-]+$/'],
            'category' => ['required', 'string', 'max:120'],
            'group' => ['required', 'in:'.implode(',', array_keys(Policy::GROUPS))],
            'intro' => ['nullable', 'string', 'max:2000'],
            'content' => ['required', 'string'],
            'status' => ['nullable', 'in:'.Policy::STATUS_DRAFT.','.Policy::STATUS_SCHEDULED],
            'scheduled_for' => ['nullable', 'required_if:status,'.Policy::STATUS_SCHEDULED, 'date', 'after:now'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
    }
}
