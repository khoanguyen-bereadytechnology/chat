<?php

namespace App\Filament\Resources\PermissionResource\Widgets;

use App\Models\Activity;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPermissionActivities extends BaseWidget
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
                ->where('log_name', '=', 'permission');
            })
            ->columns([
                // ...
                Tables\Columns\TextColumn::make('subject.name'),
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
                Tables\Columns\TextColumn::make('created_at')
                    ->sortable()
                    ,
                Tables\Columns\TextColumn::make('updated_at')
                    ->sortable()
                    ,
            ]);
    }
}
