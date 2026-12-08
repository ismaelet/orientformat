@props(['completed', 'text' => __('Skip this activity and resume it later')])

@if (!$completed)
	<label {{ $attributes->merge() }}>
		<button
			type="submit"
			name="skip"
			value="1"
			class="hidden"
			formnovalidate
		></button>

		<p class="cursor-pointer italic">{{ $text }}</p>
	</label>
@endif
