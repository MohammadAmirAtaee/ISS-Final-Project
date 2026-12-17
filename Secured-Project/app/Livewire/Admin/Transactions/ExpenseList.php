<?php

namespace App\Livewire\Admin\Transactions;

use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read array{start: Carbon, end: Carbon}|null $gregorianRange
 * @property-read LengthAwarePaginator<int, mixed> $filteredExpenses
 */
#[Layout('layouts.admin')]
#[Title('مصارف | راهنمای معاملات عروج')]
class ExpenseList extends Component
{
    use WithPagination;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    #[Url(history: true)]
    public ?int $filterYear = null;

    #[Url(history: true)]
    public ?int $filterMonth = null;

    #[Url(history: true)]
    public ?int $filterDay = null;

    public bool $showModal = false;

    public ?int $editId = null;

    public bool $isEditMode = false;

    public string $month = '';

    public string $rentAmount = '';

    public string $electricity = '';

    public string $chowkidar = '';

    public string $tax = '';

    public string $extraCosts = '';

    public string $description = '';

    public function getLastExpenseDateProperty(): ?string
    {
        $date = DB::table('expense_reports')->max('period_start');

        return $date ? Verta::enToFaNumbers(Verta::instance($date)->format('Y/m/d')) : null;
    }

    /** @return array{start: Carbon, end: Carbon}|null */
    public function getGregorianRangeProperty(): ?array
    {
        if (! $this->filterYear) {
            return null;
        }
        try {
            $start = Verta::parse(sprintf('%d/%d/%d', $this->filterYear, $this->filterMonth ?: 1, $this->filterDay ?: 1))->toCarbon()->startOfDay();
            $end = $this->filterDay ? $start->copy()->endOfDay() : ($this->filterMonth ? $start->copy()->endOfMonth() : Verta::parse(sprintf('%d/12/29', $this->filterYear))->toCarbon()->endOfDay());

            return ['start' => $start, 'end' => $end];
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return LengthAwarePaginator<int, mixed> */
    public function getFilteredExpensesProperty(): LengthAwarePaginator
    {
        $range = $this->gregorianRange;
        $reports = DB::table('expense_reports')->when($range, fn ($query) => $query->whereBetween('period_start', [$range['start']->toDateString(), $range['end']->toDateString()]))->orderByDesc('period_start')->paginate(25);
        $pageRows = $reports->getCollection();
        $items = DB::table('expense_items')->whereIn('expense_report_id', $pageRows->pluck('id'))->get()->groupBy('expense_report_id');
        $labels = ['rent' => 'rent', 'electricity' => 'electricity', 'chowkidar' => 'chowkidar', 'tax' => 'tax', 'extra' => 'extra'];

        $reports->setCollection($pageRows->map(function ($report) use ($items, $labels): array {
            $row = ['id' => $report->id, 'month' => Verta::enToFaNumbers(Verta::instance($report->period_start)->format('Y/m')), 'description' => $report->description ?? '', 'created_at' => $report->period_start];
            foreach ($labels as $category => $key) {
                $row[$key] = number_format((float) ($items->get($report->id, collect())->firstWhere('category', $category)->amount ?? 0));
            }

            return $row;
        })->values());

        return $reports;
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['filterYear', 'filterMonth', 'filterDay'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->filterYear = $this->filterMonth = $this->filterDay = null;
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->editId = null;
        $this->month = Verta::instance(now())->format('Y/m');
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $report = DB::table('expense_reports')->where('id', $id)->first();
        if (! $report) {
            return;
        }
        $this->resetForm();
        $this->isEditMode = true;
        $this->editId = $id;
        $this->month = Verta::instance($report->period_start)->format('Y/m');
        $this->description = $report->description ?? '';
        $items = DB::table('expense_items')->where('expense_report_id', $id)->pluck('amount', 'category');
        $this->rentAmount = (string) ($items['rent'] ?? '');
        $this->electricity = (string) ($items['electricity'] ?? '');
        $this->chowkidar = (string) ($items['chowkidar'] ?? '');
        $this->tax = (string) ($items['tax'] ?? '');
        $this->extraCosts = (string) ($items['extra'] ?? '');
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        DB::table('expense_reports')->where('id', $id)->delete();
        session()->flash('success', 'مصرف حذف شد.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset(['month', 'rentAmount', 'electricity', 'chowkidar', 'tax', 'extraCosts', 'description']);
        $this->resetValidation();
    }

    public function save(): void
    {
        $data = $this->validate(['month' => ['required', 'regex:/^1[3-5][0-9]{2}\/(0?[1-9]|1[0-2])$/'], 'rentAmount' => 'nullable|numeric|min:0|max:9999999999999999.99', 'electricity' => 'nullable|numeric|min:0|max:9999999999999999.99', 'chowkidar' => 'nullable|numeric|min:0|max:9999999999999999.99', 'tax' => 'nullable|numeric|min:0|max:9999999999999999.99', 'extraCosts' => 'nullable|numeric|min:0|max:9999999999999999.99', 'description' => 'nullable|string|max:500']);
        $period = Verta::parse($data['month'].'/01')->toCarbon()->toDateString();
        $now = now();
        DB::transaction(function () use ($data, $period, $now): void {
            $reportId = $this->editId ?? DB::table('expense_reports')->where('period_start', $period)->value('id');
            $values = ['recorded_by' => auth()->id(), 'period_start' => $period, 'description' => $data['description'] ?: null, 'updated_at' => $now];
            if ($reportId) {
                DB::table('expense_reports')->where('id', $reportId)->update($values);
            } else {
                $reportId = DB::table('expense_reports')->insertGetId($values + ['created_at' => $now]);
            }
            foreach (['rent' => $data['rentAmount'], 'electricity' => $data['electricity'], 'chowkidar' => $data['chowkidar'], 'tax' => $data['tax'], 'extra' => $data['extraCosts']] as $category => $amount) {
                if ($amount === null || $amount === '') {
                    DB::table('expense_items')->where(['expense_report_id' => $reportId, 'category' => $category])->delete();

                    continue;
                }
                DB::table('expense_items')->updateOrInsert(['expense_report_id' => $reportId, 'category' => $category], ['amount' => $amount, 'currency' => 'AFN', 'description' => $data['description'] ?: null, 'created_at' => $now, 'updated_at' => $now]);
            }
        });
        session()->flash('success', $this->isEditMode ? 'مصرف به‌روزرسانی شد.' : 'مصرف ثبت شد.');
        $this->closeModal();
    }

    public function render(): View
    {
        return view('livewire.admin.transactions.expense-list', ['filteredExpenses' => $this->filteredExpenses]);
    }
}
