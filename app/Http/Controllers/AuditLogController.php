<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'action' => ['nullable', 'in:CREATE,UPDATE,DELETE'],
            'table_name' => ['nullable', 'string', 'max:100'],
        ]);

        return view('audit.index', [
            'logs' => AuditLog::query()
                ->with('user')
                ->when($filters['action'] ?? null, fn ($query, $action) => $query->where('action', $action))
                ->when($filters['table_name'] ?? null, fn ($query, $table) => $query->where('table_name', 'like', '%'.$table.'%'))
                ->latest('created_at')
                ->paginate(50)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }
}
