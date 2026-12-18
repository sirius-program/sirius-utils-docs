<?php

use Illuminate\Support\Facades\File;
use Sirius\Utils\SiriusServiceProvider;
use Symfony\Component\Process\Process;

test('Laravel discovers the linked Sirius Utils package and its resources', function (): void {
    $source = base_path('../sirius-utils/src/SiriusServiceProvider.php');

    expect(realpath((new ReflectionClass(SiriusServiceProvider::class))->getFileName()))
        ->toBe(realpath($source))
        ->and(app()->getProvider(SiriusServiceProvider::class))->toBeInstanceOf(SiriusServiceProvider::class)
        ->and(config('sirius-utils.country_code'))->toBe(env('SIRIUS_UTILS_COUNTRY_CODE', 'ID'))
        ->and(trans('sirius-utils::messages.invalid_input', [], 'en'))->toBe('Invalid input.');
});

test('the package configuration survives Laravel configuration caching', function (): void {
    $path = storage_path('framework/testing/sirius-' . bin2hex(random_bytes(8)) . '.php');
    File::ensureDirectoryExists(dirname($path));
    $process = new Process([PHP_BINARY, 'artisan', 'config:cache'], base_path(), [
        'APP_CONFIG_CACHE'          => 'storage/framework/testing/' . basename($path),
        'SIRIUS_UTILS_COUNTRY_CODE' => 'SG',
    ]);

    try {
        $process->mustRun();
        $cached = require $path;
        expect($cached['sirius-utils']['country_code'])->toBe('SG')
            ->and($cached['sirius-utils']['macros'])->toBeFalse();
    } finally {
        File::delete($path);
    }
});
