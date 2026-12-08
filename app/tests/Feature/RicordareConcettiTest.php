<?php

use App\Helpers\Tests\RicordareConcettiHelper;
use App\Models\Activities\Test;
use App\Models\Results\User\OtherResult;
use App\Models\Results\User\TestResult;
use Illuminate\Support\Facades\DB;
use Tests\Support\ResultsFixture;

test('concept answers are scored once and case insensitively', function (): void {
    app()->setLocale('it');

    $helper = new RicordareConcettiHelper;
    $concepts = $helper->concepts();

    expect($concepts)->toHaveCount(14)
        ->and($concepts[13])->toBe('insediamenti')
        ->and($helper->calculatePercentage([42, ...$concepts]))->toBe(100)
        ->and($helper->calculatePercentage([
            42,
            ...array_map('strtoupper', $concepts),
        ]))->toBe(100)
        ->and($helper->calculatePercentage([
            42,
            ...array_slice($concepts, 0, 12),
            $concepts[0],
        ]))->toBe(86)
        ->and($helper->calculatePercentage([
            42,
            $concepts[0],
            '',
            '',
            $concepts[3],
        ]))->toBe(14);
});

test('completed legacy concept results use the stored additional answers', function (): void {
    app()->setLocale('it');

    $fixture = ResultsFixture::seed();
    $student = $fixture['students'][0];
    DB::table('tests')->where('id', 55)->update([
        'sectionId' => 10,
        'slug' => 'concetti',
        'template' => 'blade',
    ]);
    $test = Test::findOrFail(55);
    $helper = new RicordareConcettiHelper;
    $answers = $helper->concepts();

    OtherResult::create([
        'userID' => $student->id,
        'testID' => $test->id,
        'result' => implode(',', $answers),
    ]);
    $result = TestResult::create([
        'studentId' => $student->id,
        'testId' => $test->id,
        'completed' => true,
        'result' => '42',
        'percentage' => 100,
        'speed' => 60,
    ]);

    $data = $helper->viewData($test, $student, $result);

    expect($data['answers'])->toBe($answers)
        ->and($data['duration'])->toBe(42)
        ->and($data['correctAnswers'])->each->toBeTrue();
});

test('the migration selects concept tests in remembering sections', function (): void {
    DB::table('sections')->where('id', 10)->update([
        'slug' => 'ricordare-avanzato',
    ]);
    DB::table('tests')->where('id', 55)->update([
        'sectionId' => 10,
        'slug' => 'concetti',
        'template' => 'test',
    ]);
    DB::table('tests')->where('id', 54)->update([
        'sectionId' => 10,
        'slug' => 'figure',
        'template' => 'test',
    ]);

    $migration = require database_path(
        'migrations/2026_12_08_200000_migrate_concetti_tests_to_blade.php'
    );

    $migration->up();

    expect(DB::table('tests')->where('id', 55)->value('template'))->toBe('blade')
        ->and(DB::table('tests')->where('id', 54)->value('template'))->toBe('test');

    $migration->down();

    expect(DB::table('tests')->where('id', 55)->value('template'))->toBe('test');
});
