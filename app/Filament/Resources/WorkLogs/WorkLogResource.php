<?php

namespace App\Filament\Resources\WorkLogs;

use App\Enums\UserRole;
use App\Filament\Resources\WorkLogs\Pages\CreateWorkLog;
use App\Filament\Resources\WorkLogs\Pages\EditWorkLog;
use App\Filament\Resources\WorkLogs\Pages\ListWorkLogs;
use App\Filament\Resources\WorkLogs\Schemas\WorkLogForm;
use App\Filament\Resources\WorkLogs\Tables\WorkLogsTable;
use App\Models\WorkLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WorkLogResource extends Resource
{
    protected static ?string $model = WorkLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return WorkLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorkLogs::route('/'),
            'create' => CreateWorkLog::route('/create'),
            'edit' => EditWorkLog::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->role === UserRole::MANAGER;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();

        if ($user->role === UserRole::EMPLOYEE) {
            $query->where('user_id', $user->id);
        }

        // manager → ништо не филтрираме (гледа сè)

        return $query;
    }
}
