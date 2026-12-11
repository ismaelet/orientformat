<?php

use App\Helpers\Tests\ScrivereMappaHelper;
use App\Helpers\Tests\ScrivereSemplificatoMappaHelper;
use App\Models\Activities\Section;
use App\Models\Activities\Test;
use Tests\TestCase;

uses(TestCase::class);

test('scrivere map resolves its helper for standard and legacy sections', function (string $slug, bool $isStandard): void {
    $section = new Section(['slug' => $slug]);
    $section->isStandard = $isStandard;

    $test = new Test(['slug' => 'mappa']);
    $test->setRelation('section', $section);

    $helper = $test->helper();

    expect($helper)->toBeInstanceOf(ScrivereSemplificatoMappaHelper::class)
        ->and($helper->getTypes())->toBe((new ScrivereMappaHelper)->getTypes())
        ->toHaveCount(16);
})->with([
    'base writing' => 'scrivere',
    'simplified writing' => 'scrivere-semplificato',
    'expert writing' => 'scrivere-esperto',
])->with([
    'standard section' => true,
    'legacy section' => false,
]);
