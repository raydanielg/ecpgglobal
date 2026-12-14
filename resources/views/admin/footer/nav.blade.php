<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Footer Navigation') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('dashboard.footer.edit') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Footer Settings
                </a>
                <a href="{{ route('dashboard.footer.subscribers.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Subscribers
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $input = 'mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange';
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            {{-- New group --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Add Navigation Group</h3>
                <form method="POST" action="{{ route('dashboard.footer.nav.groups.store') }}" class="mt-4 flex flex-wrap items-end gap-4">
                    @csrf
                    <div class="min-w-56 flex-1">
                        <label for="group_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                        <input id="group_title" name="title" type="text" required placeholder="e.g. About ECPG" class="{{ $input }}">
                    </div>
                    <div class="w-28">
                        <label for="group_sort" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Order</label>
                        <input id="group_sort" name="sort_order" type="number" min="0" value="{{ $groups->count() }}" class="{{ $input }}">
                    </div>
                    <label class="inline-flex items-center gap-2 pb-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                        Active
                    </label>
                    <button type="submit" class="inline-flex items-center rounded-md bg-ecpg-orange px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                        Add Group
                    </button>
                </form>
                @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            @foreach ($groups as $group)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                    {{-- Group header --}}
                    <div class="border-b border-gray-100 dark:border-gray-700 p-6">
                        <form method="POST" action="{{ route('dashboard.footer.nav.groups.update', $group) }}" class="flex flex-wrap items-end gap-4">
                            @csrf
                            @method('PUT')
                            <div class="min-w-56 flex-1">
                                <label class="block text-xs font-medium uppercase tracking-wider text-gray-500">Group Title</label>
                                <input name="title" type="text" required value="{{ $group->title }}" class="{{ $input }}">
                            </div>
                            <div class="w-24">
                                <label class="block text-xs font-medium uppercase tracking-wider text-gray-500">Order</label>
                                <input name="sort_order" type="number" min="0" value="{{ $group->sort_order }}" class="{{ $input }}">
                            </div>
                            <label class="inline-flex items-center gap-2 pb-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="is_active" value="1" @checked($group->is_active) class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                                Active
                            </label>
                            <button type="submit" class="rounded-md bg-ecpg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-navy-light">Save</button>
                        </form>
                        <form method="POST" action="{{ route('dashboard.footer.nav.groups.destroy', $group) }}" class="mt-3" onsubmit="return confirm('Delete this group and all its links?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-500 hover:underline">Delete group</button>
                        </form>
                    </div>

                    {{-- Links --}}
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($group->links as $link)
                                <tr>
                                    <td class="px-6 py-3" colspan="2">
                                        <form method="POST" action="{{ route('dashboard.footer.nav.links.update', $link) }}" class="flex flex-wrap items-center gap-3">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="footer_nav_group_id" value="{{ $group->id }}">
                                            <input name="label" type="text" required value="{{ $link->label }}" placeholder="Label" class="block w-52 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                            <input name="url" type="text" required value="{{ $link->url }}" placeholder="/page or https://…" class="block min-w-64 flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                            <input name="sort_order" type="number" min="0" value="{{ $link->sort_order }}" class="block w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                            <label class="inline-flex items-center gap-1.5 text-xs text-gray-600 dark:text-gray-300">
                                                <input type="checkbox" name="is_active" value="1" @checked($link->is_active) class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                                                Active
                                            </label>
                                            <button type="submit" class="text-sm font-semibold text-ecpg-orange hover:underline">Save</button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <form method="POST" action="{{ route('dashboard.footer.nav.links.destroy', $link) }}" onsubmit="return confirm('Remove this link?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-red-500 hover:underline">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50/60 dark:bg-gray-900/40">
                                <td class="px-6 py-3" colspan="2">
                                    <form method="POST" action="{{ route('dashboard.footer.nav.links.store') }}" class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        <input type="hidden" name="footer_nav_group_id" value="{{ $group->id }}">
                                        <input name="label" type="text" required placeholder="New link label" class="block w-52 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                        <input name="url" type="text" required placeholder="/page or https://…" class="block min-w-64 flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                        <input name="sort_order" type="number" min="0" value="{{ $group->links->count() }}" class="block w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                        <label class="inline-flex items-center gap-1.5 text-xs text-gray-600 dark:text-gray-300">
                                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                                            Active
                                        </label>
                                        <button type="submit" class="rounded-md bg-ecpg-orange px-3 py-1.5 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">Add</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
