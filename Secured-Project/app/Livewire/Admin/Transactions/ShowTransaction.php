<?php

namespace App\Livewire\Admin\Transactions;

use App\Services\AreaMeasurement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('مشاهده معامله | راهنمای معاملات عروج')]
class ShowTransaction extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    public int $id;

    /** @var array<string, mixed> */
    public array $transaction = [];

    /** @var array<int, array<string, mixed>> */
    public array $identityParticipants = [];

    public function mount(int $id): void
    {
        $row = DB::table('transactions')->join('transaction_property_snapshots as s', 's.transaction_id', '=', 'transactions.id')->leftJoin('transaction_contract_details as c', 'c.transaction_id', '=', 'transactions.id')->where('transactions.id', $id)->whereNull('transactions.deleted_at')->first(['transactions.*', 's.title', 's.property_category', 's.area', 's.area_unit', 's.floors', 's.rooms', 's.floor_number', 's.bathrooms', 's.toilets', 's.province_name', 's.district_name', 's.station', 's.address', 's.details', 'c.duration']);
        if ($row === null) {
            abort(404);
        }
        $people = DB::table('transaction_participants')->where('transaction_id', $id)->get()->keyBy('role');
        $paid = (float) DB::table('transaction_payments')->where('transaction_id', $id)->sum('amount');
        $features = DB::table('transaction_property_snapshots')->join('transaction_property_snapshot_features as f', 'f.snapshot_id', '=', 'transaction_property_snapshots.id')->where('transaction_property_snapshots.transaction_id', $id)->orderBy('f.sort_order')->pluck('f.feature_name')->all();
        $roles = ['current_owner', 'previous_owner', 'landlord', 'tenant', 'owner', 'recipient'];
        $mappedPeople = [];
        foreach ($roles as $role) {
            $mappedPeople[$role.'_name'] = $people->get($role)->name ?? '—';
            $mappedPeople[$role.'_phone'] = $people->get($role)->phone ?? '—';
        }
        $mortgageAmountForBalance = $row->deal_type === 'بیع وفا' ? 0 : (float) ($row->mortgage_amount ?? 0);
        $remainingAmount = max(0, (float) $row->price_amount + $mortgageAmountForBalance - $paid);
        $this->id = $id;
        $this->transaction = array_merge(['code' => $row->transaction_number, 'status_label' => $row->status, 'deal_type' => $row->deal_type, 'deed_type' => $row->deed_type, 'title' => $row->title, 'property_category' => $row->property_category === 'بلاک' ? 'واحد' : $row->property_category, 'area' => $row->area !== null ? number_format((float) $row->area) : '?', 'area_unit_label' => AreaMeasurement::label($row->area_unit ?? 'sqm'), 'floors' => $row->floors ?? '—', 'rooms' => $row->rooms ?? '—', 'floor_number' => $row->floor_number ?? '—', 'bathrooms' => $row->bathrooms ?? '—', 'toilets' => $row->toilets ?? '—', 'price' => number_format((float) $row->price_amount), 'price_words' => $row->price_words ?? '', 'paid_amount' => number_format($paid), 'remaining_amount' => number_format($remainingAmount), 'commission' => number_format((float) ($row->commission_amount ?? 0)), 'province' => $row->province_name, 'district' => $row->district_name, 'station' => $row->station ?? '', 'address' => $row->address, 'features' => $features, 'details' => $row->details ?? '', 'duration' => $row->duration ?? '—'], $mappedPeople);

        $identityLabels = match ($row->deal_type) {
            'فروشی', 'خرید' => ['current_owner' => 'فروشنده', 'previous_owner' => 'خریدار'],
            'کرایی' => ['landlord' => 'کرایه‌دهنده', 'tenant' => 'کرایه‌گیرنده'],
            'بیع وفا' => ['owner' => 'مالک بیع وفا', 'recipient' => 'گیرنده بیع وفا'],
            default => [],
        };
        foreach ($identityLabels as $role => $label) {
            $person = $people->get($role);
            if ($person === null) {
                continue;
            }

            $this->identityParticipants[] = [
                'role' => $role,
                'label' => $label,
                'name' => $person->name,
                'has_front' => filled($person->identity_front_path),
                'has_back' => filled($person->identity_back_path),
            ];
        }
    }

    public function showBuildingFields(): bool
    {
        return ! in_array($this->transaction['property_category'], ['دکان', 'زمین'], true);
    }

    public function isSale(): bool
    {
        return $this->transaction['deal_type'] === 'فروشی';
    }

    public function isPurchase(): bool
    {
        return $this->transaction['deal_type'] === 'خرید';
    }

    public function isRent(): bool
    {
        return $this->transaction['deal_type'] === 'کرایی';
    }

    public function isBuyBack(): bool
    {
        return $this->transaction['deal_type'] === 'بیع وفا';
    }

    public function render(): View
    {
        return view('livewire.admin.transactions.show-transaction');
    }
}
