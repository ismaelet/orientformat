<?php

namespace App\Filament\Resources\SchoolClasses\RelationManagers;

use App\Models\Schools\SchoolClass;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;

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
            ])
            ->toolbarActions([
                BulkAction::make('transfer')
                    ->label('Trasferisci in un’altra classe')
                    ->modalHeading('Trasferisci gli studenti selezionati')
                    ->modalSubmitActionLabel('Trasferisci')
                    ->schema([
                        Select::make('schoolClassId')
                            ->label('Classe di destinazione')
                            ->required()
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search): array => SchoolClass::query()
                                ->whereKeyNot($this->getOwnerRecord()->getKey())
                                ->where(fn (Builder $query) => $query
                                    ->where('name', 'like', "%{$search}%")
                                    ->when(ctype_digit($search), fn (Builder $query) => $query->orWhere('id', $search))
                                    ->orWhere('code', 'like', "%{$search}%")
                                    ->orWhereHas('school', fn (Builder $query) => $query->where('name', 'like', "%{$search}%")))
                                ->with('school')
                                ->orderBy('year', 'desc')
                                ->limit(50)
                                ->get()
                                ->mapWithKeys(fn (SchoolClass $class): array => [$class->id => $class->fullName().' - '.$class->school?->name.' (#'.$class->id.')'])
                                ->all())
                            ->getOptionLabelUsing(function ($value): ?string {
                                $class = SchoolClass::with('school')->whereKeyNot($this->getOwnerRecord()->getKey())->find($value);

                                return $class ? $class->fullName().' - '.$class->school?->name.' (#'.$class->id.')' : null;
                            })
                            ->rules([
                                Rule::exists(SchoolClass::class, 'id')
                                    ->whereNull('deleted_at')
                                    ->whereNot('id', $this->getOwnerRecord()->getKey()),
                            ]),
                    ])
                    ->action(function (Collection $records, array $data, BulkAction $action): void {
                        $this->getOwnerRecord()->students()
                            ->whereKey($records->modelKeys())
                            ->update(['schoolClassId' => $data['schoolClassId']]);

                        $action->success();
                    })
                    ->successNotificationTitle('Studenti trasferiti')
                    ->deselectRecordsAfterCompletion(),
            ]);
    }
}
