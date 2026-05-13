<?php

namespace App\Http\Controllers;

use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function index()
    {
        $activities = Activity::with('causer')
            ->latest()
            ->get();

        return view('audit_logs.index', compact('activities'));
    }
}