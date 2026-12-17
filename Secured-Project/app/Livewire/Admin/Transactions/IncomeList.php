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
 * @property-read LengthAwarePaginator<int, mixed> $filteredIncomes
 */
#[Layout('layouts.admin')]
#[Title('درآمد | راهنمای معاملات عروج')]
class IncomeList extends Component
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

    public string $amount = '';

    public string $for = '';

    public string $description = '';

    public string $incomeDate = '';

    /** @var array{code: string, deal_type: string, transaction_date: string, title: string}|null */
    public ?array $linkedTransaction = null;

    public function getLastIncomeDateProperty(): ?string
    {
        $date = DB::table('income_entries')->max('income_date');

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
    public function getFilteredIncomesProperty(): LengthAwarePaginator
    {
        $range = $this->gregorianRange;

        return DB::table('income_entries')
            ->leftJoin('transactions', 'transactions.id', '=', 'income_entries.transaction_id')
            ->leftJoin('transaction_property_snapshots', 'transaction_property_snapshots.transaction_id', '=', 'transactions.id')
            ->when($range, fn ($query) => $query->whereBetween('income_entries.income_date', [$range['start']->toDateString(), $range['end']->toDateString()]))
            ->orderByDesc('income_entries.income_date')
            ->select([
                'income_entries.id',
                'income_entries.transaction_id',
                'income_entries.amount',
                'income_entries.purpose',
                'income_entries.description',
                'income_entries.income_date',
                'transactions.transaction_number',
                'transactions.deal_type',
                'transactions.transaction_date',
                'transaction_property_snapshots.title as property_title',
            ])
            ->paginate(25)
            ->through(fn ($income): array => [
                'id' => $income->id,
                'amount' => number_format((float) $income->amount),
                'for' => $income->transaction_id
                    ? 'کمیسیون دفتر بابت معامله '.$income->deal_type.($income->property_title ? ' — '.$income->property_title : '')
                    : $income->purpose,
                'description' => $income->description ?? '',
                'income_date' => $income->income_date,
                'transaction_code' => $income->transaction_number,
                'transaction_date' => $income->transaction_date,
                'property_title' => $income->property_title,
            ]);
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
        $this->incomeDate = Verta::instance(now())->format('Y/m/d');
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $income = DB::table('income_entries')->where('id', $id)->first();
        if (! $income) {
            return;
        }
        $this->resetForm();
        $this->isEditMode = true;
        $this->editId = $id;
        $this->amount = (string) $income->amount;
        $this->for = $income->purpose;
        $this->description = $income->description ?? '';
        $this->incomeDate = Verta::instance($income->income_date)->format('Y/m/d');

        if ($income->transaction_id) {
            $transaction = DB::table('transactions')
                ->leftJoin('transaction_property_snapshots', 'transaction_property_snapshots.transaction_id', '=', 'transactions.id')
                ->where('transactions.id', $income->transaction_id)
                ->first(['transactions.transaction_number', 'transactions.deal_type', 'transactions.transaction_date', 'transaction_property_snapshots.title as property_title']);

            if ($transaction) {
                $this->linkedTransaction = [
                    'code' => $transaction->transaction_number,
                    'deal_type' => $transaction->deal_type,
                    'transaction_date' => $transaction->transaction_date,
                    'title' => $transaction->property_title ?? '',
                ];
            }
        }

        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $income = DB::table('income_entries')->where('id', $id)->first();

            if (! $income) {
                return;
            }

            if ($income->transaction_id) {
                DB::table('transactions')->where('id', $income->transaction_id)->update([
                    'commission_income_deleted_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('income_entries')->where('id', $id)->delete();
        });

        session()->flash('success', 'درآمد حذف شد.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset(['amount', 'for', 'description', 'incomeDate', 'linkedTransaction']);
        $this->resetValidation();
    }

    public function save(): void
    {
        $data = $this->validate(['amount' => 'required|numeric|min:0.01|max:9999999999999999.99', 'for' => 'required|string|max:100', 'description' => 'nullable|string|max:500', 'incomeDate' => ['required', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail): void {
            try {
                Verta::parse($value)->toCarbon();
            } catch (\Throwable) {
                $fail('تاریخ شمسی معتبر نیست.');
            }
        }]]);
        $linkedTransactionId = $this->editId
            ? DB::table('income_entries')->where('id', $this->editId)->value('transaction_id')
            : null;
        $purpose = $linkedTransactionId ? 'commission' : $data['for'];
        $values = ['recorded_by' => auth()->id(), 'income_date' => Verta::parse($data['incomeDate'])->toCarbon()->toDateString(), 'amount' => $data['amount'], 'currency' => 'AFN', 'purpose' => $purpose, 'description' => $data['description'] ?: null, 'updated_at' => now()];
        if ($this->editId) {
            DB::table('income_entries')->where('id', $this->editId)->update($values);
        } else {
            DB::table('income_entries')->insert($values + ['created_at' => now()]);
        }
        session()->flash('success', $this->isEditMode ? 'درآمد به‌روزرسانی شد.' : 'درآمد ثبت شد.');
        $this->closeModal();
    }

    public function render(): View
    {
        return view('livewire.admin.transactions.income-list', ['filteredIncomes' => $this->filteredIncomes]);
    }
}
