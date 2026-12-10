@pushOnce('styles')
    <style>
        .concept-graph-exercise {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 12rem;
            gap: 2rem;
        }

        .concept-graph-exercise[data-completed='true'] {
            grid-template-columns: minmax(0, 1fr);
        }

        .concept-graph__box:has([data-correct='true']) {
            background-color: var(--color-success-500);
            border-color: var(--color-success-500);
        }

        [data-example='true'] .concept-graph__box--left:has([data-correct='true']) {
            background-color: var(--color-tertiary-300);
            border-color: var(--color-tertiary-300);
        }

        [data-example='true'] .concept-graph__box--right:has([data-correct='true']) {
            background-color: var(--color-secondary-300);
            border-color: var(--color-secondary-300);

            p {
                color: var(--color-neutral-heading);
            }
        }

        .concept-graph__box:has([data-correct='false']) {
            background-color: var(--color-error-500);
            border-color: var(--color-error-500);
        }

        .concept-graph__choice {
            position: relative;
            z-index: 2;
            padding: 0.75rem;
            border: 1px solid var(--color-tertiary-400);
            border-radius: var(--radius-md);
            background: var(--color-tertiary-100);
            cursor: grab;
        }

        .concept-graph__choice.drag-selected {
            z-index: 3;
            outline: 3px solid var(--color-primary-400);
        }

        .concept-graph__box:has(.js-field) {
            min-height: 6rem;
            border-style: dashed;
            border-color: var(--color-tertiary-400);
            background: var(--color-neutral-50);
        }

        .concept-graph__box.active .concept-graph__concept {
            color: var(--color-neutral-text);
        }

        .concept-graph__box .reset {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            color: var(--color-primary-400);
        }

        .concept-graph__box:not(.active) .reset {
            display: none;
        }

        .concept-graph__cell {
            display: grid;
        }

        .concept-graph__line {
            margin-block: 2rem;
        }

        .concept-graph__line--large {
            margin-block: 5rem;
        }

        .concept-graph__line--split {
            column-gap: 2rem;
        }

        .concept-graph__box {
            position: relative;
            z-index: 1;
            display: grid;
            align-items: center;
            width: 12rem;
            padding: 1.5rem;
            border: 3px solid transparent;
            border-radius: var(--radius-md);
            box-shadow: 0 30px 16px -20px alpha(from var(--color-tertiary-800) / 0.5);
        }

        .concept-graph__box--left {
            background-color: var(--color-tertiary-400);
        }

        .concept-graph__box--right {
            background-color: var(--color-secondary-400);
        }

        .concept-graph__box--settlements {
            background-color: var(--color-secondary-200);
            border-color: var(--color-secondary-400);
            border-style: dashed;
        }

        .concept-graph__concept {
            color: var(--color-neutral-50);
            font-size: var(--text-400);
            text-align: center;
        }

        .concept-graph__box--main .concept-graph__concept {
            font-size: var(--text-xl);
            font-weight: var(--font-weight-semibold);
            text-transform: uppercase;
        }

        .concept-graph__warning {
            display: none;
            color: var(--color-error-500);
            font-weight: var(--font-weight-bold);
            text-align: center;
        }

        @media (max-width: 1200px) {
            .concept-graph__box {
                width: 10rem;
                padding: 1rem;
            }
        }

        @media (max-width: 800px) {
            .concept-graph-exercise {
                display: none;
            }

            .concept-graph__warning {
                display: block;
            }
        }
    </style>
@endPushOnce

@pushOnce('scripts')
    @vite('resources/js/exercises/pages/skills/ricordare-avanzato/esempio.js')
@endPushOnce

