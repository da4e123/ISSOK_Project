<?php

namespace App\Filament\Resources\WorkLogs\Pages;

use App\Enums\UserRole;
use App\Enums\WorkLogStatus;
use App\Filament\Resources\WorkLogs\WorkLogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWorkLog extends EditRecord
{
    protected static string $resource = WorkLogResource::class;


    protected function authorizeAccess(): void
    {
        $record = $this->record;
        $user = $record->user;

        if($user->role === UserRole::EMPLOYEE && $record->status !== WorkLogStatus::PENDING) {
            abort(403);
        }

    }
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
