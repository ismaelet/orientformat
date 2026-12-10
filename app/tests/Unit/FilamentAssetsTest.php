<?php

use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

uses(TestCase::class);

test('Filament publishes versioned scripts at their rendered production URLs', function (): void {
    $originalPublicPath = public_path();
    $temporaryPublicPath = sys_get_temp_dir().'/orientformat-filament-'.Str::uuid();
    app()->usePublicPath($temporaryPublicPath);
    URL::forceRootUrl('https://example.test/orientamento');
    URL::forceScheme('https');

    try {
        Artisan::call('filament:assets');

        expect(FilamentAsset::getScripts())->not->toBeEmpty();

        foreach (FilamentAsset::getScripts() as $script) {
            if ($script->isRemote()) {
                continue;
            }

            $urlPath = parse_url($script->getSrc(), PHP_URL_PATH);

            expect($urlPath)->toMatch('~^/orientamento/vendor/filament/[a-f0-9]{16}/js/~')
                ->and(is_file($temporaryPublicPath.substr($urlPath, strlen('/orientamento'))))->toBeTrue()
                ->and(hash_file('sha256', $script->getPublicPath()))
                ->toBe(hash_file('sha256', $script->getPath()));
        }
    } finally {
        app()->usePublicPath($originalPublicPath);
        File::deleteDirectory($temporaryPublicPath);
    }
});
