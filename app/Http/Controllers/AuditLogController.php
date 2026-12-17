<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->orderByDesc('created_at');

        // Filter event
        if ($event = $request->input('event')) {
            $query->where('event', $event);
        }

        // Filter model
        if ($modelType = $request->input('model')) {
            $query->where('auditable_type', $modelType);
        }

        // Filter user
        if ($userId = $request->input('user')) {
            $query->where('user_id', $userId);
        }

        // Filter tanggal
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs  = $query->paginate(25)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name']);

        $modelTypes = [
            'App\\Models\\OutgoingTransaction' => 'Palet Keluar',
            'App\\Models\\ReturnTransaction'   => 'Palet Kembali',
            'App\\Models\\Customer'            => 'Customer',
            'App\\Models\\PalletType'          => 'Jenis Palet',
            'App\\Models\\User'                => 'User',
        ];

        return view('audit-logs.index', compact('logs', 'users', 'modelTypes'));
    }

    public function show(AuditLog $auditLog): View
    {
        return view('audit-logs.show', compact('auditLog'));
    }
}
