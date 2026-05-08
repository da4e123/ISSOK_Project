<?php

namespace App\Filament\Widgets\Employee;

use App\Models\WorkLog;
use Filament\Widgets\ChartWidget;

class MyProjectsWidget extends ChartWidget
{
    protected ?string $heading = 'My Projects Widget';

    protected function getData(): array
    {
        $data = WorkLog::query()
            ->where('user_id', auth()->id())
            ->with('project')
            ->get()
            ->groupBy('project.name')
            ->map(fn ($logs) => $logs->sum('hours'));

        return [
            'datasets' => [
                [
                    'label' => 'Hours',
                    'data' => $data->values(),
                ],
            ],
            'labels' => $data->keys(),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->role === \App\Enums\UserRole::EMPLOYEE;
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
