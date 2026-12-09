@pushOnce('styles')
    <style>
        #concept-test [hidden] {
            display: none !important;
        }

        #concept-test .concept {
            opacity: 0;
            transform: translateY(2rem);
            transition:
                opacity 0.5s,
                transform 0.5s;
            transition-delay: var(--delay);
        }

        #concept-test .concept-list.is-visible .concept {
            opacity: 1;
            transform: none;
        }

        #concept-test .concept-answer {
            background-color: var(--color-background-500);
        }

        #concept-test .concept-answer.correct {
            background-color: var(--color-green-100);
            outline-color: alpha(from var(--color-green-600) / 50%);
            color: var(--color-green-600);
        }

        #concept-test .concept-answer.incorrect {
            background-color: var(--color-red-100);
            outline-color: alpha(from var(--color-red-600) / 50%);
            color: var(--color-red-600);
        }
    </style>
@endPushOnce

@pushOnce('scripts')
    <script defer>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.getElementById('concept-test');

            if (!root) return;

            const startPanel = root.querySelector('[data-start-panel]');
            const conceptPanel = root.querySelector('[data-concept-panel]');
            const answerPanel = root.querySelector('[data-answer-panel]');
            const conceptList = root.querySelector('[data-concept-list]');
            const timeField = root.querySelector('[name="memorization_time"]');
            let startedAt;

            root.querySelector('[data-start]')?.addEventListener('click', () => {
                startedAt = performance.now();
                startPanel.hidden = true;
                conceptPanel.hidden = false;

                requestAnimationFrame(() => {
                    conceptList.classList.add('is-visible');
                });
            });

            root.querySelector('[data-stop]')?.addEventListener('click', () => {
                timeField.value = Math.round((performance.now() - startedAt) / 1000);
                conceptPanel.hidden = true;
                answerPanel.hidden = false;
                answerPanel.querySelector('input')?.focus();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
@endPushOnce

<x-layouts.test :$title :$test>
    <x-test.title :$test class="mt-8" />

    <div id="concept-test" class="mt-12 mb-20">
        <input type="hidden" name="memorization_time" value="{{ $duration }}" />

        @if (! $completed)
            <div data-start-panel class="py-8 text-center">
                <x-button type="button" data-start> {{ __('Start') }} </x-button>
            </div>

            <div data-concept-panel hidden>
                <div data-concept-list class="concept-list grid justify-items-center gap-2 py-8 text-center">
                    @foreach ($concepts as $index => $concept)
                        <p class="concept text-600 font-bold" style="--delay: {{ $index / 10 }}s">
                            {{ ucfirst($concept) }}
                        </p>
                    @endforeach
                </div>

                <div class="text-center">
                    <x-button type="button" variant="secondary" data-stop> {{ __('Stop') }} </x-button>
                </div>
            </div>
        @endif

        <div data-answer-panel @if (! $completed) hidden @endif>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ($concepts as $index => $concept)
                    @php
                        $answer = $answers[$index] ?? '';
                        $isCorrect = $correctAnswers[$index] ?? false;
                    @endphp

                    <label class="grid grid-cols-[auto_1fr] items-center gap-3">
                        <span class="text-lg font-bold">{{ $index + 1 }}.</span>
                        <x-input
                            name="field[]"
                            :value="$answer"
                            maxlength="40"
                            :readonly="$completed"
                            :disabled="$completed"
                            @class([
                                'concept-answer js-field',
                                'correct' => $completed && $isCorrect,
                                'incorrect' => $completed && ! $isCorrect,
                            ])
                        />
                    </label>
                @endforeach
            </div>

            @if ($completed)
                <p class="mt-8 text-center text-xl">
                    {!!
                        __('tests.55-result', [
                            'percentage' => $percentage,
                            'time' => gmdate('i:s', $duration),
                        ])
                    !!}
                </p>
            @endif

            <div class="mt-10 grid justify-items-center gap-4">
                <x-test.button :$test class="w-full" />

                @if (! $completed)
                    <button type="submit" name="skip" value="1" formnovalidate class="italic">
                        {{ __('Skip this activity and resume it later') }}
                    </button>
                @endif

                <x-test.redo :$test :$completed />
            </div>
        </div>
    </div>
</x-layouts.test>
