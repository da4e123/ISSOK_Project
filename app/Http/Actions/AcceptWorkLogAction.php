<?php

namespace App\Http\Actions;

use App\Enums\WorkLogStatus;
use App\Http\Requests\WorkLogRequest;
use App\Models\WorkLog;

class AcceptWorkLogAction
{
    public function handle(WorkLog $workLog, int $approverId) : WorkLog
    {
        if($workLog->status !== WorkLogStatus::PENDING){
            throw new \Exception("Work log already processed");
        }

        $workLog->update([
            'status' => WorkLogStatus::APPROVED,
            'approved_by' => $approverId,
        ]);

        return $workLog;
    }
}
