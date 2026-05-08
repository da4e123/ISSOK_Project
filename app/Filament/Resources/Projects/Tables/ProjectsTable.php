<?php

namespace App\Filament\Resources\Projects\Tables;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectsTable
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
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Project')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'gray' => 'finished',
                        'danger' => 'archived',
                    ]),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                ->visible(fn ($record) => auth()->user()->role === UserRole::MANAGER && $record->status !== ProjectStatus::ARCHIVED,),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->filters([
                //
            ])
            ->recordActions([

                EditAction::make()
                    ->visible(fn ($record) =>
                        auth()->user()->role === UserRole::MANAGER &&
                        $record->status !== ProjectStatus::ARCHIVED
                    ),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()->role === UserRole::MANAGER),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
