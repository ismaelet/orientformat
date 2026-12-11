<?php

use Legacy\LogicManager\TestLogic;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    TestLogic::$parameterCount = null;
    TestLogic::$legacyTestSubmitFunction = null;
    $_POST = [];
});

test('direct speech choices are scored from the persisted field array', function (): void {
    require base_path('legacy/pages/logic/skills/scrivere-avanzato/discorso-diretto-multipla.php');

    request()->attributes->set('legacy.data', compact('correctAnswers'));
    $_POST['field'] = [3, 2, 3, 2];

    expect(TestLogic::runTestSubmitFunction())->toBe(100.0);
});

test('direct speech scoring tolerates a missing submitted choice', function (): void {
    require base_path('legacy/pages/logic/skills/scrivere-avanzato/discorso-diretto-multipla.php');

    request()->attributes->set('legacy.data', compact('correctAnswers'));
    $_POST['field'] = [3];

    expect(TestLogic::runTestSubmitFunction())->toBe(25.0);
});
