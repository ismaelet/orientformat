<?php

use App\Livewire\Administrator\Student\Table;
use App\Models\Schools\SchoolClass;
use App\Models\User;
use App\Models\User\Student;
use App\Models\User\Teacher;
use Filament\Actions\Testing\TestAction;
use Filament\Notifications\NotificationMailbox;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('student table resets passwords to twelve lowercase letters and digits', function (): void {
    $this->actingAs(User::factory()->create(['admin_level' => 2]));
    $teacher = Teacher::factory()->forUser(User::factory()->create())->create();
    $class = SchoolClass::factory()->create(['referentId' => $teacher->user_id]);
    $user = User::factory()->create();
    Student::create([
        'id' => $user->id,
        'userId' => $user->id,
        'schoolClassId' => $class->id,
    ]);
    $student = Student::where('userId', $user->id)->firstOrFail();
    $oldRememberToken = $user->remember_token;

    Livewire::test(Table::class, ['class' => $class])
        ->mountAction(TestAction::make('resetPassword')->table($student))
        ->assertActionMounted(TestAction::make('resetPassword')->table($student))
        ->callMountedAction();

    $mailbox = app(NotificationMailbox::class);
    $mailbox->flush();
    $notifications = $mailbox->pull();
    $body = collect($notifications)->firstWhere('title', 'Password generata')['body'];
    preg_match('/<span[^>]*>(.*?)<\/span>/', $body, $matches);
    $password = $matches[1];

    expect($password)->toMatch('/\A[a-z0-9]{12}\z/')
        ->toMatch('/[a-z]/')
        ->toMatch('/[0-9]/')
        ->and(Hash::check($password, $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->remember_token)->not->toBe($oldRememberToken);
});
