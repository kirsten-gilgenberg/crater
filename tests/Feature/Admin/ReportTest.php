<?php

use Crater\Models\Company;
use Crater\Models\Expense;
use Crater\Models\User;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\get;

beforeEach(function () {
    Artisan::call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);
    Artisan::call('db:seed', ['--class' => 'DemoSeeder', '--force' => true]);

    $user = User::find(1);
    $this->company = $user->companies()->first();
    $this->withHeaders([
        'company' => $this->company->id,
    ]);
    Sanctum::actingAs(
        $user,
        ['*']
    );
});

$reports = [
    'sales/customers',
    'sales/items',
    'expenses',
    'tax-summary',
    'profit-loss',
];

test('report returns a pdf for the user company', function ($report) {
    $response = get("reports/{$report}/{$this->company->unique_hash}?from_date=2020-01-01&to_date=2030-01-01");

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
})->with($reports);

test('report returns 404 when the company hash is unknown', function ($report) {
    get("reports/{$report}/unknown-hash?from_date=2020-01-01&to_date=2030-01-01")->assertNotFound();
})->with($reports);

test('report is forbidden for a company the user does not belong to', function ($report) {
    $otherCompany = Company::factory()->create();

    get("reports/{$report}/{$otherCompany->unique_hash}?from_date=2020-01-01&to_date=2030-01-01")->assertForbidden();
})->with($reports);

test('expense receipt is forbidden for a company the user does not belong to', function () {
    $otherCompany = Company::factory()->create();
    $expense = Expense::factory()->create(['company_id' => $otherCompany->id]);

    get("reports/expenses/{$expense->id}/receipt")->assertForbidden();
    get("reports/expenses/{$expense->id}/download-receipt")->assertForbidden();
});
