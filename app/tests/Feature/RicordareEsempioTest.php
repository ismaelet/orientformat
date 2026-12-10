<?php

use App\Helpers\Tests\RicordareEsempioHelper;
use App\Models\Activities\Test;
use App\Models\Results\User\TestResult;
use App\Models\User;
use App\Models\User\Student;
use App\Services\Results\StudentTestResultCalculator;
use Illuminate\Support\Facades\DB;
use Tests\Support\ResultsFixture;

function prepareConceptGraph(): array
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
    DB::table('sections')->where('id', 10)->update(['slug' => 'ricordare-avanzato']);
    DB::table('tests')->where('id', 56)->update([
        'sectionId' => 10, 'slug' => 'esempio', 'template' => 'blade', 'active' => 1,
    ]);

    return [Test::findOrFail(56), $student];
}

test('graph submissions persist placements and review renders their correctness without editing controls', function (): void {
    [$test, $student] = prepareConceptGraph();
    $this->withoutVite();
    $answers = [4, 2, 1, 5, 6, 8, 10, 11, 12, 13];

    $this->post(route('test.store', $test), ['field' => $answers, 'speed' => 25])
        ->assertRedirect($test->url());

    $result = TestResult::where('studentId', $student->id)->where('testId', $test->id)->firstOrFail();
    expect($result->results())->toBe(array_map('strval', $answers))
        ->and($result->percentage)->toBe(80)
        ->and((bool) $result->completed)->toBeTrue();

    $data = $test->helper()->viewData($test, $student, $result);
    expect($data['boxes'][1]['text'])->toBe(__('tests.55-concept-4'))
        ->and($data['boxes'][1]['correct'])->toBeFalse()
        ->and($data['boxes'][5]['correct'])->toBeTrue();

    $html = $this->get($test->url())->assertOk()->getContent();
    expect($html)->toContain(__('tests.56-show-example'), 'data-graph-example-description', 'data-example-text="'.__('tests.55-concept-9').'"', __('tests.56-example-intro'), 'data-correct="false"', 'data-correct="true"', __('tests.55-concept-4'))
        ->not->toContain('class="reset"', 'class="concept-graph__choices', 'name="field[]"');
});

test('unfinished graphs have ten submitted answer fields and fixed examples', function (): void {
    [$test, $student] = prepareConceptGraph();
    $this->withoutVite();
    $data = $test->helper()->viewData($test, $student);
    $html = $this->get($test->url())->assertOk()->getContent();

    expect(substr_count($html, 'name="field[]"'))->toBe(10)
        ->and($html)->toContain('class="reset"', 'class="concept-graph__choices')
        ->and($html)->not->toContain('data-show-graph-example', 'data-example-text')
        ->and($data['boxes'][3]['text'])->toBe('fattori atmosferici')
        ->and($data['boxes'][7]['text'])->toBe('ambiente antropico')
        ->and($data['boxes'][9]['text'])->toBe('mondo organico')
        ->and($data['boxes'][14]['text'])->toBe('insediamenti produttivi');
});

test('graph submissions reject duplicate, missing and fixed concepts', function (array $answers): void {
    [$test] = prepareConceptGraph();
    $this->post(route('test.store', $test), ['field' => $answers])
        ->assertSessionHasErrors();
    $this->assertDatabaseMissing('results_tests', ['testId' => $test->id]);
})->with([
    'missing' => [[1, 2]],
    'duplicate' => [[1, 1, 4, 5, 6, 8, 10, 11, 12, 13]],
    'fixed concept' => [[3, 2, 4, 5, 6, 8, 10, 11, 12, 13]],
]);

test('graph scoring counts each editable position', function (): void {
    $helper = new RicordareEsempioHelper;
    expect($helper->calculatePercentage($helper->answerBoxes()))->toBe(100)
        ->and($helper->calculatePercentage([]))->toBe(0);
});

