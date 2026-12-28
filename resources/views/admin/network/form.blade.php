@php
    $input = 'w-full rounded-md border-gray-300 text-sm text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:ring-ecpg-orange';
    $label = 'block text-sm font-medium text-ecpg-navy';
    $isEdit = $location->exists;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 leading-tight">{{ $isEdit ? 'Edit Network Location' : 'Add Network Location' }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $isEdit ? route('dashboard.network.update', $location) : route('dashboard.network.store') }}" class="rounded-lg border border-gray-200 bg-white p-6 sm:p-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="sm:col-span-2">
                    <label for="name" class="{{ $label }}">Name <span class="text-ecpg-orange">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $location->name) }}" placeholder="Dar es Salaam Flagship Gateway" class="{{ $input }} mt-1.5">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="country" class="{{ $label }}">Country <span class="text-ecpg-orange">*</span></label>
                    <input id="country" name="country" type="text" required value="{{ old('country', $location->country) }}" class="{{ $input }} mt-1.5">
                    @error('country')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="city" class="{{ $label }}">City</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $location->city) }}" class="{{ $input }} mt-1.5">
                    @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="category" class="{{ $label }}">Category <span class="text-ecpg-orange">*</span></label>
                    <select id="category" name="category" required class="{{ $input }} mt-1.5">
                        @foreach ($categories as $value => $text)
                            <option value="{{ $value }}" @selected(old('category', $location->category) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="facility_type" class="{{ $label }}">Facility type <span class="text-ecpg-orange">*</span></label>
                    <select id="facility_type" name="facility_type" required class="{{ $input }} mt-1.5">
                        @foreach ($facilityTypes as $value => $text)
                            <option value="{{ $value }}" @selected(old('facility_type', $location->facility_type) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('facility_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="{{ $label }}">Status <span class="text-ecpg-orange">*</span></label>
                    <select id="status" name="status" required class="{{ $input }} mt-1.5">
                        @foreach ($statuses as $value => $text)
                            <option value="{{ $value }}" @selected(old('status', $location->status) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-gray-400">"Ready" and "Live" must reflect verified status only.</p>
                    @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="operator_relationship" class="{{ $label }}">Operator relationship <span class="text-ecpg-orange">*</span></label>
                    <select id="operator_relationship" name="operator_relationship" required class="{{ $input }} mt-1.5">
                        @foreach ($operators as $value => $text)
                            <option value="{{ $value }}" @selected(old('operator_relationship', $location->operator_relationship) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('operator_relationship')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="services" class="{{ $label }}">Services (comma-separated)</label>
                    <input id="services" name="services" type="text" value="{{ old('services', $location->services) }}" placeholder="Collection, Consolidation, Processing" class="{{ $input }} mt-1.5">
                    @error('services')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="{{ $label }}">Description</label>
                    <textarea id="description" name="description" rows="3" class="{{ $input }} mt-1.5">{{ old('description', $location->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="image" class="{{ $label }}">Image path</label>
                    <input id="image" name="image" type="text" value="{{ old('image', $location->image) }}" placeholder="brand/runway-aerial.jpg" class="{{ $input }} mt-1.5">
                    @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="contact" class="{{ $label }}">Contact</label>
                    <input id="contact" name="contact" type="text" value="{{ old('contact', $location->contact) }}" class="{{ $input }} mt-1.5">
                    @error('contact')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="cta_label" class="{{ $label }}">CTA label</label>
                    <input id="cta_label" name="cta_label" type="text" value="{{ old('cta_label', $location->cta_label) }}" placeholder="Discuss this hub" class="{{ $input }} mt-1.5">
                    @error('cta_label')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="cta_url" class="{{ $label }}">CTA URL</label>
                    <input id="cta_url" name="cta_url" type="text" value="{{ old('cta_url', $location->cta_url) }}" placeholder="/partnerships#partnership-enquiry" class="{{ $input }} mt-1.5">
                    @error('cta_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="sort_order" class="{{ $label }}">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $location->sort_order ?? 0) }}" class="{{ $input }} mt-1.5">
                    @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2.5 text-sm text-ecpg-navy">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location->is_active ?? true)) class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                        Visible on public network page
                    </label>
                </div>

                <div class="sm:col-span-2 flex items-center gap-3 pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-6 py-2.5 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                        {{ $isEdit ? 'Save changes' : 'Add location' }}
                    </button>
                    <a href="{{ route('dashboard.network.index') }}" class="text-sm font-medium text-gray-500 hover:text-ecpg-navy">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
