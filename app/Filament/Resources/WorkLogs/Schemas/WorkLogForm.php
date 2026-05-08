<?php

namespace App\Filament\Resources\WorkLogs\Schemas;

use App\Enums\ProjectStatus;
use App\Enums\WorkLogStatus;
use App\Models\Project;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // 📌 Project
                Select::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name')
                    ->required()
                    ->options(function () {
                        return Project::query()->where('status', ProjectStatus::ACTIVE)
                            ->pluck('name', 'id');
                    }),

                // 📌 Hours
                TextInput::make('hours')
                    ->label('Hours')
                    ->numeric()
                    ->minValue(0.1)
                    ->required(),

                // 📌 Description
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->nullable(),

                // 📌 Date of work
                DatePicker::make('date')
                    ->label('Date')
                    ->required(),

                // 📌 Status (controlled system)
                Select::make('status')
                    ->label('Status')
                    ->options([
                        WorkLogStatus::PENDING->value => 'Pending',
                        WorkLogStatus::APPROVED->value => 'Approved',
                        WorkLogStatus::REJECTED->value => 'Rejected',
                    ])
                    ->default(WorkLogStatus::PENDING->value)
                    ->disabled() // employee не го менува
                    ->dehydrated(true),

                // 📌 User (hidden - auto assigned)
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(fn () => auth()->id())
                    ->disabled()
                    ->dehydrated(true),
            ]);
    }
}
