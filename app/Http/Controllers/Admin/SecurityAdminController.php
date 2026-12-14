<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityAdminController extends Controller
{
    public function index(Request $request)
    {
        $events = SecurityEvent::with('user')
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $sessions = DB::table('sessions')
            ->whereNotNull('user_id')
            ->selectRaw('user_id, count(*) as sessions, max(last_activity) as last_seen')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        return view('admin.security.index', [
            'events' => $events,
            'types' => SecurityEvent::TYPES,
            'sessions' => $sessions,
            'users' => User::orderBy('name')->get(),
            'stats' => [
                'failed_24h' => SecurityEvent::where('type', SecurityEvent::TYPE_LOGIN_FAILED)->where('created_at', '>=', now()->subDay())->count(),
                'logins_24h' => SecurityEvent::where('type', SecurityEvent::TYPE_LOGIN)->where('created_at', '>=', now()->subDay())->count(),
                'mfa_enabled' => User::whereNotNull('two_factor_secret')->count(),
                'active_sessions' => $sessions->count(),
            ],
        ]);
    }

    public function revokeSessions(User $user)
    {
        DB::table('sessions')->where('user_id', $user->id)->delete();

        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => SecurityEvent::TYPE_SESSION_REVOKED,
            'email' => $user->email,
            'ip' => request()->ip(),
            'result' => 'success',
            'meta' => ['actor' => auth()->user()?->email],
        ]);

        return back()->with('status', "All sessions revoked for {$user->email}.");
    }
}
