<?php

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class);

it('has minio disk configured in filesystems', function () {
    $config = config('filesystems.disks.minio');

    expect($config)->not->toBeNull();
    expect($config['driver'])->toBe('s3');
    expect($config['use_path_style_endpoint'])->toBeTrue();
    expect($config['throw'])->toBeTrue();
});

it('minio disk uses correct environment variables', function () {
    $config = config('filesystems.disks.minio');

    expect($config)->toHaveKeys([
        'driver',
        'key',
        'secret',
        'region',
        'bucket',
        'url',
        'endpoint',
        'use_path_style_endpoint',
    ]);
});

it('minio disk defaults region to us-east-1', function () {
    $config = config('filesystems.disks.minio');

    expect($config['region'])->toBe('us-east-1');
});

it('minio disk defaults bucket to documents', function () {
    $config = config('filesystems.disks.minio');

    expect($config['bucket'])->toBe('documents');
});

it('minio disk defaults endpoint to localhost:9000', function () {
    $config = config('filesystems.disks.minio');

    expect($config['endpoint'])->toBe('http://localhost:9000');
});

it('can instantiate minio storage disk', function () {
    // This verifies the disk can be resolved without throwing
    // (actual S3 operations require a running MinIO server)
    $disk = Storage::disk('minio');

    expect($disk)->toBeInstanceOf(\Illuminate\Filesystem\FilesystemAdapter::class);
});
