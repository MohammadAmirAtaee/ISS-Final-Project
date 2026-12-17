<?php

use App\Livewire\Admin\Transactions\ExpenseList;
use App\Livewire\Admin\Transactions\IncomeList;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('creates edits and deletes a monthly expense report with database line items', function () {
    Livewire::test(ExpenseList::class)
        ->set('month', '1405/07')
        ->set('rentAmount', '9500')
        ->set('electricity', '1800')
        ->set('description', 'test report')
        ->call('save')
        ->assertHasNoErrors();

    $report = DB::table('expense_reports')->whereNotNull('id')->first();
    expect($report)->not->toBeNull()
        ->and((float) DB::table('expense_items')->where('expense_report_id', $report->id)->where('category', 'rent')->value('amount'))->toBe(9500.0);

    Livewire::test(ExpenseList::class)
        ->call('openEditModal', $report->id)
        ->set('rentAmount', '10000')
        ->call('save')
        ->assertHasNoErrors();
    expect((float) DB::table('expense_items')->where('expense_report_id', $report->id)->where('category', 'rent')->value('amount'))->toBe(10000.0);

    Livewire::test(ExpenseList::class)->call('delete', $report->id);
    expect(DB::table('expense_reports')->where('id', $report->id)->exists())->toBeFalse();
});

it('creates edits and deletes income entries through the database', function () {
    Livewire::test(IncomeList::class)
        ->set('incomeDate', '1405/07/01')
        ->set('amount', '12500')
        ->set('for', 'commission')
        ->set('description', 'sample')
        ->call('save')
        ->assertHasNoErrors();

    $income = DB::table('income_entries')->first();
    expect($income)->not->toBeNull()
        ->and((float) $income->amount)->toBe(12500.0);

    Livewire::test(IncomeList::class)
        ->call('openEditModal', $income->id)
        ->set('amount', '13000')
        ->call('save')
        ->assertHasNoErrors();
    expect((float) DB::table('income_entries')->where('id', $income->id)->value('amount'))->toBe(13000.0);

    Livewire::test(IncomeList::class)->call('delete', $income->id);
    expect(DB::table('income_entries')->where('id', $income->id)->exists())->toBeFalse();
});
