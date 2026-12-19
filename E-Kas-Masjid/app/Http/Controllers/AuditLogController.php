<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AuditLog::class);

        $query = AuditLog::query()->with('user:id,name,role')->latest('created_at');

        if ($request->filled('activity')) {
            $query->where('activity', 'like', '%' . $request->string('activity')->toString() . '%');
        }

        if ($request->filled('event')) {
            $query->where('event', 'like', '%' . $request->string('event')->toString() . '%');
        }

        if ($request->filled('severity') && in_array($request->severity, ['info', 'warning', 'critical'], true)) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('activity', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.audit-logs.index', compact('logs'));
    }
}
