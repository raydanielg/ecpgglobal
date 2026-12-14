<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AuditAdminController extends Controller
{
    public function index(Request $request)
    {
        $logs = AdminAuditLog::with('user')
            ->when($request->query('action'), fn ($q, $a) => $q->where('action', 'like', "%{$a}%"))
            ->when($request->query('user_id'), fn ($q, $u) => $q->where('user_id', $u))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.audit.index', [
            'logs' => $logs,
            'users' => \App\Models\User::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
