<?php

use Illuminate\Support\Facades\DB;

test('the migration selects example tests in remembering sections', function (): void {
    DB::table('sections')->where('id', 9)->update([
        'slug' => 'ricordare',
    ]);
    DB::table('sections')->where('id', 10)->update([
        'slug' => 'ricordare-avanzato',
    ]);
    DB::table('tests')->where('id', 56)->update([
        'sectionId' => 9,
        'slug' => 'esempio',
        'template' => 'test',
    ]);
    DB::table('tests')->where('id', 55)->update([
        'sectionId' => 10,
        'slug' => 'esempio',
        'template' => 'test',
    ]);
    DB::table('tests')->where('id', 54)->update([
        'sectionId' => 10,
        'slug' => 'concetti',
        'template' => 'test',
    ]);

    $migration = require database_path(
        'migrations/2026_12_08_211500_migrate_esempio_tests_to_blade.php'
    );

    $migration->up();

    expect(DB::table('tests')->whereIn('id', [55, 56])->pluck('template')->unique()->all())->toBe(['blade'])
        ->and(DB::table('tests')->where('id', 54)->value('template'))->toBe('test');

    $migration->down();

    expect(DB::table('tests')->whereIn('id', [55, 56])->pluck('template')->unique()->all())->toBe(['test']);
});
