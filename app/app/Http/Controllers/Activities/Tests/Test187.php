<?php

namespace App\Http\Controllers\Activities\Tests;

use App\Http\Controllers\Activities\TestNextController;
use System\Traits\Singleton;

class Test187 extends TestNextController
{
    use Singleton;

    protected $retryEnabled = true;

    protected $buttonIsProgressive = true;

    protected $arguments = [];

    protected function init()
    {
        $this->view();

        return $this;
    }

    protected function logic()
    {
        $text = $this->arguments['text'] ?? __('tests.149-text');
        $markers = $this->arguments['markers'] ?? [
            ['label' => __('tests.149-label-1')],
            ['label' => __('tests.149-label-2')],
            ['label' => __('tests.149-label-3')],
            ['label' => __('tests.149-label-4')],
        ];

        foreach ($markers as $key => &$marker) {
            $marker['count'] = substr_count($text, ' marker'.$key);
        }
        unset($marker);

        $this->parameters['markers'] = $markers;
        $this->parameters['processedText'] = $this->processText($text);
        $this->resultCount = substr_count($text, ':: marker');
    }

    protected function template()
    {
        ob_start();
        ?>

		<div class="grid" data-spacing="800">
			<div class="grid" data-spacing="700">
				<?php if (legacy_test()->completed) { ?>
					<p class="txt-15rem fa-center"><?= __('tests.149-result', ['percentage' => legacy_test()->percentage]) ?></p>
				<?php } ?>

				<h2 class="section-title fa-center"><?= __('Text') ?></h2>
				<p id="text" class="txt-11rem" data-selecting="">
					<?= $this->parameters['processedText'] ?>
				</p>

				<?php if (! legacy_test()->completed && ! isSupervisor()) { ?>
					<div class="test__text-selectors flex center-content" data-columns="15rem" data-spacing="400">
						<?php foreach ($this->parameters['markers'] as $markerKey => $marker) { ?>
							<div class="test-selector clickable js-start-selecting" data-text-type="marker<?= $markerKey ?>" data-count="<?= $marker['count'] ?>">
								<p><?= $marker['label'] ?></p>
							</div>
						<?php } ?>
					</div>
				<?php } ?>
			</div>

			<?php if (! legacy_test()->completed) { ?>
				<label>
					<p class="txt-c3 clickable inlb"><?= __('tests.149-skip') ?></p>
					<button type="submit" name="review" class="hidden"></button>
				</label>
			<?php } ?>
		</div>

		<?php return ob_get_clean();
    }

    protected function scripts()
    {
        ob_start();
        ?>

		<script defer>
			document.addEventListener('DOMContentLoaded', () => {
				const text = document.querySelector('#text');
				const selector = '.js-start-selecting';

				document.querySelectorAll(selector).forEach((button) => {
					button.addEventListener('click', () => {
						if (!button.classList.contains('disabled')) {
							text.dataset.selecting = button.dataset.textType;
						}
					});
				});

				document.querySelectorAll('.js-selectable').forEach((item) => {
					item.addEventListener('click', () => {
						const type = text.dataset.selecting;
						const button = document.querySelector(`${selector}[data-text-type="${type}"]`);

						if (type && item.dataset.textType === type && !item.classList.contains('active')) {
							item.classList.add('active');
							item.querySelector('input').checked = true;
							item.querySelector('input').dispatchEvent(changeEvent);
							button.dataset.count--;

							if (Number(button.dataset.count) === 0) {
								button.classList.add('disabled');
							}
						}
					});
				});

				text.addEventListener('click', () => {
					text.dataset.selecting = '';
				});
			});
		</script>

		<?php return ob_get_clean();
    }

    protected function style()
    {
        ob_start();
        ?>

		<style>
			#text {
				width: fit-content;
				margin-inline: auto;
				line-height: 2;
				font-size: var(--fs-400);
			}

			.selectable.active {
				color: #000;
				background-color: var(--_type-color);
			}

			[data-text-type='marker0'] { --_type-color: #a189f6; }
			[data-text-type='marker1'] { --_type-color: #6bb1f9; }
			[data-text-type='marker2'] { --_type-color: #ffcf3b; }
			[data-text-type='marker3'] { --_type-color: #6dcf25; }
			[data-text-type='marker4'] { --_type-color: #f689d3; }
			[data-text-type='marker5'] { --_type-color: #fa5555; }

			.test-selector {
				display: grid;
				align-items: center;
				padding: 1rem;
				min-height: 6rem;
				border-radius: var(--border-radius-400);
				background-color: var(--_type-color);
				text-align: center;
			}

			.test-selector.disabled,
			.test-selector[data-count="0"] {
				background-color: #ccc;
			}

			.test-selector p {
				font-size: 1.2rem;
				line-height: 1.2;
			}
		</style>

		<?php return ob_get_clean();
    }

    protected function additionalStyle()
    {
        ob_start();
        ?>

		<style>
			#text {
				font-size: var(--fs-400);
				text-align: justify;
			}
		</style>

		<?php return ob_get_clean();
    }

    public function calcResult(array $results = [], ?int $count = null)
    {
        return percent(count($results), $count);
    }

    private function processText(string $text): string
    {
        $partId = 0;
        $processedText = $text;
        $completedResults = legacy_test()->completed
            ? legacy_test()->rawResults
            : [];

        while (strpos($processedText, '{!') !== false) {
            $partId++;
            $previousText = explode('{! ', $processedText, 2)[0];
            $activePart = explode(' !}', explode('{! ', $processedText, 2)[1])[0];
            $followingText = explode(' !}', $processedText, 2)[1];
            [$activeText, $marker] = explode(' :: ', $activePart, 2);
            $active = in_array((string) $partId, $completedResults, true);

            $activePart = '<span class="selectable js-selectable '.($active ? 'active' : '').'" data-text-type="'.$marker.'">'.
                '<input type="checkbox" class="hidden js-field" name="field[]" value="'.$partId.'" '.($active ? 'checked' : '').'>'.
                $activeText.
                '</span>';

            $processedText = $previousText.$activePart.$followingText;
        }

        return $processedText;
    }
}
