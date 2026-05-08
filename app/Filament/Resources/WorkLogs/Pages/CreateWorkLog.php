<?php

namespace App\Filament\Resources\WorkLogs\Pages;

use App\Enums\WorkLogStatus;
use App\Filament\Resources\WorkLogs\WorkLogResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkLog extends CreateRecord
{
    protected static string $resource = WorkLogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['status'] = WorkLogStatus::PENDING;

        return $data;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Work log created successfully')
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
