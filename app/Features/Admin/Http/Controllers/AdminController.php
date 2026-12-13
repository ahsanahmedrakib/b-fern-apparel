<?php

namespace App\Features\Admin\Http\Controllers;

use App\Features\Admin\Http\Requests\StoreAdminRequest;
use App\Features\Admin\Http\Requests\UpdateAdminPasswordRequest;
use App\Features\Shared\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('features.admin.admins.index', [
            'admins' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        User::query()->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Admin account created.');
    }

    public function updatePassword(UpdateAdminPasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Your password has been updated.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        if ($admin->is(Auth::user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if (User::query()->count() <= 1) {
            return back()->with('error', 'The last admin account cannot be deleted.');
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Admin account deleted.');
    }
}
