<?php

namespace App\Http\Controllers;

use App\Models\WorkLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    public function hoursPerUser(Request $request){
        $data = WorkLog::selectRaw('user_id, SUM(hours) as total_hours')
            ->with('user')
            ->groupBy('user_id')
            ->get()
            ->sortByDesc('total_hours')
            ->map(fn ($item) => [
                'label' => $item->user->name,
                'value' => $item->total_hours
            ]);

        return response()->json($data);

    }
    public function hoursPerProject(Request $request){
        $data = WorkLog::selectRaw('project_id, SUM(hours) as total_hours')
            ->with('project')
            ->groupBy('project_id')
            ->get()
            ->sortByDesc('total_hours')
            ->map(fn ($item) => [
                'project_id' => $item->project->id,
                'label' => $item->project->name,
                'value' => $item->total_hours
            ]);


        return response()->json($data);
    }

    public function monthlyReport(Request $request)
    {
        $year = $request->year ?? now()->year;

        $data = WorkLog::selectRaw("
            strftime('%m', date) as month,
            SUM(hours) as total_hours
        ")
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => date('F', mktime(0, 0, 0, (int) $item->month, 1)),
                    'value' => (float) $item->total_hours,
                ];
            });

        return response()->json($data);
    }

    public function statusDistribution(){
        $data = WorkLog::selectRaw('status, COUNT(*) as total' )
            ->groupBy('status')
            ->get()
            ->map(fn ($item) => [
                'label' => $item->status,
                'value' => (int) $item->total
            ]);

        return response()->json($data);
    }

}
