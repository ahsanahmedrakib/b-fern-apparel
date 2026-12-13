@extends('layouts.admin')

@section('title', 'Admins')
@section('heading', 'Admins')

@php
    $currentUser = auth()->user();
    $openModal = $errors->any()
        ? ($errors->has('current_password') ? 'password' : 'create')
        : null;
@endphp

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-ink-800/70">
            {{ $admins->count() }} {{ Str::plural('admin', $admins->count()) }} total. You can update only your own password.
        </p>

        <button type="button" data-modal-open="admin-create-modal" class="btn btn-primary px-5 py-2.5 text-sm">Add admin</button>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-paper-200 bg-paper-50">
        <div class="overflow-x-auto">
            <table class="w-full min-w-160 text-left text-sm">
                <thead class="border-b border-paper-200 bg-paper-100/60 text-xs uppercase tracking-[0.14em] text-ink-800/70">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Admin</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Email</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Added</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-200">
                    @foreach ($admins as $admin)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy-600/15 font-display text-sm font-semibold text-navy-700">
                                        {{ Str::upper(Str::substr($admin->name, 0, 1)) }}
                                    </span>
                                    <span class="font-medium text-ink-950">{{ $admin->name }}</span>
                                    @if ($admin->is($currentUser))
                                        <span class="rounded-full bg-navy-600/15 px-2.5 py-0.5 text-xs font-semibold text-navy-700">You</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-ink-800/70">{{ $admin->email }}</td>
                            <td class="px-5 py-4 text-ink-800/70">{{ $admin->created_at->format('M j, Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($admin->is($currentUser))
                                        <button
                                            type="button"
                                            data-modal-open="admin-password-modal"
                                            class="rounded-lg border border-paper-300 px-3 py-1.5 text-xs font-medium text-ink-800 transition hover:border-ink-950/40"
                                        >
                                            Change password
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" onsubmit="return confirm('Delete this admin account? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <p class="text-xs text-ink-800/60">
            The last remaining admin cannot be deleted. You cannot delete your own account.
        </p>
    </div>

    {{-- Create modal --}}
    <div
        id="admin-create-modal"
        data-modal
        data-auto-open="{{ $openModal === 'create' ? 'true' : 'false' }}"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-create-title"
    >
        <div class="absolute inset-0 bg-ink-950/60" data-modal-close></div>

        <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-paper-200 bg-paper-50 p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="admin-create-title" class="font-display text-xl font-semibold text-ink-950">Add admin</h2>
                    <p class="mt-1 text-sm text-ink-800/70">They will be able to sign in and manage the website.</p>
                </div>
                <button type="button" data-modal-close class="grid size-8 shrink-0 place-items-center rounded-full border border-paper-300 text-ink-800 transition hover:bg-paper-200" aria-label="Close">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.admins.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="create-name" class="block text-sm font-semibold text-ink-900">
                        Name <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="create-name"
                        value="{{ old('name') }}"
                        class="field mt-2 @error('name') field-error @enderror"
                        data-autofocus
                        required
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="create-email" class="block text-sm font-semibold text-ink-900">
                        Email address <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="create-email"
                        value="{{ old('email') }}"
                        class="field mt-2 @error('email') field-error @enderror"
                        autocomplete="off"
                        required
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="create-password" class="block text-sm font-semibold text-ink-900">
                        Password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative mt-2">
                        <input
                            type="password"
                            name="password"
                            id="create-password"
                            class="field pr-12 @error('password') field-error @enderror"
                            autocomplete="new-password"
                            required
                        >
                        <button
                            type="button"
                            data-password-toggle="create-password"
                            class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-xl text-ink-800/60 transition hover:text-ink-900"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <svg data-password-icon="show" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12S5.5 5.25 12 5.25 21.75 12 21.75 12 18.5 18.75 12 18.75 2.25 12 2.25 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-password-icon="hide" class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.5 6.1A9.8 9.8 0 0 1 12 6c6.5 0 9.75 6 9.75 6a17.7 17.7 0 0 1-3.1 3.9M6.4 6.4C3.5 8.3 2.25 12 2.25 12S5.5 18 12 18a9.7 9.7 0 0 0 4.1-.9M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-ink-800/70">At least 8 characters.</p>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="create-password-confirmation" class="block text-sm font-semibold text-ink-900">
                        Confirm password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="create-password-confirmation"
                        class="field mt-2"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" class="btn btn-primary">Add admin</button>
                    <button type="button" data-modal-close class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Password modal --}}
    <div
        id="admin-password-modal"
        data-modal
        data-auto-open="{{ $openModal === 'password' ? 'true' : 'false' }}"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-password-title"
    >
        <div class="absolute inset-0 bg-ink-950/60" data-modal-close></div>

        <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-paper-200 bg-paper-50 p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="admin-password-title" class="font-display text-xl font-semibold text-ink-950">Change your password</h2>
                    <p class="mt-1 text-sm text-ink-800/70">Only the signed-in admin can change this password.</p>
                </div>
                <button type="button" data-modal-close class="grid size-8 shrink-0 place-items-center rounded-full border border-paper-300 text-ink-800 transition hover:bg-paper-200" aria-label="Close">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.admins.password.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current-password" class="block text-sm font-semibold text-ink-900">
                        Current password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="password"
                        name="current_password"
                        id="current-password"
                        class="field mt-2 @error('current_password') field-error @enderror"
                        autocomplete="current-password"
                        data-autofocus
                        required
                    >
                    @error('current_password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new-password" class="block text-sm font-semibold text-ink-900">
                        New password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative mt-2">
                        <input
                            type="password"
                            name="password"
                            id="new-password"
                            class="field pr-12 @error('password') field-error @enderror"
                            autocomplete="new-password"
                            required
                        >
                        <button
                            type="button"
                            data-password-toggle="new-password"
                            class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-xl text-ink-800/60 transition hover:text-ink-900"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <svg data-password-icon="show" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12S5.5 5.25 12 5.25 21.75 12 21.75 12 18.5 18.75 12 18.75 2.25 12 2.25 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-password-icon="hide" class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.5 6.1A9.8 9.8 0 0 1 12 6c6.5 0 9.75 6 9.75 6a17.7 17.7 0 0 1-3.1 3.9M6.4 6.4C3.5 8.3 2.25 12 2.25 12S5.5 18 12 18a9.7 9.7 0 0 0 4.1-.9M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-ink-800/70">At least 8 characters.</p>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new-password-confirmation" class="block text-sm font-semibold text-ink-900">
                        Confirm new password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="new-password-confirmation"
                        class="field mt-2"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" class="btn btn-primary">Update password</button>
                    <button type="button" data-modal-close class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endsection
