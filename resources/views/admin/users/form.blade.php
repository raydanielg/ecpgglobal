<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">
            {{ $user->exists ? 'Edit Administrator' : 'New Administrator' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-5 rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ $user->exists ? route('dashboard.users.update', $user) : route('dashboard.users.store') }}"
                class="space-y-5 rounded-lg border border-gray-200 bg-white p-6">
                @csrf
                @if ($user->exists) @method('PUT') @endif

                <div>
                    <label class="block text-xs font-semibold text-ecpg-navy">Full name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" required
                        class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ecpg-navy">Email address</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                        class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ecpg-navy">Role</label>
                    <select name="role" required class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                        @foreach ($roles as $key => $label)
                            <option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[10px] text-gray-400">Super Administrator has unrestricted platform control. Choose carefully.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-ecpg-navy">{{ $user->exists ? 'New password (optional)' : 'Password' }}</label>
                        <input name="password" type="password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password"
                            class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ecpg-navy">Confirm password</label>
                        <input name="password_confirmation" type="password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password"
                            class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
                    <a href="{{ route('dashboard.users.index') }}" class="text-xs font-medium text-gray-500 hover:text-ecpg-navy">Cancel</a>
                    <button class="rounded-md bg-ecpg-orange px-5 py-2 text-xs font-semibold text-white hover:bg-ecpg-orange-dark">
                        {{ $user->exists ? 'Save changes' : 'Create administrator' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