test('all concepts offered in the sidebar can be submitted as a completed graph', function (): void {
    [$test, $student] = prepareConceptGraph();
    $this->withoutVite();
    $html = $this->get($test->url())->assertOk()->getContent();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $choices = (new DOMXPath($document))->query('//button[contains(concat(" ", normalize-space(@class), " "), " concept-graph__choice ")]');
    $answers = [];
    foreach ($choices as $choice) {
        $answers[] = $choice->getAttribute('data-id');
    }

    expect($answers)->toHaveCount(10);
    $this->post(route('test.store', $test), ['field' => $answers])
        ->assertSessionHasNoErrors()
        ->assertRedirect($test->url());
    $this->assertDatabaseHas('results_tests', [
        'studentId' => $student->id, 'testId' => $test->id,
        'completed' => 1, 'result' => implode(',', $answers),
    ]);
    $this->get($test->url())->assertOk()
        ->assertSee('data-correct=', false)
        ->assertDontSee('class="concept-graph__choices', false)
        ->assertDontSee('class="reset"', false);
});

test('sibling concepts are interchangeable in saved scores and review', function (array $answers): void {
    [$test, $student] = prepareConceptGraph();
    $this->withoutVite();

    $this->post(route('test.store', $test), ['field' => $answers])
        ->assertSessionHasNoErrors()
        ->assertRedirect($test->url());

    $result = TestResult::where('studentId', $student->id)->where('testId', $test->id)->firstOrFail();
    expect($result->percentage)->toBe(100)
        ->and($result->results())->toBe(array_map('strval', $answers));
    $data = $test->helper()->viewData($test, $student, $result);
    foreach ($data['boxes'] as $box) {
        expect($box['correct'])->toBeTrue();
    }
    foreach ($test->helper()->answerBoxes() as $index => $boxId) {
        expect($data['boxes'][$boxId]['text'])->toBe($data['orderedConcepts'][$answers[$index] - 1]);
    }
    $html = $this->get($test->url())->assertOk()->getContent();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);
    expect($xpath->query('//*[@data-correct="true"]')->length)->toBe(10)
        ->and($xpath->query('//*[@data-correct="false"]')->length)->toBe(0);
})->with([
    'minerali and idrologia' => [[2, 1, 4, 5, 6, 8, 10, 11, 12, 13]],
    'fauna and flora' => [[1, 2, 4, 5, 6, 8, 10, 13, 12, 11]],
    'both pairs' => [[2, 1, 4, 5, 6, 8, 10, 13, 12, 11]],
]);

test('saved and displayed graph percentages exclude the prefilled items', function (): void {
    [$test, $student] = prepareConceptGraph();
    // Exactly one of the ten draggable items is in a correct position.
    $answers = [1, 4, 5, 6, 8, 10, 11, 12, 13, 2];

    $this->post(route('test.store', $test), ['field' => $answers])
        ->assertSessionHasNoErrors()
        ->assertRedirect($test->url());

    $this->assertDatabaseHas('results_tests', [
        'studentId' => $student->id, 'testId' => $test->id, 'percentage' => 10,
    ]);
    expect(app(StudentTestResultCalculator::class)->result($test->id, $student))
        ->toBe('10%');
});

test('interactive graph uses the standard recap result and restart controls', function (int $percentage): void {
    [$test, $student] = prepareConceptGraph();
    $this->withoutVite();
    DB::table('tests')->where('id', $test->id)->update(['static' => 1]);
    DB::table('tests')->where('id', 54)->update(['static' => 1]);
    $migration = require database_path('migrations/2026_12_09_210000_mark_concept_graph_tests_as_interactive.php');
    $migration->up();
    expect((int) $test->fresh()->static)->toBe(0)
        ->and((int) Test::findOrFail(54)->static)->toBe(1);
    TestResult::replaceCurrent([
        'studentId' => $student->id, 'testId' => $test->id, 'completed' => true,
        'result' => '1,2,4,5,6,8,10,11,12,13', 'percentage' => $percentage, 'speed' => 10,
    ]);

    $response = $this->withSession(['activities-year' => 1])
        ->get(route('section', $test->section))->assertOk();
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    $link = $xpath->query('//article[.//a[@href="'.$test->url().'"]]')->item(0);
    expect($link)->not->toBeNull()
        ->and($link->textContent)->toContain(__('Restart'));
    if ($percentage === 100) {
        expect($link->textContent)->toContain(__('Already completed'));
    } else {
        expect($link->textContent)->toContain(__('Result').':', $percentage.'%');
    }
    $migration->down();
    expect((int) $test->fresh()->static)->toBe(1);
})->with([0, 60, 100]);
