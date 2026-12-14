<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Backups &amp; Recovery</h2>
            <form method="POST" action="{{ route('dashboard.backups.store') }}">
                @csrf
                <button class="rounded-md bg-ecpg-orange px-3.5 py-2 text-xs font-semibold text-white hover:bg-ecpg-orange-dark">
                    Create snapshot now
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                <strong class="text-ecpg-navy">How it works:</strong> snapshots copy the SQLite database file into <code class="font-mono">storage/app/backups</code> on the server. Source database: <code class="font-mono">{{ $dbPath }}</code>. Schedule regular server-level backups for full protection; restore replaces the database file and should be tested in a safe environment first.
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Backup file</th>
                            <th class="px-4 py-3">Size</th>
                            <th class="px-4 py-3">Created</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($files as $file)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-ecpg-navy">{{ $file['name'] }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ number_format($file['size'] / 1024, 1) }} KB</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $file['created'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('dashboard.backups.destroy', $file['name']) }}" onsubmit="return confirm('Delete backup {{ $file['name'] }}?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-md border border-red-200 px-2.5 py-1 text-[11px] font-medium text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-10 text-center text-xs text-gray-400">No backups yet — create the first snapshot above.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
