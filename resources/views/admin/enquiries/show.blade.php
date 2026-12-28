<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Enquiry') }} #{{ $enquiry->id }} — {{ $enquiry->full_name }}
            </h2>
            <a href="{{ route('dashboard.enquiries.index') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:underline">&larr; All enquiries</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 dark:bg-green-900/30 px-4 py-3 text-sm text-green-700 dark:text-green-300">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 dark:bg-red-900/30 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-2">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Submission</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Queue</dt><dd class="text-right"><span class="inline-flex rounded-full bg-ecpg-navy/5 px-2.5 py-0.5 text-xs font-semibold text-ecpg-navy">{{ ucwords(str_replace('_', ' ', $enquiry->enquiry_type ?? 'partnership')) }}</span></dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Name</dt><dd class="text-right font-medium text-gray-900 dark:text-gray-100">{{ $enquiry->full_name }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Position</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->position ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Company</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->company_name }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Country</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->country }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Email</dt><dd class="text-right"><a href="mailto:{{ $enquiry->email }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ $enquiry->email }}</a></dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Phone</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->phone ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Interest</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->interest }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Stakeholder type</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->stakeholder_type ?: '—' }}</dd></div>
                        @if ($enquiry->shipment_origin || $enquiry->shipment_destination)
                            <div class="flex justify-between gap-4"><dt class="text-gray-500">Route</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->shipment_origin }} → {{ $enquiry->shipment_destination }}</dd></div>
                        @endif
                        @foreach (($enquiry->meta ?? []) as $key => $value)
                            <div class="flex justify-between gap-4"><dt class="text-gray-500">{{ ucwords(str_replace('_', ' ', $key)) }}</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $value }}</dd></div>
                        @endforeach
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">Received</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->created_at->format('j M Y, H:i') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">First handled</dt><dd class="text-right text-gray-700 dark:text-gray-300">{{ $enquiry->handled_at?->format('j M Y, H:i') ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-gray-500">IP</dt><dd class="text-right font-mono text-xs text-gray-500">{{ $enquiry->ip_address ?: '—' }}</dd></div>
                    </dl>
                    <div class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500">Message</h4>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-700 dark:text-gray-300">{{ $enquiry->message }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('dashboard.enquiries.update', $enquiry) }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 space-y-5">
                    @csrf @method('PUT')
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Manage</h3>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Status</label>
                        <select name="status" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                            @foreach (\App\Models\PartnershipEnquiry::STATUSES as $s)
                                <option value="{{ $s }}" @selected(old('status', $enquiry->status) === $s)>{{ \App\Models\PartnershipEnquiry::STATUS_LABELS[$s] ?? ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Follow-up date</label>
                        <input type="date" name="follow_up_at" value="{{ old('follow_up_at', $enquiry->follow_up_at?->format('Y-m-d')) }}"
                            class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        <p class="mt-1 text-[10px] text-gray-400">Optional reminder — due follow-ups surface on the dashboard.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Assign to</label>
                        <select name="assigned_to" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                            <option value="">Unassigned</option>
                            @foreach ($assignees as $u)
                                <option value="{{ $u->id }}" @selected((int) old('assigned_to', $enquiry->assigned_to) === $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Internal notes</label>
                        <textarea name="internal_notes" rows="8" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm" placeholder="Follow-up activity, call notes, next steps…">{{ old('internal_notes', $enquiry->internal_notes) }}</textarea>
                    </div>
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
