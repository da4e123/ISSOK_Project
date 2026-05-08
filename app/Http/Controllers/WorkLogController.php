<?php

namespace App\Http\Controllers;

use App\Enums\WorkLogStatus;
use App\Http\Actions\AcceptWorkLogAction;
use App\Http\Actions\RejectWorkLogAction;
use App\Http\Requests\WorkLogRequest;
use App\Http\Resources\WorkLogResource;
use App\Models\WorkLog;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    //
    public function index(Request $request){
        $query = WorkLog::with(['user', 'project', 'approver']);

        if($request->user_id){
            $query->where('user_id', $request->user_id);
        }

        if($request->project_id){
            $query->where('project_id', $request->project_id);
        }
        if($request->status){
            $query->where('status', $request->status);
        }
        return WorkLogResource::collection($query->latest()->get());
    }

    public function show(WorkLog $workLog){
        $workLog->load(['user', 'project', 'approver']);
        return WorkLogResource::make($workLog);
    }

    public function store(WorkLogRequest $workLogRequest) {
        $data = $workLogRequest->validated();

        $data['status'] = WorkLogStatus::PENDING;
        $data['approved_by'] = null;

        $worklog = WorkLog::create($data);

        return WorkLogResource::make($worklog);
    }

    public function update(WorkLog $workLog, WorkLogRequest $workLogRequest) {
        if ($workLog->status !== WorkLogStatus::PENDING) {
            return response()->json(['message' => 'Cannot update processed log'], 403);
        }
        $workLog->update($workLogRequest->validated());

        return WorkLogResource::make($workLog);
    }

    public function destroy(WorkLog $workLog){
        if($workLog->status !== WorkLogStatus::PENDING){
            return response()->json([
                'message' => 'Cannot delete processed work log'
            ], 403);
        }

        if($workLog->user_id !== auth()->id()){
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $workLog->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }

    /**
     * @throws \Exception
     */
    public function approve(WorkLog $workLog, AcceptWorkLogAction $acceptWorkLogAction){
        return WorkLogResource::make(
            $acceptWorkLogAction->handle($workLog,1)
        );
    }

    /**
     * @throws \Exception
     */
    public function reject(WorkLog $workLog, RejectWorkLogAction $rejectWorkLogAction){
        return WorkLogResource::make(
            $rejectWorkLogAction->handle($workLog,1)
        );
    }
}
