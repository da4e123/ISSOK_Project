<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function summary(){
        return response()->json([
            'total_hours' => WorkLog::query()->sum('hours'),
            'total_projects' => Project::query()->count(),
            'active_projects' => Project::query()->where('status', ProjectStatus::ACTIVE)->count(),
            'total_users' => User::query()->count(),
        ]);

    }
    public function topUsers(){
        return WorkLog::selectRaw('user_id, SUM(hours) as total_hours')
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_hours')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'label' => $item->user->name,
                'value' => (float) $item->total_hours,
            ]);
    }

    public function topProjects(){
        return WorkLog::selectRaw('project_id, SUM(hours) as total_hours')
            ->with('project')
            ->groupBy('project_id')
            ->orderByDesc('total_hours')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'label' => $item->project->name,
                'value' => (float) $item->total_hours,
            ]);
    }
}
