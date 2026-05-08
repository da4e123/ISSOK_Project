<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // 📌 Project Name
                TextInput::make('name')
                    ->label('Project Name')
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn ($record) =>
                        $record && $record->status === ProjectStatus::FINISHED),
                // 📌 Description
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->nullable(),

                // 📌 Status (Enum)
                Select::make('status')
                    ->label('Status')
                    ->options([
                        ProjectStatus::FINISHED->value => 'Finished',
                        ProjectStatus::ACTIVE->value => 'Active',
                        ProjectStatus::ARCHIVED->value => 'Archived',
                    ])
                    ->default(ProjectStatus::ACTIVE->value)
                    ->required(),

                // 📌 Start Date
                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->disabled(fn ($record) =>
                        $record && $record->status !== ProjectStatus::ACTIVE),


                // 📌 End Date
                DatePicker::make('end_date')
                    ->label('End Date')
                    ->nullable(),

                // 📌 Approved By (hidden or optional admin-only)
                TextInput::make('approved_by')
                    ->label('Approved By (User ID)')
                    ->numeric()
                    ->nullable()
                    ->visible(fn () => auth()->user()->role === 'manager'),

                // 📌 Approved At
                DatePicker::make('approved_at')
                    ->label('Approved At')
                    ->nullable()
                    ->visible(fn () => auth()->user()->role === 'manager'),
            ]);
    }
}
