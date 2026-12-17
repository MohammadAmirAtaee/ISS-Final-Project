<?php

namespace App\Livewire\Admin\Statistics;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('آمار | راهنمای معاملات عروج')]
class StatisticsOverview extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    #[Url(history: true)]
    public string $type = 'all';

    public function resetFilters(): void
    {
        $this->type = 'all';
    }

    public function render(): View
    {
        $category = ['house' => 'خانه', 'block' => 'بلاک', 'apartment' => 'آپارتمان', 'shop' => 'دکان'][$this->type] ?? $this->type;
        $base = DB::table('transactions')->join('transaction_property_snapshots as s', 's.transaction_id', '=', 'transactions.id')->whereNull('transactions.deleted_at')->when($this->type !== 'all', fn ($query) => $query->where('s.property_category', $category));
        $dealTypes = ['خرید', 'فروشی', 'کرایی', 'بیع وفا'];
        $colors = ['#0B2A4A', '#D4A843', '#27ae60', '#e74c5e'];
        $icons = ['shopping-cart', 'hand-holding-usd', 'home', 'handshake'];
        $stats = [];
        $distribution = [];
        foreach ($dealTypes as $index => $dealType) {
            $count = (clone $base)->where('transactions.deal_type', $dealType)->count();
            $stats[] = ['icon' => $icons[$index], 'num' => number_format($count), 'label' => $dealType, 'sub' => 'کل'];
            $distribution[] = ['label' => $dealType, 'value' => $count, 'color' => $colors[$index]];
        }
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonthNoOverflow()->startOfMonth();
        $incomeCurrent = (float) DB::table('income_entries')->whereBetween('income_date', [$thisMonth->toDateString(), now()->toDateString()])->sum('amount');
        $incomePrevious = (float) DB::table('income_entries')->whereBetween('income_date', [$thisMonth->copy()->subMonthNoOverflow()->toDateString(), $thisMonth->copy()->subDay()->toDateString()])->sum('amount');
        $expenseCurrent = (float) DB::table('expense_items')->join('expense_reports', 'expense_reports.id', '=', 'expense_items.expense_report_id')->whereBetween('expense_reports.period_start', [$thisMonth->toDateString(), now()->toDateString()])->sum('expense_items.amount');
        $expensePrevious = (float) DB::table('expense_items')->join('expense_reports', 'expense_reports.id', '=', 'expense_items.expense_report_id')->whereBetween('expense_reports.period_start', [$lastMonth->toDateString(), $thisMonth->copy()->subDay()->toDateString()])->sum('expense_items.amount');
        $comparison = ['income_current' => number_format($incomeCurrent), 'expense_current' => number_format($expenseCurrent), 'income_previous' => number_format($incomePrevious), 'expense_previous' => number_format($expensePrevious), 'difference' => number_format($incomeCurrent - $expenseCurrent)];

        return view('livewire.admin.statistics.statistics-overview', compact('stats', 'distribution', 'comparison'));
    }
}
