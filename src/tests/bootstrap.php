<?php

/*
 * PHPUnit bootstrap: points the test run at DB_TEST_DATABASE.
 *
 * phpunit.xml cannot do this: PHPUnit does not interpolate variables in <env>,
 * and Laravel reads $_SERVER first, which <env> (even with force) does not change.
 */

require __DIR__.'/../vendor/autoload.php';

$abort = static function (string $reason): never {
    fwrite(STDERR, "Tests aborted: {$reason}".PHP_EOL);
    exit(1);
};

// A cached config ignores environment variables, so the override below would have no effect.
if (is_file(__DIR__.'/../bootstrap/cache/config.php')) {
    $abort('configuration is cached. Run "php artisan config:clear" first.');
}

$testDatabase = (string) getenv('DB_TEST_DATABASE');

if ($testDatabase === '') {
    $abort('DB_TEST_DATABASE is not set.');
}

// Isolated test processes run this file again and inherit the values set below.
$alreadyApplied = getenv('TEST_DATABASE_APPLIED') === $testDatabase;

if (! $alreadyApplied && $testDatabase === getenv('DB_DATABASE')) {
    $abort('DB_TEST_DATABASE must differ from DB_DATABASE.');
}

// DB_URL is cleared because, when set, it takes precedence over DB_DATABASE.
$overrides = ['DB_DATABASE' => $testDatabase, 'DB_URL' => '', 'TEST_DATABASE_APPLIED' => $testDatabase];

foreach ($overrides as $name => $value) {
    putenv("{$name}={$value}");
    $_ENV[$name] = $_SERVER[$name] = $value;
}
