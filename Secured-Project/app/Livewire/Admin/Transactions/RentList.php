<?php

namespace App\Livewire\Admin\Transactions;

use App\Services\AdminTransactionSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read LengthAwarePaginator<int, mixed> $filteredRents
 */
#[Layout('layouts.admin')]
#[Title('کرایه | راهنمای معاملات عروج')]
class RentList extends Component
{
    use WithPagination;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $type = 'all';

    #[Url(history: true)]
    public string $status = 'all';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'type', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->type = $this->status = 'all';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        DB::table('transactions')->where('id', $id)->where('deal_type', 'کرایی')->whereNull('deleted_at')->update(['deleted_at' => now(), 'updated_at' => now()]);
    }

    /** @return LengthAwarePaginator<int, mixed> */
    public function getFilteredRentsProperty(): LengthAwarePaginator
    {
        return app(AdminTransactionSearch::class)->run('کرایی', $this->search, $this->status, $this->type);
    }

    public function render(): View
    {
        return view('livewire.admin.transactions.rent-list', ['filteredRents' => $this->filteredRents]);
    }
}
