<?php

use App\Livewire\Administrator\Class\Table;
use App\Models\Schools\School;
use App\Models\Schools\SchoolClass;
use App\Models\User;
use App\Models\User\Administrator;
use App\Models\User\Teacher;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->school = School::factory()->create();
    $this->creator = Teacher::factory()->forUser(User::factory()->create())->create(['school_id' => $this->school->id]);
    $this->creator = Teacher::where('user_id', $this->creator->user_id)->firstOrFail();
    Administrator::create(['user_id' => $this->creator->user_id, 'school_id' => $this->school->id]);
    $this->colleague = Teacher::factory()->forUser(User::factory()->create())->create(['school_id' => $this->school->id]);
    $this->colleague = Teacher::where('user_id', $this->colleague->user_id)->firstOrFail();
    $this->actingAs($this->creator->user);
    $this->withoutVite();
    DB::table('activities_grades')->updateOrInsert(
        ['absolute_number' => 1, 'is_professional' => 0],
        ['school_relative_number' => 1, 'is_highschool' => 0],
    );
});

test('administrator class creation defaults to the current teacher and saves the chosen tutor', function (): void {
    Livewire::test(Table::class, ['school' => $this->school])
        ->mountAction(TestAction::make('createClass')->table())
        ->assertSchemaStateSet(['referentId' => $this->creator->id])
        ->fillForm(['grade' => 1, 'letter' => 'B', 'referentId' => $this->colleague->id])
        ->callMountedAction()
        ->assertHasNoActionErrors();

    $class = SchoolClass::where('schoolId', $this->school->id)->sole();
    expect($class->referentId)->toBe($this->colleague->id)
        ->and($class->teachers->modelKeys())->toContain($this->colleague->id, $this->creator->id);
});

test('administrator class creation rejects tutors from another school', function (): void {
    $outsider = Teacher::factory()->forUser(User::factory()->create())->create(['school_id' => School::factory()->create()->id]);
    $outsider = Teacher::where('user_id', $outsider->user_id)->firstOrFail();

    Livewire::test(Table::class, ['school' => $this->school])
        ->mountAction(TestAction::make('createClass')->table())
        ->fillForm(['grade' => 1, 'letter' => 'B', 'referentId' => $outsider->id])
        ->callMountedAction()
        ->assertHasActionErrors(['referentId']);

    expect(SchoolClass::where('schoolId', $this->school->id)->exists())->toBeFalse();
});

test('class creation without an explicit tutor keeps the current teacher', function (): void {
    $class = SchoolClass::createFromData(['grade' => 1, 'letter' => 'C', 'schoolId' => $this->school->id]);

    expect($class->referentId)->toBe($this->creator->id)
        ->and($class->teachers->modelKeys())->toBe([$this->creator->id]);
});
