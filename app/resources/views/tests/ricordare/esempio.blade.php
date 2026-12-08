@php
	$orderedConcepts = [
		__('tests.55-concept-9'),
		__('tests.55-concept-5'),
		__('tests.55-concept-10'),
		__('tests.55-concept-4'),
		__('tests.55-concept-1'),
		__('tests.55-concept-7'),
		__('tests.55-concept-12'),
		__('tests.55-concept-13'),
		__('tests.55-concept-8'),
		__('tests.55-concept-14'),
		__('tests.55-concept-11'),
		__('tests.55-concept-3'),
		__('tests.55-concept-2'),
		__('tests.55-concept-6'),
	];
@endphp

@pushOnce('styles')
	<style>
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
			column-gap: 4rem;
		}

		.concept-graph__box {
			position: relative;
			z-index: 1;
			display: grid;
			align-items: center;
			width: 15rem;
			padding: 1.5rem;
			border: 3px solid transparent;
			box-shadow: 0 30px 16px -20px var(--color-tertiary-800);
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
			.concept-graph {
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

<x-layouts.test
	:$title
	:$test
>
	<x-test.title
		:$test
		class="mt-8"
	/>

	<div class="mb-20 mt-12">
		<div class="concept-graph">
			<div class="concept-graph__line">
				<div
					id="box1"
					class="concept-graph__box concept-graph__box--left"
				>
					<p class="concept-graph__concept">{{ $orderedConcepts[0] }}</p>
				</div>
			</div>

			<div class="concept-graph__line">
				<div
					id="box2"
					class="concept-graph__box concept-graph__box--left"
				>
					<p class="concept-graph__concept">{{ $orderedConcepts[1] }}</p>
				</div>
			</div>

			<div class="concept-graph__line">
				<div
					id="box3"
					class="concept-graph__box concept-graph__box--left"
				>
					<p class="concept-graph__concept">{{ $orderedConcepts[2] }}</p>
				</div>
			</div>

			<div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
				<div class="concept-graph__cell">
					<div
						id="box4"
						class="concept-graph__box concept-graph__box--left justify-self-center"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[3] }}</p>
					</div>
				</div>

				<div class="concept-graph__cell">
					<div
						id="box5"
						class="concept-graph__box concept-graph__box--right justify-self-center"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[4] }}</p>
					</div>
				</div>
			</div>

			<div class="concept-graph__line concept-graph__line--large concept-graph__line--split grid grid-cols-2">
				<div class="concept-graph__cell">
					<div
						id="box6"
						class="concept-graph__box concept-graph__box--left concept-graph__box--main justify-self-end"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[5] }}</p>
					</div>
				</div>

				<div class="concept-graph__cell grid grid-cols-2 items-center">
					<div
						id="box7"
						class="concept-graph__box concept-graph__box--right concept-graph__box--main"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[6] }}</p>
					</div>

					<div class="concept-graph__cell justify-self-end">
						<div
							id="box8"
							class="concept-graph__box concept-graph__box--right"
						>
							<p class="concept-graph__concept">{{ $orderedConcepts[7] }}</p>
						</div>
					</div>
				</div>
			</div>

			<div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
				<div class="concept-graph__cell">
					<div
						id="box9"
						class="concept-graph__box concept-graph__box--left justify-self-center"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[8] }}</p>
					</div>
				</div>

				<div class="concept-graph__cell">
					<div
						id="box10"
						class="concept-graph__box concept-graph__box--right concept-graph__box--settlements justify-self-center"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[9] }}</p>
					</div>
				</div>
			</div>

			<div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
				<div class="concept-graph__cell">
					<div
						id="box11"
						class="concept-graph__box concept-graph__box--left"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[10] }}</p>
					</div>
				</div>

				<div class="concept-graph__cell justify-self-end">
					<div
						id="box12"
						class="concept-graph__box concept-graph__box--right"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[11] }}</p>
					</div>
				</div>
			</div>

			<div class="concept-graph__line concept-graph__line--split grid grid-cols-2">
				<div class="concept-graph__cell">
					<div
						id="box13"
						class="concept-graph__box concept-graph__box--left"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[12] }}</p>
					</div>
				</div>

				<div class="concept-graph__cell justify-self-end">
					<div
						id="box14"
						class="concept-graph__box concept-graph__box--right"
					>
						<p class="concept-graph__concept">{{ $orderedConcepts[13] }}</p>
					</div>
				</div>
			</div>
		</div>

		<p class="concept-graph__warning">
			{{ __('tests.56-mobile-warning') }}
		</p>

		<div class="mt-10 grid justify-items-center gap-4">
			<x-test.button
				:$test
				class="w-full"
			/>

			<x-test.redo
				:$test
				:$completed
			/>
		</div>
	</div>
</x-layouts.test>
