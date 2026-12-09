<?php

test('mail config uses the mailers layout and not the legacy driver key', function () {
    // When mail.driver is set, Laravel ignores mail.mailers and uses the legacy layout.
    expect(config('mail.driver'))->toBeNull();
    expect(config('mail.mailers'))->toHaveKeys(['smtp', 'sendmail', 'mail', 'log', 'array']);
});

test('mail default falls back to MAIL_DRIVER when MAIL_MAILER is not set', function () {
    $mailer = getenv('MAIL_MAILER');
    putenv('MAIL_MAILER');
    putenv('MAIL_DRIVER=log');
    unset($_ENV['MAIL_MAILER'], $_SERVER['MAIL_MAILER'], $_ENV['MAIL_DRIVER'], $_SERVER['MAIL_DRIVER']);

    $config = require base_path('config/mail.php');

    putenv('MAIL_DRIVER');
    if ($mailer !== false) {
        putenv("MAIL_MAILER={$mailer}");
    }

    expect($config['default'])->toBe('log');
});

test('MAIL_MAILER takes precedence over MAIL_DRIVER', function () {
    putenv('MAIL_MAILER=array');
    putenv('MAIL_DRIVER=log');
    unset($_ENV['MAIL_MAILER'], $_SERVER['MAIL_MAILER'], $_ENV['MAIL_DRIVER'], $_SERVER['MAIL_DRIVER']);

    $config = require base_path('config/mail.php');

    putenv('MAIL_MAILER');
    putenv('MAIL_DRIVER');

    expect($config['default'])->toBe('array');
});

test('smtp mailer reads the legacy MAIL_* variables', function () {
    putenv('MAIL_HOST=smtp.example.test');
    putenv('MAIL_PORT=2525');
    putenv('MAIL_USERNAME=user');
    putenv('MAIL_PASSWORD=secret');
    putenv('MAIL_ENCRYPTION=ssl');
    foreach (['MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION'] as $key) {
        unset($_ENV[$key], $_SERVER[$key]);
    }

    $smtp = (require base_path('config/mail.php'))['mailers']['smtp'];

    foreach (['MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION'] as $key) {
        putenv($key);
    }

    expect($smtp)->toMatchArray([
        'transport' => 'smtp',
        'host' => 'smtp.example.test',
        'port' => '2525',
        'username' => 'user',
        'password' => 'secret',
        'encryption' => 'ssl',
    ]);
});

test('the legacy mail driver maps to the sendmail transport', function () {
    expect(config('mail.mailers.mail.transport'))->toBe('sendmail');
});
