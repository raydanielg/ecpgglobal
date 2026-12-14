<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->when($request->query('role'), fn ($q, $role) => $q->where('role', $role))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => User::ROLES,
        ]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User, 'roles' => User::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ]);

        $user = DB::transaction(fn () => User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'],
            'email_verified_at' => now(),
        ]));

        AdminAuditLog::record('user.created', $user, ['role' => $user->role]);
        $this->securityEvent(SecurityEvent::TYPE_USER_CREATED, $user);

        return redirect()->route('dashboard.users.index')->with('status', 'Administrator created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'roles' => User::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ]);

        if ($user->role !== $data['role'] && $this->isLastSuperAdmin($user)) {
            return back()->withErrors(['role' => 'You cannot demote the last active Super Administrator.'])->withInput();
        }

        DB::transaction(function () use ($user, $data) {
            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
            ]);
            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();
        });

        if ($user->wasChanged('role')) {
            $this->securityEvent(SecurityEvent::TYPE_ROLE_CHANGED, $user, ['role' => $user->role]);
        }
        AdminAuditLog::record('user.updated', $user, ['role' => $user->role]);

        return redirect()->route('dashboard.users.index')->with('status', 'Administrator updated.');
    }

    public function suspend(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'You cannot suspend your own account.']);
        }
        if ($this->isLastSuperAdmin($user)) {
            return back()->withErrors(['user' => 'The last active Super Administrator cannot be suspended.']);
        }

        $user->forceFill(['suspended_at' => now()])->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        AdminAuditLog::record('user.suspended', $user);
        $this->securityEvent(SecurityEvent::TYPE_USER_SUSPENDED, $user);

        return back()->with('status', 'Account suspended and sessions revoked.');
    }

    public function reactivate(User $user)
    {
        $user->forceFill(['suspended_at' => null])->save();
        AdminAuditLog::record('user.reactivated', $user);
        $this->securityEvent(SecurityEvent::TYPE_USER_REACTIVATED, $user);

        return back()->with('status', 'Account reactivated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($this->isLastSuperAdmin($user)) {
            return back()->withErrors(['user' => 'The last active Super Administrator cannot be deleted.']);
        }

        DB::transaction(function () use ($user) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
            AdminAuditLog::record('user.deleted', $user, ['email' => $user->email]);
            $this->securityEvent(SecurityEvent::TYPE_USER_DELETED, $user, ['email' => $user->email]);
            $user->delete();
        });

        return redirect()->route('dashboard.users.index')->with('status', 'Administrator removed.');
    }

    private function isLastSuperAdmin(User $user): bool
    {
        return $user->isSuperAdmin()
            && User::where('role', User::ROLE_SUPER_ADMIN)->whereNull('suspended_at')->count() <= 1;
    }

    private function securityEvent(string $type, User $user, array $meta = []): void
    {
        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => $type,
            'email' => $user->email,
            'ip' => request()->ip(),
            'result' => 'success',
            'meta' => $meta + ['actor' => auth()->user()?->email],
        ]);
    }
}
