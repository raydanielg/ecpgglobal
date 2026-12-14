<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Communications</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-2xl font-bold tabular-nums text-ecpg-navy">{{ number_format($subscriberCount) }}</p>
                    <p class="mt-0.5 text-xs font-medium text-gray-600">Active subscribers</p>
                    <a href="{{ route('dashboard.footer.subscribers.index') }}" class="mt-1 inline-block text-[11px] font-semibold text-ecpg-orange hover:underline">Manage list</a>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-2xl font-bold text-ecpg-navy">{{ strtoupper($mailer) }}</p>
                    <p class="mt-0.5 text-xs font-medium text-gray-600">Mail transport</p>
                    <p class="text-[10px] text-gray-400">From: {{ $from }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-2xl font-bold tabular-nums text-ecpg-navy">{{ $emails->total() }}</p>
                    <p class="mt-0.5 text-xs font-medium text-gray-600">Emails sent (logged)</p>
                    <p class="text-[10px] text-gray-400">Logged since tracking began</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Email log --}}
                <div class="rounded-lg border border-gray-200 bg-white">
                    <div class="border-b border-gray-100 px-5 py-3.5">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Email delivery log</h3>
                    </div>
                    <ul class="divide-y divide-gray-50">
                        @forelse ($emails as $mail)
                            <li class="flex items-start gap-3 px-5 py-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $mail->status === 'sent' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                                    <x-site.icon name="{{ $mail->status === 'sent' ? 'check' : 'x' }}" class="h-3 w-3" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-medium text-ecpg-navy">{{ $mail->subject }}</p>
                                    <p class="truncate text-[11px] text-gray-400">To: {{ $mail->to }}</p>
                                </div>
                                <span class="shrink-0 text-[10px] text-gray-400">{{ $mail->created_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <li class="px-5 py-10 text-center text-xs text-gray-400">No outgoing mail logged yet.</li>
                        @endforelse
                    </ul>
                    <div class="px-5 py-3">{{ $emails->links() }}</div>
                </div>

                {{-- Subscribers --}}
                <div class="rounded-lg border border-gray-200 bg-white">
                    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3.5">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Recent subscribers</h3>
                        <a href="{{ route('dashboard.footer.subscribers.index') }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">View all</a>
                    </div>
                    <ul class="divide-y divide-gray-50">
                        @forelse ($subscribers as $sub)
                            <li class="flex items-center justify-between px-5 py-3">
                                <span class="truncate text-xs font-medium text-ecpg-navy">{{ $sub->email }}</span>
                                <span class="shrink-0 text-[10px] {{ $sub->unsubscribed_at ? 'text-red-500' : 'text-green-600' }}">
                                    {{ $sub->unsubscribed_at ? 'Unsubscribed' : 'Active' }}
                                </span>
                            </li>
                        @empty
                            <li class="px-5 py-10 text-center text-xs text-gray-400">No subscribers yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
