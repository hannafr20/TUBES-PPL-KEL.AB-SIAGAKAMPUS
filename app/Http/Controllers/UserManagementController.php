<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('roles')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        // Admin tidak boleh mengubah role akunnya sendiri (supaya tidak terkunci)
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa mengubah role akunmu sendiri.');
        }

        $oldRole = $user->getRoleNames()->implode(', ') ?: '(tanpa role)';

        $user->syncRoles($request->validated('role'));

        // PBI-10: catat perubahan role (sebelum dan sesudah)
        AuditLogger::log(
            'user.role_changed',
            "Role {$user->name} ({$user->email}) diubah dari '{$oldRole}' menjadi '{$request->validated('role')}'"
        );

        return back()->with('success', "Role {$user->name} diubah menjadi {$request->validated('role')}.");
    }
}