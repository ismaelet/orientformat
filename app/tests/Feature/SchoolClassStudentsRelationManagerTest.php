<?php

use App\Filament\Resources\SchoolClasses\Pages\EditSchoolClass;
use App\Filament\Resources\SchoolClasses\RelationManagers\StudentsRelationManager;
use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use App\Models\Schools\SchoolClass;
use App\Models\User;
use App\Models\User\Student;
use Livewire\Livewire;

test('school class students relation manager lists only students in the class', function (): void {
    $this->actingAs(User::factory()->create(['admin_level' => 2]));
    $class = SchoolClass::factory()->create();
    $otherClass = SchoolClass::factory()->create();
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $student = Student::create([
        'id' => $user->id,
        'userId' => $user->id,
        'schoolClassId' => $class->id,
    ]);
    $otherStudent = Student::create([
        'id' => $otherUser->id,
        'userId' => $otherUser->id,
        'schoolClassId' => $otherClass->id,
    ]);

    expect(SchoolClassResource::getRelations())->toContain(StudentsRelationManager::class);

    Livewire::test(StudentsRelationManager::class, [
        'ownerRecord' => $class,
        'pageClass' => EditSchoolClass::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$student])
        ->assertCanNotSeeTableRecords([$otherStudent])
        ->searchTable($user->first_name)
        ->assertCanSeeTableRecords([$student]);
});
