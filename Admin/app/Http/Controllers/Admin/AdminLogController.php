<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActionLog;
use Illuminate\Http\Request;

class AdminLogController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
        // Seul le super admin peut accéder
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Accès réservé au super administrateur.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = AdminActionLog::with('admin')->latest();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('admin_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('resource_name', 'like', "%{$search}%")
                  ->orWhere('action_type', 'like', "%{$search}%")
                  ->orWhere('resource_type', 'like', "%{$search}%");
            });
        }

        // Filtrage par admin
        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        // Filtrage par type d'action
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        // Filtrage par type de ressource
        if ($request->filled('resource_type')) {
            $query->where('resource_type', $request->resource_type);
        }

        // Filtrage par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50)->withQueryString();
        
        // Obtenir la liste des admins pour le filtre
        $admins = \App\Models\User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.logs.index', compact('logs', 'admins'));
    }
}
