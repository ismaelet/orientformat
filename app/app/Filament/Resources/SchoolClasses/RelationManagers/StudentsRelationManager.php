<?php

namespace App\Filament\Resources\SchoolClasses\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $title = 'Studenti';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                TextColumn::make('user.first_name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.last_name')
                    ->label('Cognome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Registrato/a il')
                    ->date()
                    ->sortable(),
            ]);
    }
}
