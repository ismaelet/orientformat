<?php

namespace App\Helpers\Tests;

use App\Interfaces\TestHelperInterface;
use App\Models\Activities\Test;
use App\Models\Results\User\OtherResult;
use App\Models\Results\User\TestResult;
use App\Models\User\Student;
use App\Models\User\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RicordareConcettiHelper implements TestHelperInterface
{
    private const array CONCEPT_TRANSLATIONS = [
        'tests.55-concept-1',
        'tests.55-concept-2',
        'tests.55-concept-3',
        'tests.55-concept-4',
        'tests.55-concept-5',
        'tests.55-concept-6',
        'tests.55-concept-7',
        'tests.55-concept-8',
        'tests.55-concept-9',
        'tests.55-concept-10',
        'tests.55-concept-11',
        'tests.55-concept-12',
        'tests.55-concept-13',
        'tests.55-concept-14',
    ];

    /**
     * Get the localized concepts shown during the test.
     */
    public function concepts(): array
    {
        return array_map(
            fn (string $translation): string => __($translation),
            self::CONCEPT_TRANSLATIONS
        );
    }

    /**
     * Provide answers from modern results or from the legacy result table.
     */
    public function viewData(
        Test $test,
        Student|Teacher $student,
        ?TestResult $result = null
    ): array {
        $rawResults = $result
            ? $result->results()
            : [];
        $conceptCount = count($this->concepts());
        $duration = (int) ($rawResults[0] ?? 0);

        if (count($rawResults) === $conceptCount + 1) {
            $answers = array_slice($rawResults, 1);
        } else {
            $legacyAnswers = OtherResult::query()
                ->where('userID', $student->id)
                ->where('testID', $test->id)
                ->value('result');

            $answers = $legacyAnswers !== null && $legacyAnswers !== ''
                ? explode(',', $legacyAnswers)
                : [];
        }

        $evaluation = $this->evaluate($answers);

        return [
            'concepts' => $this->concepts(),
            'answers' => $answers,
            'duration' => $duration,
            'correctAnswers' => $evaluation['answers'],
        ];
    }

    /**
     * Calculate the percentage without counting repeated concepts twice.
     */
    public function calculatePercentage(array $results): int
    {
        return $this->evaluate(
            $this->answers($results)
        )['percentage'];
    }

    /**
     * Store the normalized answers with the memorization duration.
     */
    public function store(
        Request $request,
        Test $test,
        Student|Teacher $student
    ): RedirectResponse {
        if ($request->boolean('skip')) {
            return $this->skip($request, $test, $student);
        }

        $validated = $request->validate([
            'memorization_time' => ['required', 'integer', 'min:0'],
            'field' => ['required', 'array', 'size:'.count($this->concepts())],
            'field.*' => ['nullable', 'string', 'max:40'],
        ]);

        $duration = (int) $validated['memorization_time'];
        $answers = array_map(
            fn (?string $answer): string => $this->cleanAnswer($answer ?? ''),
            $validated['field']
        );

        $test->storeResult(
            student: $student,
            fields: [$duration, ...$answers],
            timePassed: $request->integer('speed', 0),
            request: $request
        );

        return redirect()->to($test->nextUrl($student));
    }

    /**
     * Save an incomplete skipped attempt while allowing the student to move on.
     */
    private function skip(
        Request $request,
        Test $test,
        Student|Teacher $student
    ): RedirectResponse {
        return DB::transaction(function () use ($request, $test, $student) {
            TestResult::replaceCurrent([
                'studentId' => $student->id,
                'testId' => $test->id,
                'result' => (string) $request->integer('memorization_time', 0),
                'percentage' => 0,
                'completed' => false,
                'speed' => $request->integer('speed', 0),
            ]);

            $student->unsetRelation('test_results');
            $test->section->updateProgress($student);

            return redirect()->to(
                $test->nextUrl($student, showReview: false)
            );
        });
    }

    /**
     * Remove the duration prefix from modern result arrays.
     */
    private function answers(array $results): array
    {
        $conceptCount = count($this->concepts());

        return count($results) === $conceptCount + 1
            ? array_slice($results, 1)
            : $results;
    }

    /**
     * Evaluate answers and return per-field correctness and the percentage.
     */
    private function evaluate(array $answers): array
    {
        $remaining = array_values(
            array_map($this->normalize(...), $this->concepts())
        );
        $correctAnswers = [];
        $correctCount = 0;

        foreach ($answers as $index => $answer) {
            $concept = array_search(
                $this->normalize((string) $answer),
                $remaining,
                true
            );

            $correct = $concept !== false;
            $correctAnswers[$index] = $correct;

            if ($correct) {
                $correctCount++;
                unset($remaining[$concept]);
            }
        }

        $conceptCount = count($this->concepts());

        return [
            'answers' => $correctAnswers,
            'percentage' => $conceptCount > 0
                ? (int) round($correctCount / $conceptCount * 100)
                : 0,
        ];
    }

    private function cleanAnswer(string $answer): string
    {
        return trim(str_replace(',', '', $answer));
    }

    private function normalize(string $answer): string
    {
        return mb_strtolower($this->cleanAnswer($answer));
    }
}
