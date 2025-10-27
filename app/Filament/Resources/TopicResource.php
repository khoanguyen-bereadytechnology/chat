<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TopicResource\Pages;
use App\Filament\Resources\TopicResource\RelationManagers;
use App\Filament\Resources\TopicResource\Widgets\LatestTopicsActivities;
use App\Models\Topic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class TopicResource extends Resource
{
    protected static ?string $model = Topic::class;

    protected static ?string $navigationIcon = 'tabler-label';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state, $operation) => $operation === 'edit' ? '' : $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn($operation) => $operation === 'edit'),
                Forms\Components\FileUpload::make('thumbnail')
                    ->required()
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1',
                    ]),
                Forms\Components\TextArea::make('description')
                    ->required()
                    ->maxLength(255),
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
                Tables\Columns\ImageColumn::make('thumbnail'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_by')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_by')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_by')
                    ->searchable()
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
            'index' => Pages\ListTopics::route('/'),
            'create' => Pages\CreateTopic::route('/create'),
            'view' => Pages\ViewTopic::route('/{record}'),
            'edit' => Pages\EditTopic::route('/{record}/edit'),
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
            LatestTopicsActivities::class
        ];
    }
}
