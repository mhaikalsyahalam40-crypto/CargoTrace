<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display audit log records.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', AuditLog::class);
        $query = AuditLog::with('user');

        // Search activity, entity, and user.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('entity_type', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by action.
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $auditLogs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistics.
        $stats = [
            'total' => AuditLog::count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'creates' => AuditLog::where('action', 'like', '%created%')->count(),
            'updates' => AuditLog::where('action', 'like', '%updated%')->count(),
            'deletes' => AuditLog::where('action', 'like', '%deleted%')->count(),
        ];

        return view('audit-logs.index', compact(
            'auditLogs',
            'stats'
        ));
    }

    /**
     * Display audit log details.
     */
    public function show(AuditLog $auditLog): View
    {
        Gate::authorize('view', $auditLog);
        $auditLog->load('user');

        return view('audit-logs.show', compact('auditLog'));
    }
}
