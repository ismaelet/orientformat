<?php

use App\Livewire\Admin\DataDownload\Students;
use App\Models\Schools\SchoolClass;
use App\Models\User;
use App\Models\User\Student;

test('students download writes all batches in registration order', function (): void {
    $class = SchoolClass::factory()->create();
    $users = User::factory()->count(501)->create();
    $registeredAt = now()->setDate(2023, 10, 1)->startOfDay();

    Student::insert($users->map(fn ($user) => [
        'id' => $user->id,
        'userId' => $user->id,
        'schoolClassId' => $class->id,
        'created_at' => $registeredAt,
        'updated_at' => $registeredAt,
    ])->all());

    $component = new Students;
    $component->schoolYear = 2023;
    $response = $component->downloadData();
    $path = $response->getFile()->getPathname();

    try {
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        $ids = [];
        while (($row = fgetcsv($handle)) !== false) {
            $ids[] = (int) $row[0];
        }
        fclose($handle);

        expect($header)->toHaveCount(9)
            ->and($header[6])->toBe('Anno di corso nel 2023')
            ->and($ids)->toBe($users->pluck('id')->sort()->values()->all());
    } finally {
        unlink($path);
    }
});

test('students download removes temporary files when course year excludes all rows', function (): void {
    Student::factory()->create(['created_at' => '2023-10-01 00:00:00']);
    $before = glob(storage_path('app/students_*'));
    $component = new Students;
    $component->schoolYear = 2023;
    $component->courseYear = 99;

    $component->downloadData();

    expect(session('error'))->toBe('Nessun dato trovato con i parametri selezionati.')
        ->and(glob(storage_path('app/students_*')))->toBe($before);
});
