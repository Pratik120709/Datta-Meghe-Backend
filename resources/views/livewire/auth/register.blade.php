<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />
{{-- {{ dd(session()->all()) }} --}}
        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
            />

            <!-- Role Selection -->
            <div class="flex flex-col gap-1">
                <label for="selectField" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                    {{ __('Choose an option') }}
                </label>
                <select
                    id="selectField"
                     name="user_role"
                    wire:model="selectedOption"
                    class="form-select block w-full rounded-md border border-zinc-300 bg-white dark:bg-zinc-800 dark:border-zinc-600 text-zinc-900 dark:text-zinc-200 shadow-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                    required
                >
                    <option value="">{{ __('-- Select an option --') }}</option>
                    <option value="admin">{{ __('Admin') }}</option>
                    <option value="super_admin">{{ __('Super Admin') }}</option>
                </select>
            </div>

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts.auth>
