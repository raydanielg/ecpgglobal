<?php

namespace App\Http\Controllers;

use App\Mail\PartnershipEnquiryReceived;
use App\Models\PartnershipEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PartnershipEnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: silently accept bot submissions without storing them.
        if ($request->filled('website')) {
            return back()->with('enquiry_success', true);
        }

        $validated = $request->input('enquiry_type') === 'individual'
            ? $this->validateIndividual($request)
            : $this->validateCorporate($request);

        $enquiry = PartnershipEnquiry::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);

        $recipient = config('mail.enquiries_to');

        if ($recipient) {
            Mail::to($recipient)->send(new PartnershipEnquiryReceived($enquiry));
        } else {
            Log::warning('Partnership enquiry received but ENQUIRY_MAIL_TO is not configured.', ['enquiry_id' => $enquiry->id]);
        }

        Log::info('Partnership enquiry submitted.', ['enquiry_id' => $enquiry->id]);

        return back()->with('enquiry_success', true);
    }

    /**
     * Corporate & institutional enquiries — full organisation context required.
     *
     * @return array<string, mixed>
     */
    private function validateCorporate(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:160'],
            'country' => ['required', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:120'],
            'stakeholder_type' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'interest' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);
    }

    /**
     * Individual shipment enquiries — no company or corporate email required.
     *
     * @return array<string, mixed>
     */
    private function validateIndividual(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'shipment_origin' => ['required', 'string', 'max:120'],
            'shipment_destination' => ['required', 'string', 'max:120'],
            'shipment_type' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        return [
            ...$validated,
            'company_name' => 'Individual',
            'stakeholder_type' => 'Individual customer',
            'interest' => 'Shipment Help',
        ];
    }
}
