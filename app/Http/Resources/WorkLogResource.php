<?php

namespace App\Http\Resources;

use App\Enums\WorkLogStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
            'hours' => $this->hours,
            'description' => $this->description,

            'status' => $this->status->value,


            // 👤 User info (minimal, frontend friendly)
            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
                'email' => $this->user?->email,
            ],

            // 📁 Project info
            'project' => [
                'id' => $this->project?->id,
                'name' => $this->project?->name,
            ],

            // 👨‍💼 Who approved it
            'approved_by' => $this->approver ? [
                'id' => $this->approver->id,
                'name' => $this->approver->name,
            ] : null,

            // ⚡ UI helper fields (многу корисно за React)
            'can_edit' => $this->status === 'pending',
            'can_delete' => $this->status === 'pending',
            'is_pending' => $this->status === WorkLogStatus::PENDING,
            'is_approved' => $this->status === WorkLogStatus::APPROVED,
            'is_rejected' => $this->status === WorkLogStatus::REJECTED,

            'status_label' => ucfirst($this->status->value),


        ];
    }
}
