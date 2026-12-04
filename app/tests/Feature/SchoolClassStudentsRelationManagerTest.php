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

test('selected students can be transferred to another class', function (): void {
    $this->actingAs(User::factory()->create(['admin_level' => 2]));
    $class = SchoolClass::factory()->create();
    $destination = SchoolClass::factory()->create();
    $students = User::factory()->count(4)->create()->map(fn (User $user) => Student::create([
        'id' => $user->id,
        'userId' => $user->id,
        'schoolClassId' => $class->id,
    ]));
    $students[3]->update(['schoolClassId' => $destination->id]);

    Livewire::test(StudentsRelationManager::class, [
        'ownerRecord' => $class,
        'pageClass' => EditSchoolClass::class,
    ])
        ->callTableBulkAction('transfer', [$students[0], $students[1], $students[3]], [
            'schoolClassId' => $destination->id,
        ])
        ->assertHasNoTableBulkActionErrors()
        ->assertNotified('Studenti trasferiti')
        ->assertCanNotSeeTableRecords([$students[0], $students[1]])
        ->assertCanSeeTableRecords([$students[2]]);

    expect($students[0]->fresh()->schoolClassId)->toBe($destination->id)
        ->and($students[1]->fresh()->schoolClassId)->toBe($destination->id)
        ->and($students[2]->fresh()->schoolClassId)->toBe($class->id)
        ->and($students[3]->fresh()->schoolClassId)->toBe($destination->id);
});

test('student transfer requires a valid different destination class', function (string $destinationType): void {
    $this->actingAs(User::factory()->create(['admin_level' => 2]));
    $class = SchoolClass::factory()->create();
    $deletedClass = SchoolClass::factory()->create();
    $deletedClass->delete();
    $user = User::factory()->create();
    $student = Student::create([
        'id' => $user->id,
        'userId' => $user->id,
        'schoolClassId' => $class->id,
    ]);
    $destinationId = match ($destinationType) {
        'missing' => null,
        'current' => $class->id,
        'deleted' => $deletedClass->id,
        'nonexistent' => SchoolClass::max('id') + 1,
    };

    Livewire::test(StudentsRelationManager::class, [
        'ownerRecord' => $class,
        'pageClass' => EditSchoolClass::class,
    ])
        ->callTableBulkAction('transfer', [$student], ['schoolClassId' => $destinationId])
        ->assertHasTableBulkActionErrors(['schoolClassId']);

    expect($student->fresh()->schoolClassId)->toBe($class->id);
})->with(['missing', 'current', 'deleted', 'nonexistent']);
