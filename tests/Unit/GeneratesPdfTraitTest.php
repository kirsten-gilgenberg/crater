<?php

use Crater\Models\Invoice;
use Illuminate\Support\Facades\Artisan;

beforeEach(function () {
    Artisan::call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);
    Artisan::call('db:seed', ['--class' => 'DemoSeeder', '--force' => true]);
});

test('getGeneratedPDFOrStream returns raw pdf bytes from dompdf', function () {
    $invoice = Invoice::factory()->hasItems(2)->create();

    $response = $invoice->getGeneratedPDFOrStream('invoice');

    expect($response->getStatusCode())->toBe(200);
    expect($response->headers->get('Content-Type'))->toBe('application/pdf');
    expect($response->getContent())->toStartWith('%PDF-');
});
