<?php

namespace App\Filament\Resources\UserResource\Widgets;

use App\Models\Activity;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestUsersActivities extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->query(function() {
                // ...
                return Activity::query()
                ->with('causer')
                ->latest('created_at')
                ->where('log_name', '=', 'user');
            })
            ->columns([
                // ...
                Tables\Columns\TextColumn::make('subject.name')
                    ->label('User Target'),
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('Name'),
                Tables\Columns\TextColumn::make('causer.email')
                    ->label('Email'),
                Tables\Columns\TextColumn::make('event')
                ->colors([
                    'success' => 'created',
                    'warning' => 'updated',
                    'danger'  => 'deleted',
                    'info'    => 'restored',
                    'primary' => 'published',
                ])
                ->sortable()
                ->searchable(),
                Tables\Columns\TextColumn::make('created_at'),
                Tables\Columns\TextColumn::make('updated_at'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }
}
