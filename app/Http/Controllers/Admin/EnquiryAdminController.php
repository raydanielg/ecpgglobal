<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnershipEnquiry;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryAdminController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-enquiries');

        $query = PartnershipEnquiry::latest();

        if ($status = $request->query('status')) {
            abort_unless(in_array($status, PartnershipEnquiry::STATUSES), 404);
            $query->where('status', $status);
        }
        if ($type = $request->query('type')) {
            abort_unless(in_array($type, ['partnership', 'service_request', 'contact_message', 'agent_registration']), 404);
            $query->where('enquiry_type', $type);
        }
        if ($interest = $request->query('interest')) {
            $query->where('interest', $interest);
        }
        if ($q = $request->query('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhere('company_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('country', 'like', "%{$q}%");
            });
        }

        return view('admin.enquiries.index', [
            'enquiries' => $query->paginate(20)->withQueryString(),
            'interests' => PartnershipEnquiry::query()->distinct()->orderBy('interest')->pluck('interest')->filter(),
            'counts' => PartnershipEnquiry::query()
                ->selectRaw('status, count(*) as n')
                ->groupBy('status')->pluck('n', 'status'),
            'typeCounts' => PartnershipEnquiry::query()
                ->selectRaw('enquiry_type, count(*) as n')
                ->groupBy('enquiry_type')->pluck('n', 'enquiry_type'),
        ]);
    }

    public function show(PartnershipEnquiry $enquiry): View
    {
        Gate::authorize('manage-enquiries');

        return view('admin.enquiries.show', [
            'enquiry' => $enquiry->load('assignee'),
            'assignees' => User::where('role', 'admin')->orWhere('role', 'enquiry_manager')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, PartnershipEnquiry $enquiry): RedirectResponse
    {
        Gate::authorize('manage-enquiries');

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', PartnershipEnquiry::STATUSES)],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_at' => ['nullable', 'date'],
        ]);

        if ($data['status'] !== 'new' && ! $enquiry->handled_at) {
            $data['handled_at'] = now();
        }

        $enquiry->update($data);

        return back()->with('status', 'Enquiry updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('manage-enquiries');

        $query = PartnershipEnquiry::latest();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'enquiry_type', 'full_name', 'company_name', 'country', 'position', 'stakeholder_type', 'email', 'phone', 'interest', 'status', 'assigned_to', 'handled_at', 'created_at', 'message']);
            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $e) {
                    fputcsv($out, [
                        $e->id, $e->enquiry_type, $e->full_name, $e->company_name, $e->country, $e->position,
                        $e->stakeholder_type, $e->email, $e->phone, $e->interest, $e->status,
                        $e->assignee?->name, $e->handled_at, $e->created_at, $e->message,
                    ]);
                }
            });
            fclose($out);
        }, 'partnership-enquiries-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
