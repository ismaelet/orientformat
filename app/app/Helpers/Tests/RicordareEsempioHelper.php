<?php

namespace App\Helpers\Tests;

use App\Interfaces\TestHelperInterface;
use App\Models\Activities\Test;
use App\Models\Results\User\TestResult;
use App\Models\User\Student;
use App\Models\User\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RicordareEsempioHelper implements TestHelperInterface
{
    private const array CONCEPTS = [9, 5, 10, 4, 1, 7, 12, 13, 8, 14, 11, 3, 2, 6];

    private const array FIXED_BOXES = [3, 7, 9, 14];

    public function answerBoxes(): array
    {
        return array_values(array_diff(range(1, count(self::CONCEPTS)), self::FIXED_BOXES));
    }

    public function viewData(Test $test, Student|Teacher $student, ?TestResult $result = null): array
    {
        $completed = (bool) $result?->completed;
        $answers = $result?->results() ?? [];
        $concepts = array_map(fn (int $id): string => __('tests.55-concept-'.$id), self::CONCEPTS);
        $boxes = [];
        $answerIndex = 0;

        foreach ($concepts as $index => $concept) {
            $id = $index + 1;
            $fixed = in_array($id, self::FIXED_BOXES, true);
            $answer = $fixed ? $id : (int) ($answers[$answerIndex++] ?? 0);
            $boxes[$id] = [
                'fixed' => $fixed,
                'exampleText' => $concept,
                'text' => $fixed ? $concept : ($completed ? ($concepts[$answer - 1] ?? __('tests.56-no-answer')) : ''),
                'correct' => $this->isCorrect($id, $answer),
            ];
        }

        return ['orderedConcepts' => $concepts, 'boxes' => $boxes];
    }

    public function calculatePercentage(array $results): int
    {
        $correct = 0;
        foreach ($this->answerBoxes() as $index => $id) {
            if ($this->isCorrect($id, (int) ($results[$index] ?? 0))) {
                $correct++;
            }
        }

        return (int) round($correct / count($this->answerBoxes()) * 100);
    }

    private function isCorrect(int $boxId, int $answer): bool
    {
        $accepted = match ($boxId) {
            1, 2 => [1, 2], // Minerali and idrologia.
            11, 13 => [11, 13], // Fauna and flora.
            default => [$boxId],
        };

        return in_array($answer, $accepted, true);
    }

    public function store(Request $request, Test $test, Student|Teacher $student): RedirectResponse
    {
        if ($student->hasCompletedTest($test)) {
            return redirect()->to($test->nextUrl($student));
        }

        $validated = $request->validate([
            'field' => ['required', 'array', 'size:'.count($this->answerBoxes())],
            'field.*' => ['required', 'integer', 'distinct', Rule::in($this->answerBoxes())],
        ]);

        $test->storeResult(
            student: $student,
            fields: array_values($validated['field']),
            timePassed: $request->integer('speed', 0),
            request: $request,
        );

        return redirect()->to($test->url());
    }
}
