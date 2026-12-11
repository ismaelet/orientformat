<?php

use App\Helpers\Tests\ScrivereMappaHelper;
use App\Models\Activities\Section;
use App\Models\Activities\Test;
use Tests\TestCase;

uses(TestCase::class);

test('scrivere map resolves its helper for standard and legacy sections', function (bool $isStandard): void {
    $section = new Section(['slug' => 'scrivere']);
    $section->isStandard = $isStandard;

    $test = new Test(['slug' => 'mappa']);
    $test->setRelation('section', $section);

    $helper = $test->helper();

    expect($helper)->toBeInstanceOf(ScrivereMappaHelper::class)
        ->and($helper->getTypes())->toHaveCount(16);
})->with([
    'standard section' => true,
    'legacy section' => false,
]);