<x-layouts.test :$title :$test>
    @if ($completed && (int) $test->id === 56)
        <x-test.title :$test description="" class="mt-8" />
        <div class="border-neutral-border text-neutral-text mt-4 border-t pt-4 text-lg" aria-live="polite">
            <p data-graph-description>{!! nl2br($test->description) !!}</p>
            <div data-graph-example-description hidden>
                <p>{{ __('tests.56-example-intro') }}</p>
                <ul class="list-disc pl-6">
                    <li>{{ __('tests.56-example-rule-processing') }}</li>
                    <li>{{ __('tests.56-example-rule-strategy') }}</li>
                </ul>
                <p>{{ __('tests.56-example-advice') }}</p>
            </div>
        </div>
        <x-button class="mt-6" data-show-graph-example>{{ __('tests.56-show-example') }}</x-button>
    @else
        <x-test.title :$test class="mt-8" />
    @endif

    <div class="mt-12 mb-20">
        <div class="concept-graph-exercise" data-completed="{{ $completed ? 'true' : 'false' }}">
            <div class="concept-graph">
                <div class="concept-graph__line">
                    <div id="box1" class="concept-graph__box concept-graph__box--left">
                        @include('tests.ricordare.partials.concept', ['box' => $boxes[1]])
                    </div>
                </div>

                <div class="concept-graph__line">
                    <div id="box2" class="concept-graph__box concept-graph__box--left">
                        @include('tests.ricordare.partials.concept', ['box' => $boxes[2]])
                    </div>
                </div>

                <div class="concept-graph__line">
                    <div id="box3" class="concept-graph__box concept-graph__box--left">
                        @include('tests.ricordare.partials.concept', ['box' => $boxes[3]])
                    </div>
                </div>

                <div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
                    <div class="concept-graph__cell">
                        <div id="box4" class="concept-graph__box concept-graph__box--left justify-self-center">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[4]])
                        </div>
                    </div>

                    <div class="concept-graph__cell">
                        <div id="box5" class="concept-graph__box concept-graph__box--right justify-self-center">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[5]])
                        </div>
                    </div>
                </div>

                <div class="concept-graph__line concept-graph__line--large concept-graph__line--split grid grid-cols-2">
                    <div class="concept-graph__cell">
                        <div
                            id="box6"
                            class="concept-graph__box concept-graph__box--left concept-graph__box--main justify-self-end"
                        >
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[6]])
                        </div>
                    </div>

                    <div class="concept-graph__cell grid grid-cols-2 items-center">
                        <div id="box7" class="concept-graph__box concept-graph__box--right concept-graph__box--main">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[7]])
                        </div>

                        <div class="concept-graph__cell justify-self-end">
                            <div id="box8" class="concept-graph__box concept-graph__box--right">
                                @include('tests.ricordare.partials.concept', ['box' => $boxes[8]])
                            </div>
                        </div>
                    </div>
                </div>

                <div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
                    <div class="concept-graph__cell">
                        <div id="box9" class="concept-graph__box concept-graph__box--left justify-self-center">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[9]])
                        </div>
                    </div>

                    <div class="concept-graph__cell">
                        <div
                            id="box10"
                            class="concept-graph__box concept-graph__box--right concept-graph__box--settlements justify-self-center"
                        >
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[10]])
                        </div>
                    </div>
                </div>

                <div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
                    <div class="concept-graph__cell">
                        <div id="box11" class="concept-graph__box concept-graph__box--left">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[11]])
                        </div>
                    </div>

                    <div class="concept-graph__cell justify-self-end">
                        <div id="box12" class="concept-graph__box concept-graph__box--right">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[12]])
                        </div>
                    </div>
                </div>

                <div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
                    <div class="concept-graph__cell">
                        <div id="box13" class="concept-graph__box concept-graph__box--left">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[13]])
                        </div>
                    </div>

                    <div class="concept-graph__cell justify-self-end">
                        <div id="box14" class="concept-graph__box concept-graph__box--right">
                            @include('tests.ricordare.partials.concept', ['box' => $boxes[14]])
                        </div>
                    </div>
                </div>
            </div>

            @if (! $completed)
                <div class="concept-graph__choices sticky top-8 z-10 grid gap-3 self-start">
                    @foreach ([12, 4, 11, 3, 1, 5, 0, 10, 7, 9] as $index)
                        <button
                            type="button"
                            id="concept-{{ $index }}"
                            data-id="{{ $index + 1 }}"
                            class="concept-graph__choice"
                        >
                            <p>{{ $orderedConcepts[$index] }}</p>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <p class="concept-graph__warning">{{ __('tests.56-mobile-warning') }}</p>

        <div class="mt-10 grid justify-items-center gap-4">
            <x-test.button :$test :progressive="! $completed" class="w-full" />

            <x-test.redo :$test :$completed />
        </div>
    </div>
</x-layouts.test>
