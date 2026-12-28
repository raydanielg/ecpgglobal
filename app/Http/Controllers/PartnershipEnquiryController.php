<?php

namespace App\Http\Controllers;

use App\Mail\PartnershipEnquiryReceived;
use App\Models\PartnershipEnquiry;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PartnershipEnquiryController extends Controller
{
    /**
     * Success messages per copy deck — shown only after a confirmed submission.
     *
     * @var array<string, string>
     */
    private const SUCCESS_MESSAGES = [
        'partnership' => 'Thank you. Your partnership enquiry has been submitted. Our team will review your information and contact you.',
        'service_request' => 'Thank you. Your service request has been submitted. Our team will review your requirements and contact you.',
        'contact_message' => 'Thank you for contacting ECPG GLOBAL. Your message has been received.',
        'agent_registration' => 'Thank you. Your registration enquiry has been submitted. Our team will contact you regarding eligibility and the next steps.',
    ];

    public function store(Request $request): RedirectResponse
    {
        // Honeypot: silently accept bot submissions without storing them.
        if ($request->filled('website')) {
            return back()->with('enquiry_success', self::SUCCESS_MESSAGES['contact_message']);
        }

        $type = $this->resolveType($request);
        $validated = $this->validateFor($request, $type);
        $validated['enquiry_type'] = $type;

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

        Log::info('Enquiry submitted.', ['enquiry_id' => $enquiry->id, 'type' => $type]);

        return back()->with('enquiry_success', self::SUCCESS_MESSAGES[$type]);
    }

    /**
     * Map form submissions (including legacy type names) to the canonical queues.
     */
    private function resolveType(Request $request): string
    {
        return match ($request->input('enquiry_type')) {
            'individual', 'service_request' => 'service_request',
            'contact_message' => 'contact_message',
            'agent_registration' => 'agent_registration',
            default => 'partnership',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFor(Request $request, string $type): array
    {
        return match ($type) {
            'service_request' => $this->validateServiceRequest($request),
            'contact_message' => $this->validateContactMessage($request),
            'agent_registration' => $this->validateAgentRegistration($request),
            default => $this->validatePartnership($request),
        };
    }

    /**
     * Partnership enquiry — organization context required.
     *
     * @return array<string, mixed>
     */
    private function validatePartnership(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:160'],
            'country' => ['required', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:120'],
            'stakeholder_type' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'interest' => ['nullable', 'string', 'max:160'],
            'org_website' => ['nullable', 'url', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        $validated['interest'] = $validated['interest'] ?? 'Partnership Enquiry';
        $validated['meta'] = array_filter([
            'organization_website' => $validated['org_website'] ?? null,
        ]);
        unset($validated['org_website']);

        return $validated;
    }

    /**
     * Gateway service request — shipment route and service required.
     *
     * @return array<string, mixed>
     */
    private function validateServiceRequest(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'country' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'interest' => ['required', 'string', 'max:160'],
            'account_type' => ['nullable', 'string', 'in:'.implode(',', array_keys(User::ACCOUNT_TYPES))],
            'shipment_origin' => ['required', 'string', 'max:120'],
            'shipment_destination' => ['required', 'string', 'max:120'],
            'shipment_type' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        $validated['company_name'] = $validated['company_name'] ?? 'Individual';
        $validated['country'] = $validated['country'] ?? 'Not specified';
        $validated['stakeholder_type'] = 'Service customer';
        $validated['meta'] = array_filter([
            'account_type' => isset($validated['account_type'])
                ? User::ACCOUNT_TYPES[$validated['account_type']]
                : null,
        ]);
        unset($validated['account_type']);

        return $validated;
    }

    /**
     * General contact message.
     *
     * @return array<string, mixed>
     */
    private function validateContactMessage(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'country' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'interest' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        $validated['company_name'] = $validated['company_name'] ?? 'Individual';
        $validated['country'] = $validated['country'] ?? 'Not specified';
        $validated['stakeholder_type'] = 'General enquiry';

        return $validated;
    }

    /**
     * Individual Cargo Agent registration enquiry — public fallback route only;
     * it does not grant agent status or access.
     *
     * @return array<string, mixed>
     */
    private function validateAgentRegistration(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'country' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[+\d][\d\s\-()]{6,24}$/', 'max:25'],
            'preferred_gateway' => ['required', 'string', 'max:120'],
            'agent_experience' => ['nullable', 'string', 'max:2000'],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        $validated['company_name'] = $validated['company_name'] ?? 'Independent agent';
        $validated['stakeholder_type'] = 'Individual Cargo Agent';
        $validated['interest'] = 'Agent Registration';
        $validated['message'] = $validated['message'] ?? 'Cargo agent registration enquiry.';
        $validated['meta'] = array_filter([
            'preferred_gateway' => $validated['preferred_gateway'] ?? null,
            'agent_experience' => $validated['agent_experience'] ?? null,
        ]);
        unset($validated['preferred_gateway'], $validated['agent_experience']);

        return $validated;
    }
}
