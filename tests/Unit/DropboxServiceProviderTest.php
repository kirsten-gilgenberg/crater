<?php

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

test('dropbox storage driver is registered and builds a filesystem adapter', function () {
    $disk = Storage::build([
        'driver' => 'dropbox',
        'token' => 'test-token',
        'root' => 'crater',
    ]);

    expect($disk)->toBeInstanceOf(FilesystemAdapter::class);
});
