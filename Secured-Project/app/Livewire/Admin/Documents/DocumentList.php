<?php

namespace App\Livewire\Admin\Documents;

use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read array{start: Carbon, end: Carbon}|null $gregorianRange
 * @property-read LengthAwarePaginator<int, mixed> $filteredDocuments
 */
#[Layout('layouts.admin')]
#[Title('اسناد | راهنمای معاملات عروج')]
class DocumentList extends Component
{
    use WithPagination;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $category = 'all';

    #[Url(history: true)]
    public ?int $filterYear = null;

    #[Url(history: true)]
    public ?int $filterMonth = null;

    #[Url(history: true)]
    public ?int $filterDay = null;

    public function getLastDocumentDateProperty(): ?string
    {
        $date = DB::table('documents')->whereNull('deleted_at')->max('transaction_date');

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
            $end = $this->filterDay
                ? $start->copy()->endOfDay()
                : ($this->filterMonth
                    ? $start->copy()->endOfMonth()
                    : Verta::parse(sprintf('%d/01/01', $this->filterYear + 1))->toCarbon()->subDay()->endOfDay());

            return ['start' => $start, 'end' => $end];
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return LengthAwarePaginator<int, mixed> */
    public function getFilteredDocumentsProperty(): LengthAwarePaginator
    {
        $range = $this->gregorianRange;
        $rows = DB::table('documents')->leftJoin('transactions', 'transactions.id', '=', 'documents.transaction_id')->leftJoin('document_property_details', 'document_property_details.document_id', '=', 'documents.id')
            ->whereNull('documents.deleted_at')->when($range, fn ($query) => $query->whereBetween('documents.transaction_date', [$range['start']->toDateString(), $range['end']->toDateString()]))
            ->when($this->category !== 'all', fn ($query) => $query->where('transactions.deal_type', match ($this->category) {
                'purchase' => 'خرید', 'sales' => 'فروشی', 'rent' => 'کرایی', 'bail' => 'بیع وفا', default => $this->category
            }))
            ->when(trim($this->search) !== '', function ($query): void {
                $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($this->search)).'%';
                $query->where(function ($where) use ($term): void {
                    $where->where('documents.document_serial_number', 'like', $term)->orWhere('documents.document_type', 'like', $term)->orWhere('transactions.transaction_number', 'like', $term)->orWhere('document_property_details.province_name', 'like', $term)->orWhereExists(function ($participants) use ($term): void {
                        $participants->selectRaw('1')->from('document_participants')->whereColumn('document_participants.document_id', 'documents.id')->where('document_participants.name', 'like', $term);
                    });
                });
            })
            ->orderByDesc('documents.transaction_date')->select('documents.*', 'transactions.transaction_number', 'transactions.deal_type', 'document_property_details.province_name')->paginate(25);
        $pageRows = $rows->getCollection();
        $participants = DB::table('document_participants')->whereIn('document_id', $pageRows->pluck('id'))->get()->groupBy('document_id');

        $rows->setCollection($pageRows->map(function ($document) use ($participants): array {
            $people = $participants->get($document->id, collect());
            $label = ['کرایی' => 'اجاره', 'فروشی' => 'فروش', 'بیع وفا' => 'بیع وفا', 'خرید' => 'خرید'][$document->deal_type ?? ''] ?? $document->document_type;

            return ['id' => $document->id, 'transaction_number' => $document->transaction_number ?? '—', 'document_serial_number' => $document->document_serial_number, 'name' => $document->document_type, 'category' => $document->deal_type ?? '', 'category_label' => $label, 'landlord_name' => $people->firstWhere('role', 'landlord')->name ?? '—', 'tenant_name' => $people->firstWhere('role', 'tenant')->name ?? '—', 'property_province' => $document->province_name ?? '—', 'created_at' => $document->transaction_date];
        })->values());

        return $rows;
    }

    public function delete(int $id): void
    {
        DB::table('documents')->where('id', $id)->whereNull('deleted_at')->update(['deleted_at' => now(), 'updated_at' => now()]);
        session()->flash('success', 'سند حذف شد.');
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filterYear', 'filterMonth', 'filterDay']);
        $this->category = 'all';
        $this->resetPage();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'category', 'filterYear', 'filterMonth', 'filterDay'], true)) {
            $this->resetPage();
        }
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== '' || $this->category !== 'all' || $this->filterYear !== null || $this->filterMonth !== null || $this->filterDay !== null;
    }

    public function render(): View
    {
        return view('livewire.admin.documents.document-list', ['filteredDocuments' => $this->filteredDocuments]);
    }
}
