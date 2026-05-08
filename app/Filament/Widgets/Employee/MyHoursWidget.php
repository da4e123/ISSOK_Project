<?php

namespace App\Filament\Widgets\Employee;

use App\Enums\UserRole;
use App\Models\WorkLog;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MyHoursWidget extends ChartWidget
{
    protected ?string $heading = 'My Hours Widget';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getStats(): array
    {
        $userId = auth()->id();

        return [
            Stat::make(
                'My Total Hours',
                WorkLog::query()->where('user_id', $userId)->sum('hours')
            ),

            Stat::make(
                'This Week',
                WorkLog::query()->where('user_id', $userId)
                    ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
                    ->sum('hours')
            ),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->role === UserRole::EMPLOYEE;
    }
}
