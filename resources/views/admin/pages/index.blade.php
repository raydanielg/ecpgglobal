<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Website CMS</h2>
    </x-slot>

    @php
        $pages = [
            ['name' => 'Homepage', 'path' => '/', 'module' => 'Media + Footer', 'manage' => route('dashboard.media.index')],
            ['name' => 'About', 'path' => '/about', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Our Business', 'path' => '/business', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Industries', 'path' => '/solutions', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Infrastructure', 'path' => '/infrastructure', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Global Network', 'path' => '/network', 'module' => 'Network CMS', 'manage' => route('dashboard.network.index')],
            ['name' => 'Partnerships', 'path' => '/partnerships', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Individual Cargo Agents', 'path' => '/partnerships/cargo-agents', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Service Portal', 'path' => '/portal', 'module' => 'Media', 'manage' => route('dashboard.media.index')],
            ['name' => 'Contact', 'path' => '/contact', 'module' => 'Settings', 'manage' => route('dashboard.settings.index')],
            ['name' => 'Insights listing', 'path' => '/insights', 'module' => 'Insights CMS', 'manage' => route('dashboard.insights.index')],
            ['name' => 'Footer & Navigation', 'path' => 'site-wide', 'module' => 'Footer', 'manage' => route('dashboard.footer.edit')],
            ['name' => 'Newsletter / Subscribers', 'path' => 'site-wide', 'module' => 'Communications', 'manage' => route('dashboard.communications.index')],
            ['name' => 'Legal & Policies', 'path' => '/legal', 'module' => 'Legal CMS', 'manage' => route('dashboard.legal.index')],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                Core public pages are <strong class="text-ecpg-navy">code-managed</strong> (their layout lives in versioned templates for integrity). Content modules — images, footer, insights, legal policies, contact details — are fully editable through the linked managers below.
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Page</th>
                            <th class="px-4 py-3">Public path</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Managed via</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($pages as $page)
                            <tr>
                                <td class="px-4 py-3 text-xs font-medium text-ecpg-navy">{{ $page['name'] }}</td>
                                <td class="px-4 py-3 font-mono text-[11px] text-gray-500">{{ $page['path'] }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-green-50 px-2.5 py-0.5 text-[10px] font-semibold text-green-700">Published</span></td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $page['module'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ $page['manage'] }}" class="rounded-md border border-gray-200 px-2.5 py-1 text-[11px] font-medium text-gray-600 hover:border-ecpg-orange hover:text-ecpg-orange">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
