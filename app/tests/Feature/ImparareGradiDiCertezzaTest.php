<?php

use App\Helpers\Tests\ImparareAvanzatoGradiDiCertezzaHelper;
use App\Models\Activities\Test;
use App\Models\Results\User\TestResult;
use App\Models\User;
use App\Models\User\Student;
use Illuminate\Support\Facades\DB;
use Tests\Support\ResultsFixture;

function prepareCertaintyActivity(): array
{
    app()->setLocale('it');
    $fixture = ResultsFixture::seed();
    $student = Student::where('userId', $fixture['students'][0]->userId)->firstOrFail();
    test()->actingAs(User::findOrFail($student->id));
    DB::table('school_classes')->where('id', $fixture['class']->id)->update([
        'grade' => 1, 'startingGrade' => 1, 'professional' => 0,
    ]);
    DB::table('activities_areas')->updateOrInsert(['id' => 1], [
        'name' => 'Profile', 'slug' => 'profile', 'description' => '', 'color1' => '', 'color2' => '',
    ]);
    DB::table('activities_grades')->updateOrInsert(
        ['absolute_number' => 1, 'is_professional' => 0],
        ['school_relative_number' => 1, 'is_highschool' => 0],
    );
    $gradeId = DB::table('activities_grades')->where('absolute_number', 1)->where('is_professional', 0)->value('id');
    DB::table('grade_section')->updateOrInsert(['grade_id' => $gradeId, 'section_id' => 10]);
    DB::table('sections')->where('id', 10)->update(['slug' => 'imparare-avanzato']);
    DB::table('tests')->where('id', 188)->update([
        'sectionId' => 10, 'slug' => 'gradi-di-certezza', 'template' => 'blade', 'active' => 1,
    ]);

    return [Test::findOrFail(188), $student];
}

test('certainty passages support selection submission and completed review', function (): void {
    [$test, $student] = prepareCertaintyActivity();
    $this->withoutVite();

    $html = $this->get($test->url())->assertOk()->getContent();
    expect($test->helper())->toBeInstanceOf(ImparareAvanzatoGradiDiCertezzaHelper::class)
        ->and($html)->toContain('data-text-selection', 'data-single-marker="true"', 'window.initTextSelection')
        ->and($html)->not->toContain('class="marker js-marker')
        ->and(substr_count($html, 'class="js-answer"'))->toBe(5);

    $answers = ['marker0', '', 'marker0', '', 'marker0'];
    $this->post(route('test.store', $test), ['field' => $answers, 'speed' => 25])->assertRedirect();

    $result = TestResult::where('studentId', $student->id)->where('testId', $test->id)->firstOrFail();
    expect($result->results())->toBe($answers)
        ->and($result->percentage)->toBe(60);

    $html = $this->get($test->url())->assertOk()->getContent();
    expect(substr_count($html, 'selectable js-selectable correct'))->toBe(3)
        ->and(substr_count($html, 'selectable js-selectable unselected'))->toBe(2)
        ->and($html)->not->toContain('id="selection-menu"');
});

test('certainty review preserves legacy passage selections', function (): void {
    $helper = new ImparareAvanzatoGradiDiCertezzaHelper;
    $html = $helper->htmlText(['1', '3', '5']);

    expect(substr_count($html, 'selectable js-selectable correct'))->toBe(3)
        ->and(substr_count($html, 'selectable js-selectable unselected'))->toBe(2)
        ->and($helper->calculatePercentage(array_fill(0, 5, 'marker0')))->toBe(100)
        ->and($helper->calculatePercentage([]))->toBe(0)
        ->and($helper->markers())->toBe([['label' => 'Inizia a selezionare', 'count' => 5]]);
});

test('certainty migration switches only the intended activity and can roll back', function (): void {
    DB::table('tests')->where('id', 188)->update(['slug' => 'gradi-di-certezza', 'template' => 'test-next']);
    DB::table('tests')->where('id', 187)->update(['template' => 'blade']);
    $migration = require database_path('migrations/2026_12_11_170000_migrate_gradi_di_certezza_to_blade.php');
    $migration->up();
    expect(DB::table('tests')->where('id', 188)->value('template'))->toBe('blade');
    $migration->down();
    expect(DB::table('tests')->where('id', 188)->value('template'))->toBe('test-next')
        ->and(DB::table('tests')->where('id', 187)->value('template'))->toBe('blade');
});
