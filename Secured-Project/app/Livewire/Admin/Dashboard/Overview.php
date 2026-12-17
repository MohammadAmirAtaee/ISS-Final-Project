<?php

namespace App\Livewire\Admin\Dashboard;

use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('نمای کلی | راهنمای معاملات عروج')]
class Overview extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    public function render(): View
    {
        $activeTransactions = DB::table('transactions')->whereNull('deleted_at');
        $stats = [
            ['icon' => 'file-contract', 'num' => number_format((clone $activeTransactions)->count()), 'label' => 'کل معاملات', 'sub' => number_format((clone $activeTransactions)->whereIn('status', ['new', 'progress'])->count()).' در جریان'],
            ['icon' => 'coins', 'num' => number_format((float) DB::table('income_entries')->sum('amount')), 'label' => 'کل درآمد', 'sub' => 'افغانی'],
            ['icon' => 'receipt', 'num' => number_format((float) DB::table('expense_items')->sum('amount')), 'label' => 'کل مصارف', 'sub' => 'افغانی'],
            ['icon' => 'building', 'num' => number_format(DB::table('properties')->where('status', 'published')->whereNull('deleted_at')->count()), 'label' => 'ملک‌های نشرشده', 'sub' => number_format(DB::table('documents')->whereNull('deleted_at')->count()).' سند ثبت‌شده'],
        ];
        $statusLabels = ['new' => 'جدید', 'progress' => 'در جریان', 'completed' => 'تکمیل‌شده', 'cancelled' => 'لغوشده'];
        $recentActivities = DB::table('transactions')->join('transaction_property_snapshots as s', 's.transaction_id', '=', 'transactions.id')->whereNull('transactions.deleted_at')->orderByDesc('transactions.transaction_date')->limit(5)->get(['transactions.transaction_number', 'transactions.status', 'transactions.deal_type', 's.title', 's.province_name'])->map(fn ($row): array => ['icon' => 'file-contract', 'code' => $row->transaction_number, 'detail' => $row->deal_type.' - '.$row->title.' - '.$row->province_name, 'status' => $statusLabels[$row->status] ?? $row->status, 'status_class' => 'status-'.$row->status])->all();
        $followups = DB::table('transaction_contract_details')->join('transactions', 'transactions.id', '=', 'transaction_contract_details.transaction_id')->join('transaction_participants', 'transaction_participants.transaction_id', '=', 'transactions.id')->whereNull('transactions.deleted_at')->whereDate('transaction_contract_details.end_date', '>=', now()->toDateString())->orderBy('transaction_contract_details.end_date')->limit(5)->get(['transactions.deal_type', 'transaction_participants.name', 'transaction_contract_details.end_date'])->map(fn ($row): array => ['name' => $row->name, 'detail' => 'پایان قرارداد '.$row->deal_type, 'date' => Verta::enToFaNumbers(Verta::instance($row->end_date)->format('Y/m/d'))])->all();

        return view('livewire.admin.dashboard.overview', compact('stats', 'recentActivities', 'followups'));
    }
}
