<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Filament\Resources\UserResource\Widgets\LatestUsersActivities;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'css-user';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('email_verified_at'),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required()
                    ->maxLength(255)
                    ->required(fn(string $operation) => $operation === "create")
                    ->placeholder("Enter a new password")
                    ->dehydrated(fn($state) => filled($state))
                    ->dehydrateStateUsing(fn($state) => Hash::make($state)),
                Forms\Components\Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->disabled(fn () => auth()->user()->cannot('user.assign-roles')),
                // ->helperText('Chọn các vai trò cho người dùng'),
                Forms\Components\Select::make('permissions')
                    ->relationship('permissions', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->disabled(fn () => auth()->user()->cannot('user.assign-permissions')),
                    Forms\Components\Section::make('Audit')
                    ->schema([
                        Forms\Components\Placeholder::make('created_by_display')
                            ->label('Created by')
                            ->content(fn($record) => $record?->creator?->name ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('created_at_display')
                            ->label('Created at')
                            ->content(fn($record) => optional($record?->created_at)?->format('d/m/Y H:i') ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('updated_by_display')
                            ->label('Updated by')
                            ->content(fn($record) => $record?->updater?->name ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('updated_at_display')
                            ->label('Updated at')
                            ->content(fn($record) => optional($record?->updated_at)?->format('d/m/Y H:i') ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('deleted_by_display')
                            ->label('Deleted by')
                            ->content(fn($record) => filled($record?->deleted_by) ? $record?->deleter?->name ?? '—' : 'None'),

                        Forms\Components\Placeholder::make('deleted_by_display')
                            ->label('Deleted at')
                            ->content(fn($record) => filled($record?->deleted_by) ? $record?->deleter?->name ?? '—' : 'None')
                        // ->visible(fn ($record) => filled($record?->deleted_by)), // chỉ hiện khi có
                    ])
                    ->columns(2)
                    ->collapsed()
                    ->hiddenOn('create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('creator')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updater')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleter')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
            RelationManagers\ActivitiesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }


    public static function getWidgets(): array
    {
        return [
            LatestUsersActivities::class
        ];
    }
}
