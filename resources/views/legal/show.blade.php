<x-legal.layout
    :title="$policy->title"
    :category="$policy->category"
    :intro="$policy->intro"
    :updated-at="$policy->last_reviewed_at ?? $policy->updated_at"
    :sections="$sections"
    :related="$related"
    :pdf-url="$policy->pdfUrl()"
>
    @if ($policy->slug === 'cookie-policy')
        @include('legal.partials.cookie-preferences')
    @endif
</x-legal.layout>
