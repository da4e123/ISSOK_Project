<?php

namespace App\Http\Actions;

use App\Enums\WorkLogStatus;
use App\Models\WorkLog;

class RejectWorkLogAction
{
    public function handle(WorkLog $workLog, int $approverId) : WorkLog{
        if($workLog->status !== WorkLogStatus::PENDING){
            throw new \Exception('Work log already processed');
        }

        $workLog->update([
            'status' => WorkLogStatus::REJECTED,
            'approved_by' => $approverId,
        ]);
        return $workLog;
    }
}
