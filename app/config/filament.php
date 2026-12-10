<?php

return [
    // Publishing and rendering use the same dependency-specific directory, so
    // browsers cannot reuse scripts cached before a dependency update.
    'assets_path' => 'vendor/filament/'.substr(hash_file('sha256', base_path('composer.lock')), 0, 16),
];
