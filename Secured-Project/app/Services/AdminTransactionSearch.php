<?php

namespace App\Services;

use Hekmatinasser\Verta\Verta;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AdminTransactionSearch
{
    /** @return LengthAwarePaginator<int, mixed> */
    public function run(string $dealType, string $search = '', string $status = 'all', string $propertyType = 'all'): LengthAwarePaginator
    {
        $propertyType = ['house' => 'خانه', 'block' => 'بلاک', 'apartment' => 'آپارتمان', 'shop' => 'دکان'][$propertyType] ?? $propertyType;
        $rows = DB::table('transactions')->join('transaction_property_snapshots as snapshots', 'snapshots.transaction_id', '=', 'transactions.id')
            ->where('transactions.deal_type', $dealType)->whereNull('transactions.deleted_at')
            ->when($status !== 'all', fn ($query) => $query->where('transactions.status', $status))
            ->when(trim($search) !== '', function ($query) use ($search): void {
                $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($search)).'%';
                $query->where(function ($where) use ($term): void {
                    $where->where('transactions.transaction_number', 'like', $term)->orWhere('snapshots.title', 'like', $term)->orWhere('snapshots.province_name', 'like', $term)->orWhere('snapshots.district_name', 'like', $term)->orWhereExists(function ($participants) use ($term): void {
                        $participants->selectRaw('1')->from('transaction_participants')->whereColumn('transaction_participants.transaction_id', 'transactions.id')->where('transaction_participants.name', 'like', $term);
                    });
                });
            })
            ->when($propertyType !== 'all', fn ($query) => $query->where('snapshots.property_category', $propertyType))
            ->leftJoin('transaction_contract_details as contracts', 'contracts.transaction_id', '=', 'transactions.id')
            ->orderByDesc('transactions.transaction_date')->select('transactions.*', 'snapshots.title', 'snapshots.property_category', 'snapshots.area', 'snapshots.rooms', 'snapshots.province_name', 'snapshots.district_name', 'snapshots.station', 'contracts.duration')->paginate(25);
        $pageRows = $rows->getCollection();
        $participants = DB::table('transaction_participants')->whereIn('transaction_id', $pageRows->pluck('id'))->get()->groupBy('transaction_id');
        $statusLabels = ['new' => 'جدید', 'progress' => 'در جریان', 'completed' => 'تکمیل شده', 'cancelled' => 'لغو شده'];

        $rows->setCollection($pageRows->map(function ($row) use ($participants, $statusLabels): array {
            $people = $participants->get($row->id, collect())->keyBy('role');
            $roles = match ($row->deal_type) {
                'کرایی' => ['landlord', 'tenant'],
                'بیع وفا' => ['owner', 'recipient'],
                'فروشی', 'خرید' => ['current_owner', 'previous_owner'],
                default => ['buyer', 'seller'],
            };
            $first = $people->get($roles[0]);
            $second = $people->get($roles[1]);
            $location = $row->province_name.'، '.$row->district_name.($row->station ? '، '.$row->station : '');
            $amount = (float) ($row->price_amount ?? 0);
            $base = ['id' => $row->id, 'code' => $row->transaction_number, 'status' => $row->status, 'status_label' => $statusLabels[$row->status] ?? $row->status, 'type_label' => $row->property_category === 'بلاک' ? 'واحد' : $row->property_category, 'amount' => number_format($amount), 'location' => $location, 'date' => Verta::enToFaNumbers(Verta::instance($row->transaction_date)->format('Y/m/d')), 'rooms' => (string) ($row->rooms ?? '—'), 'duration' => $row->duration ?? '—', 'owner' => $first->name ?? '—', 'tenant' => $second->name ?? '—', 'other_party' => $second->name ?? '—', 'parties' => trim(($first->name ?? '—').' / '.($second->name ?? '—')), 'commission' => number_format((float) ($row->commission_amount ?? 0)), 'deed_type' => $row->deed_type ?? '—'];

            return $base;
        })->values());

        return $rows;
    }
}
