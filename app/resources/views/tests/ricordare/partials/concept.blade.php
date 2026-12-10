@if ($completed && ! $box['fixed'])
    <p @if ((int) $test->id === 56) data-example-text="{{ $box['exampleText'] }}" @endif class="concept-graph__concept" data-correct="{{ $box['correct'] ? 'true' : 'false' }}">
        {{ $box['text'] }}
        <span class="sr-only">{{ $box['correct'] ? __('tests.56-correct') : __('tests.56-incorrect') }}</span>
    </p>
@else
    <p class="concept-graph__concept">{{ $box['text'] }}</p>
@endif
@if (! $completed && ! $box['fixed'])
    <input type="hidden" class="js-field" name="field[]" value="" />
    <button type="button" class="reset" aria-label="{{ __('Reset') }}"><x-icon-close class="size-3" /></button>
@endif
