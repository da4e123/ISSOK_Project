<?php

namespace App\Filament\Resources\WorkLogs\Tables;

use App\Enums\UserRole;
use App\Enums\WorkLogStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;

class WorkLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('project.name')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('hours')
                    ->label('Hours')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => WorkLogStatus::PENDING,
                        'success' => WorkLogStatus::APPROVED,
                        'danger'  => WorkLogStatus::REJECTED,
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state->value)),

                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        WorkLogStatus::PENDING->value => 'Pending',
                        WorkLogStatus::APPROVED->value => 'Approved',
                        WorkLogStatus::REJECTED->value => 'Rejected',
                    ]),
            ])

            ->recordActions([

                EditAction::make()
                    ->visible(fn ($record) =>
                    auth()->user()->role === UserRole::MANAGER ||
                    $record->status === WorkLogStatus::PENDING),

                Action::make('submit')
                    ->label('Submit')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->action(fn ($record) => $record->submit())
                    ->visible(fn ($record) => $record->canEdit())
                    ->requiresConfirmation(),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn ($record) => $record->approve(auth()->id()))
                    ->visible(fn ($record) =>
                        auth()->user()->role === UserRole::MANAGER
                        && $record->status === WorkLogStatus::PENDING
                    )
                    ->requiresConfirmation(),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->action(fn ($record) => $record->reject())
                    ->visible(fn ($record) =>
                        auth()->user()->role === UserRole::MANAGER
                        && $record->status === WorkLogStatus::PENDING
                    )
                    ->requiresConfirmation(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                    BulkAction::make('submit')
                        ->label('Submit selected')
                        ->action(fn ($records) =>
                        $records->each->submit()
                        )
                        ->requiresConfirmation(),

                    BulkAction::make('approve')
                        ->label('Approve selected')
                        ->color('success')
                        ->action(fn ($records) =>
                        $records->each(fn ($record) =>
                        $record->approve(auth()->id())
                        )
                        )
                        ->visible(fn () => auth()->user()->role === UserRole::MANAGER)
                        ->requiresConfirmation(),

                    BulkAction::make('reject')
                        ->label('Reject selected')
                        ->color('danger')
                        ->action(fn ($records) =>
                        $records->each->reject()
                        )
                        ->visible(fn () => auth()->user()->role === UserRole::MANAGER)
                        ->requiresConfirmation(),
                ]),
            ])

            ->defaultSort('date', 'desc');
    }
}
