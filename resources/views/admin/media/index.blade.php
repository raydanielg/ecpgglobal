<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Media Library') }}
        </h2>
    </x-slot>

    @php
        $statusStyles = [
            'approved' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
            'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
            'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 dark:bg-green-900/30 px-4 py-3 text-sm text-green-700 dark:text-green-300">{{ session('status') }}</div>
            @endif
            @if (session('warning'))
                <div class="mb-6 rounded-md bg-amber-50 dark:bg-amber-900/30 px-4 py-3 text-sm text-amber-700 dark:text-amber-300">{{ session('warning') }}</div>
            @endif

            <p class="mb-6 text-sm text-gray-600 dark:text-gray-300">
                {{ $assets->where('status', 'approved')->count() }} approved ·
                {{ $assets->where('status', 'pending')->count() }} pending ·
                {{ $assets->where('status', 'rejected')->count() }} rejected.
                Approved assets serve their website placement; pending and rejected ones fall back to the default map.
            </p>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($assets as $asset)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="relative bg-gray-100 dark:bg-gray-900">
                            @if ($asset->fileExists() && str_starts_with($asset->mime ?? '', 'image/'))
                                <img src="{{ $asset->url() }}" alt="{{ $asset->alt_text }}" class="aspect-video w-full object-cover" loading="lazy">
                            @else
                                <div class="flex aspect-video w-full items-center justify-center text-sm {{ $asset->fileExists() ? 'text-gray-400' : 'text-red-500' }}">
                                    {{ $asset->fileExists() ? 'No preview available' : 'File missing on disk' }}
                                </div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusStyles[$asset->status] ?? 'bg-gray-200 text-gray-700' }}">
                                {{ ucfirst($asset->status) }}
                            </span>
                            @if ($asset->ai_generated)
                                <span class="absolute right-3 top-3 rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800 dark:bg-sky-900/50 dark:text-sky-300">AI</span>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $asset->label }}</h3>
                            <p class="mt-1 font-mono text-xs text-gray-400">{{ $asset->placement }}</p>
                            <dl class="mt-3 space-y-1 text-xs text-gray-500 dark:text-gray-400">
                                <div class="flex justify-between"><dt>Licence</dt><dd class="max-w-[65%] truncate text-right">{{ $asset->license ?: '—' }}</dd></div>
                                <div class="flex justify-between"><dt>Source</dt><dd class="max-w-[65%] truncate text-right">{{ $asset->source_name ?: '—' }}</dd></div>
                                <div class="flex justify-between"><dt>Size</dt><dd>{{ $asset->width && $asset->height ? $asset->width.'×'.$asset->height : '—' }}@if($asset->size_bytes) · {{ number_format($asset->size_bytes / 1024) }}KB @endif</dd></div>
                            </dl>
                            @if ($asset->review_note)
                                <p class="mt-3 rounded bg-gray-50 dark:bg-gray-900/50 p-2 text-xs text-gray-500 dark:text-gray-400">{{ $asset->review_note }}</p>
                            @endif
                            <div class="mt-4 flex items-center gap-2">
                                <a href="{{ route('dashboard.media.edit', $asset) }}" class="rounded-md bg-gray-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">Edit</a>
                                @if ($asset->status !== 'approved')
                                    <form method="POST" action="{{ route('dashboard.media.approve', $asset) }}">
                                        @csrf
                                        <button class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-500">Approve</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
