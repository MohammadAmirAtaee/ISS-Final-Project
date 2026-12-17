<?php

namespace App\Livewire\Admin\Transactions;

use App\Services\AreaMeasurement;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/** @property-read array<string, mixed> $provinces */
#[Layout('layouts.admin')]
#[Title('ثبت معامله | رهنمای معاملات عروج')]
class TransactionForm extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    /* ============ Query String ============ */
    #[Url]
    public string $type = '';  // sale | rent | buyback | purchase

    /* ============ حالت ویرایش ============ */
    public ?int $editId = null;

    public bool $isEditMode = false;

    /* ============ نوع معامله ============ */
    public string $deal_type = '';        // کرایی | بیع وفا | فروشی | خرید

    public string $status = 'new';

    public string $deed_type = '';        // شرعی | عرفی (فقط فروشی)

    public string $transaction_number = '';

    public string $commission = '';

    public string $transaction_date = '';

    /* ============ ملک ============ */
    public string $title = '';

    public string $property_category = '';

    public string $area = '';

    public string $area_unit = 'sqm';

    public string $floors = '';

    public string $rooms = '';

    public string $floor_number = '';

    /* ============ قیمت ============ */
    public string $price = '';

    public string $price_words = '';

    public string $mortgage_rent = '';

    public string $paid_amount = '';

    public string $remaining_amount = '';

    /* ============ آدرس ============ */
    public string $province = '';

    public string $district = '';

    public string $station = '';

    public string $address = '';

    /* ============ امکانات ============ */
    /** @var array<int, string> */
    public array $features = [];

    public string $bathrooms = '';

    public string $toilets = '';

    public string $details = '';

    /** @var array<string, array<string, TemporaryUploadedFile|null>> */
    public array $identityUploads = [];

    /** @var array<string, array<string, string|null>> */
    public array $identityPaths = [];

    /** @var array<string, array<string, bool>> */
    public array $identityRemovals = [];

    /* ============ طرفین معامله — فروشی ============ */
    public string $current_owner_name = '';

    public string $current_owner_phone = '';

    public string $previous_owner_name = '';

    public string $previous_owner_phone = '';

    /* ============ طرفین معامله — کرایه ============ */
    public string $rent_contract_duration = '';

    public string $rent_start_date = '';

    public string $rent_end_date = '';

    public string $rent_owner_name = '';

    public string $tenant_name = '';

    public string $rent_owner_phone = '';

    public string $tenant_phone = '';

    /* ============ طرفین معامله — بیع وفا ============ */
    public string $buyback_contract_duration = '';

    public string $buyback_start_date = '';

    public string $buyback_end_date = '';

    public string $buyback_owner_name = '';

    public string $buyback_recipient_name = '';

    public string $buyback_owner_phone = '';

    public string $buyback_recipient_phone = '';

    /* ============ Computed ============ */
    public function isSale(): bool
    {
        return $this->deal_type === 'فروشی';
    }

    public function isPurchase(): bool
    {
        return $this->deal_type === 'خرید';
    }

    public function isRent(): bool
    {
        return $this->deal_type === 'کرایی';
    }

    public function isBuyBack(): bool
    {
        return $this->deal_type === 'بیع وفا';
    }

    public function showBuildingFields(): bool
    {
        return ! in_array($this->property_category, ['دکان', 'زمین']);
    }

    /* ============ Mount ============ */
    public function mount(?int $id = null): void
    {
        if ($id) {
            $this->editId = $id;
            $this->isEditMode = true;
            $this->loadTransactionData($id);
        } else {
            $this->transaction_date = Verta::instance(now())->format('Y/m/d');

            if ($this->type) {
                $this->deal_type = match ($this->type) {
                    'sale' => 'فروشی',
                    'rent' => 'کرایی',
                    'buyback' => 'بیع وفا',
                    'buy' => 'خرید',
                    default => '',
                };
            }
        }
    }

    private function loadTransactionData(int $id): void
    {
        $transaction = DB::table('transactions')->where('id', $id)->whereNull('deleted_at')->first();
        if ($transaction === null) {
            abort(404);
        }

        $snapshot = DB::table('transaction_property_snapshots')->where('transaction_id', $id)->first();
        $province = $snapshot ? DB::table('provinces')->where('name', $snapshot->province_name)->first() : null;

        foreach (['deal_type', 'status', 'deed_type', 'transaction_number', 'transaction_date', 'price_amount', 'price_words', 'mortgage_amount', 'commission_amount'] as $field) {
            $target = match ($field) {
                'price_amount' => 'price',
                'mortgage_amount' => 'mortgage_rent',
                'commission_amount' => 'commission',
                default => $field,
            };
            $this->{$target} = $transaction->{$field} ?? '';
        }
        $this->transaction_date = Verta::instance(Carbon::parse($transaction->transaction_date))->format('Y/m/d');

        if ($snapshot) {
            foreach (['title', 'property_category', 'area', 'area_unit', 'floors', 'rooms', 'floor_number', 'bathrooms', 'toilets', 'station', 'address', 'details'] as $field) {
                $this->{$field} = $snapshot->{$field} ?? '';
            }
            $this->area_unit = $snapshot->area_unit ?? 'sqm';
            $this->province = $snapshot->province_name;
            $this->district = (string) (DB::table('districts')->where('province_id', $province?->id)->where('name', $snapshot->district_name)->value('id') ?? '');
            $this->features = DB::table('transaction_property_snapshot_features')
                ->where('snapshot_id', $snapshot->id)
                ->orderBy('sort_order')
                ->pluck('feature_name')
                ->all();
        }

        $participants = DB::table('transaction_participants')->where('transaction_id', $id)->get()->keyBy('role');
        foreach (['current_owner', 'previous_owner', 'landlord', 'tenant', 'owner', 'recipient'] as $role) {
            if (isset($participants[$role])) {
                $this->{$this->participantField($role, 'name')} = $participants[$role]->name;
                $this->{$this->participantField($role, 'phone')} = $participants[$role]->phone ?? '';
                $this->identityPaths[$role] = [
                    'front' => $participants[$role]->identity_front_path,
                    'back' => $participants[$role]->identity_back_path,
                ];
            }
        }

        $contract = DB::table('transaction_contract_details')->where('transaction_id', $id)->first();
        if ($contract) {
            $this->rent_contract_duration = $contract->duration ?? '';
            $this->rent_start_date = $contract->start_date ? Verta::instance(Carbon::parse($contract->start_date))->format('Y/m/d') : '';
            $this->rent_end_date = $contract->end_date ? Verta::instance(Carbon::parse($contract->end_date))->format('Y/m/d') : '';
            $this->buyback_contract_duration = $contract->duration ?? '';
            $this->buyback_start_date = $this->rent_start_date;
            $this->buyback_end_date = $this->rent_end_date;
        }

        $this->paid_amount = (string) DB::table('transaction_payments')->where('transaction_id', $id)->where('reference', 'form-total-payment')->sum('amount');

        $this->calculateRemaining();
    }

    /* ============ Reactivity ============ */
    public function updatedDealType(): void
    {
        $this->deed_type = '';
        $this->mortgage_rent = '';
        $this->calculateRemaining();
    }

    public function updatedProvince(): void
    {
        $this->district = '';
    }

    public function updatedPropertyCategory(): void
    {
        if ($this->property_category !== 'بلاک') {
            $this->floor_number = '';
        }

        if (in_array($this->property_category, ['دکان', 'زمین'])) {
            $this->rooms = '';
            $this->floors = '';
            $this->floor_number = '';
            $this->bathrooms = '';
            $this->toilets = '';
        }
    }

    public function updatedPrice(): void
    {
        $this->calculateRemaining();
    }

    public function updatedMortgageRent(): void
    {
        $this->calculateRemaining();
    }

    public function updatedPaidAmount(): void
    {
        $this->calculateRemaining();
    }

    public function calculateRemaining(): void
    {
        $total = (float) ($this->price ?: 0);
        $this->remaining_amount = $total > 0
            ? (string) max(0, $total - (float) ($this->paid_amount ?: 0))
            : '';
    }

    /* ============ ذخیره ============ */
    public function save(): void
    {
        $rules = [
            'deal_type' => 'required|in:کرایی,بیع وفا,فروشی,خرید',
            'status' => 'required|in:new,progress,completed,cancelled',
            'transaction_date' => ['required', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail): void {
                try {
                    Verta::parse($value)->toCarbon();
                } catch (\Throwable) {
                    $fail('تاریخ شمسی معتبر وارد کنید.');
                }
            }],
            'commission' => 'required|numeric|min:0|max:9999999999999999.99',
            'mortgage_rent' => 'nullable|numeric|min:0|max:9999999999999999.99',
            'paid_amount' => 'nullable|numeric|min:0|max:9999999999999999.99',
            'title' => 'required|string|max:255',
            'property_category' => 'required|in:خانه,بلاک,زمین,آپارتمان,دکان',
            'area' => 'nullable|numeric|min:1|max:9999999999.99',
            'area_unit' => 'required|string|in:'.implode(',', array_keys(AreaMeasurement::options())),
            'price' => 'required|numeric|min:1|max:9999999999999999.99',
            'price_words' => 'required|string|max:255',
            'province' => 'required|string|exists:provinces,name',
            'district' => 'required|integer|exists:districts,id',
            'station' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'features' => 'required|array|min:1',
            'features.*' => 'required|string|exists:features,name',
            'details' => 'required|string|max:2000',
        ];

        if ($this->isSale()) {
            $rules['deed_type'] = 'required|in:شرعی,عرفی';
        }

        if ($this->showBuildingFields()) {
            $rules['floors'] = 'required|integer|min:0|max:65535';
            $rules['rooms'] = 'required|integer|min:1|max:65535';
            $rules['bathrooms'] = 'required|integer|min:0|max:65535';
            $rules['toilets'] = 'required|integer|min:0|max:65535';
        }

        if ($this->property_category === 'بلاک') {
            $rules['floor_number'] = 'nullable|integer|min:0|max:65535';
        }

        if ($this->isBuyBack()) {
            $rules['mortgage_rent'] = 'nullable|numeric|min:0|max:9999999999999999.99';
        }

        // طرفین معامله
        if ($this->isSale() || $this->isPurchase()) {
            $rules['current_owner_name'] = 'required|string|max:255';
            $rules['current_owner_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
            $rules['previous_owner_name'] = 'required|string|max:255';
            $rules['previous_owner_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
        }

        if ($this->isRent()) {
            $rules['rent_contract_duration'] = 'required|string|max:100';
            $rules['rent_start_date'] = $this->jalaliDateRule();
            $rules['rent_end_date'] = $this->jalaliDateRule();
            $rules['rent_owner_name'] = 'required|string|max:255';
            $rules['tenant_name'] = 'required|string|max:255';
            $rules['rent_owner_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
            $rules['tenant_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
        }

        if ($this->isBuyBack()) {
            $rules['buyback_contract_duration'] = 'required|string|max:100';
            $rules['buyback_start_date'] = $this->jalaliDateRule();
            $rules['buyback_end_date'] = $this->jalaliDateRule();
            $rules['buyback_owner_name'] = 'required|string|max:255';
            $rules['buyback_recipient_name'] = 'required|string|max:255';
            $rules['buyback_owner_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
            $rules['buyback_recipient_phone'] = ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'];
        }

        foreach ($this->participantIdentityRoles() as $role => $label) {
            foreach (['front', 'back'] as $side) {
                $rules["identityUploads.{$role}.{$side}"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
            }
        }

        $validated = $this->validate($rules, $this->messages());
        $provinceId = DB::table('provinces')->where('name', $this->province)->value('id');

        if (! DB::table('districts')->where('id', $this->district)->where('province_id', $provinceId)->exists()) {
            $this->addError('district', 'ولسوالی یا ناحیه با ولایت انتخاب‌شده مطابقت ندارد.');

            return;
        }

        [$startDate, $endDate] = match (true) {
            $this->isRent() => [$validated['rent_start_date'], $validated['rent_end_date']],
            $this->isBuyBack() => [$validated['buyback_start_date'], $validated['buyback_end_date']],
            default => [null, null],
        };

        if ($startDate && $endDate && Verta::parse($startDate)->toCarbon()->gt(Verta::parse($endDate)->toCarbon())) {
            $this->addError($this->isRent() ? 'rent_end_date' : 'buyback_end_date', 'تاریخ ختم باید بعد از تاریخ شروع باشد.');

            return;
        }

        $contractStart = $startDate ? Verta::parse($startDate)->toCarbon()->toDateString() : null;
        $contractEnd = $endDate ? Verta::parse($endDate)->toCarbon()->toDateString() : null;
        $featureNames = array_values(array_unique($this->features));
        $now = now();
        $existingParticipants = $this->editId
            ? DB::table('transaction_participants')->where('transaction_id', $this->editId)->get()->keyBy('role')
            : collect();
        $storedIdentityFiles = [];
        $identityFilesToDelete = [];

        $savedTransactionNumber = $this->transaction_number;
        $area = filled($validated['area'] ?? null) ? (float) $validated['area'] : null;

        try {
            DB::transaction(function () use ($validated, $contractStart, $contractEnd, $featureNames, $now, $existingParticipants, $area, &$storedIdentityFiles, &$identityFilesToDelete, &$savedTransactionNumber): void {
                $values = [
                    'property_id' => null,
                    'created_by' => auth()->id(),
                    'deal_type' => $validated['deal_type'],
                    'status' => $validated['status'],
                    'deed_type' => $validated['deed_type'] ?? null,
                    'transaction_date' => Verta::parse($validated['transaction_date'])->toCarbon()->toDateString(),
                    'price_amount' => $validated['price'],
                    'currency' => 'AFN',
                    'price_words' => $validated['price_words'],
                    'price_negotiable' => false,
                    'mortgage_amount' => $validated['mortgage_rent'] !== '' ? $validated['mortgage_rent'] : null,
                    'commission_amount' => $validated['commission'],
                    'updated_at' => $now,
                ];

                if ($this->editId) {
                    DB::table('transactions')->where('id', $this->editId)->lockForUpdate()->first();
                    DB::table('transactions')->where('id', $this->editId)->update($values);
                    $transactionId = $this->editId;
                    DB::table('transaction_property_snapshots')->where('transaction_id', $transactionId)->delete();
                    DB::table('transaction_participants')->where('transaction_id', $transactionId)->delete();
                    DB::table('transaction_contract_details')->where('transaction_id', $transactionId)->delete();
                    DB::table('transaction_payments')->where('transaction_id', $transactionId)->where('reference', 'form-total-payment')->delete();
                } else {
                    $transactionId = DB::table('transactions')->insertGetId($values + [
                        'transaction_number' => 'PENDING-'.Str::uuid(),
                        'created_at' => $now,
                    ]);
                    $savedTransactionNumber = $this->generateTransactionNumber($transactionId, $validated['transaction_date']);
                    DB::table('transactions')->where('id', $transactionId)->update([
                        'transaction_number' => $savedTransactionNumber,
                    ]);
                }

                $commissionIncomeWasDeleted = DB::table('transactions')
                    ->where('id', $transactionId)
                    ->whereNotNull('commission_income_deleted_at')
                    ->exists();

                if (! $commissionIncomeWasDeleted
                    && (float) $validated['commission'] > 0
                    && ! DB::table('income_entries')->where('transaction_id', $transactionId)->exists()) {
                    DB::table('income_entries')->insert([
                        'transaction_id' => $transactionId,
                        'recorded_by' => auth()->id(),
                        'income_date' => $values['transaction_date'],
                        'amount' => $validated['commission'],
                        'currency' => 'AFN',
                        'purpose' => 'commission',
                        'description' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $snapshotId = DB::table('transaction_property_snapshots')->insertGetId([
                    'transaction_id' => $transactionId,
                    'title' => $validated['title'],
                    'property_category' => $validated['property_category'],
                    'area' => $area,
                    'area_unit' => $validated['area_unit'],
                    'area_sqm' => $area !== null ? AreaMeasurement::toSquareMeters($area, $validated['area_unit']) : null,
                    'floors' => $validated['floors'] ?? null,
                    'rooms' => $validated['rooms'] ?? null,
                    'floor_number' => $this->property_category === 'بلاک' && ($validated['floor_number'] ?? '') !== '' ? $validated['floor_number'] : null,
                    'bathrooms' => $validated['bathrooms'] ?? null,
                    'toilets' => $validated['toilets'] ?? null,
                    'province_name' => $this->province,
                    'district_name' => DB::table('districts')->where('id', $validated['district'])->value('name'),
                    'station' => $validated['station'],
                    'address' => $validated['address'],
                    'details' => $validated['details'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($featureNames as $sortOrder => $featureName) {
                    DB::table('transaction_property_snapshot_features')->insert([
                        'snapshot_id' => $snapshotId,
                        'feature_name' => $featureName,
                        'sort_order' => $sortOrder,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $participantRows = $this->participantRows($now);
                $activeRoles = array_column($participantRows, 'role');

                foreach ($existingParticipants as $role => $oldParticipant) {
                    if (in_array($role, $activeRoles, true)) {
                        continue;
                    }
                    foreach (['front', 'back'] as $side) {
                        $oldPath = $oldParticipant->{'identity_'.$side.'_path'};
                        if (is_string($oldPath) && $oldPath !== '') {
                            $identityFilesToDelete[] = $oldPath;
                        }
                    }
                }

                foreach ($participantRows as $participantRow) {
                    $role = $participantRow['role'];
                    $oldParticipant = $existingParticipants->get($role);

                    foreach (['front', 'back'] as $side) {
                        $oldPath = $oldParticipant?->{'identity_'.$side.'_path'};
                        $upload = $this->identityUploads[$role][$side] ?? null;
                        $isRemoved = $this->identityRemovals[$role][$side] ?? false;
                        $path = is_string($oldPath) ? $oldPath : null;

                        if ($upload instanceof TemporaryUploadedFile) {
                            $path = $upload->store("identities/transactions/{$transactionId}", 'local');
                            if (! is_string($path)) {
                                throw new \RuntimeException('تصویر تذکره ذخیره نشد.');
                            }
                            $storedIdentityFiles[] = $path;
                        } elseif ($isRemoved) {
                            $path = null;
                        }

                        if (is_string($oldPath) && $oldPath !== '' && $oldPath !== $path) {
                            $identityFilesToDelete[] = $oldPath;
                        }

                        $participantRow['identity_'.$side.'_disk'] = $path !== null ? 'local' : null;
                        $participantRow['identity_'.$side.'_path'] = $path;
                    }

                    DB::table('transaction_participants')->insert($participantRow + ['transaction_id' => $transactionId]);
                }

                if ($contractStart && $contractEnd) {
                    DB::table('transaction_contract_details')->insert([
                        'transaction_id' => $transactionId,
                        'duration' => $this->isRent() ? $this->rent_contract_duration : $this->buyback_contract_duration,
                        'start_date' => $contractStart,
                        'end_date' => $contractEnd,
                        'rent_amount' => $this->isRent() ? $validated['price'] : null,
                        'deposit_amount' => $this->isBuyBack() ? $validated['mortgage_rent'] : null,
                        'currency' => 'AFN',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                if ((float) ($validated['paid_amount'] ?? 0) > 0) {
                    DB::table('transaction_payments')->insert([
                        'transaction_id' => $transactionId,
                        'recorded_by' => auth()->id(),
                        'paid_on' => now()->toDateString(),
                        'amount' => $validated['paid_amount'],
                        'currency' => 'AFN',
                        'payment_method' => null,
                        'reference' => 'form-total-payment',
                        'notes' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            });
        } catch (QueryException $exception) {
            Storage::disk('local')->delete($storedIdentityFiles);

            if (str_contains($exception->getMessage(), 'transaction_number')) {
                $message = 'این کد معامله قبلاً استفاده شده است. لطفاً دوباره ثبت کنید.';
                $this->addError('transaction_number', $message);
                session()->flash('transaction_toast', $message);

                return;
            }

            throw $exception;
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($storedIdentityFiles);
            throw $exception;
        }

        Storage::disk('local')->delete(array_values(array_unique($identityFilesToDelete)));

        $message = $this->isEditMode
            ? 'معامله با موفقیت به‌روزرسانی شد.'
            : 'معامله با موفقیت ثبت شد.';

        session()->flash('success', $message);
        session()->flash('transaction_toast', $this->isEditMode
            ? $message
            : 'معامله ثبت شد. کد معامله: '.$savedTransactionNumber);

        if (! $this->isEditMode) {
            $this->reset();
        } else {
            $this->identityUploads = [];
            $this->identityRemovals = [];
            $this->identityPaths = DB::table('transaction_participants')
                ->where('transaction_id', $this->editId)
                ->get()
                ->mapWithKeys(fn (object $participant): array => [$participant->role => [
                    'front' => $participant->identity_front_path,
                    'back' => $participant->identity_back_path,
                ]])
                ->all();
        }
    }

    private function generateTransactionNumber(int $transactionId, string $transactionDate): string
    {
        $baseCode = 'URO-'.Verta::parse($transactionDate)->format('Y').'-'.str_pad((string) $transactionId, 6, '0', STR_PAD_LEFT);
        $code = $baseCode;
        $suffix = 1;

        while (DB::table('transactions')->where('transaction_number', $code)->exists()) {
            $code = $baseCode.'-'.str_pad((string) $suffix, 2, '0', STR_PAD_LEFT);
            $suffix++;
        }

        return $code;
    }

    public function deleteIdentityImage(string $role, string $side): void
    {
        abort_unless(isset($this->participantIdentityRoles()[$role]) && in_array($side, ['front', 'back'], true), 404);
        $this->identityRemovals[$role][$side] = true;
        unset($this->identityUploads[$role][$side]);
    }

    /** @return array<string, string> */
    public function participantIdentityRoles(): array
    {
        return match (true) {
            $this->isSale() => ['current_owner' => 'فروشنده', 'previous_owner' => 'خریدار'],
            $this->isPurchase() => ['current_owner' => 'فروشنده ملک', 'previous_owner' => 'خریدار'],
            $this->isRent() => ['landlord' => 'کرایه‌دهنده', 'tenant' => 'کرایه‌گیرنده'],
            $this->isBuyBack() => ['owner' => 'مالک بیع وفا', 'recipient' => 'گیرنده بیع وفا'],
            default => [],
        };
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'deal_type.required' => 'نوع معامله را انتخاب کنید.',
            'deed_type.required' => 'نوعیت قباله را انتخاب کنید.',
            'transaction_date.required' => 'تاریخ معامله را وارد کنید.',
            'commission.required' => 'کمیشن دفتر را وارد کنید.',
            'identityUploads.*.*.image' => 'فایل تذکره باید تصویر باشد.',
            'identityUploads.*.*.mimes' => 'فرمت تصویر تذکره باید JPG، PNG یا WebP باشد.',
            'identityUploads.*.*.max' => 'حجم هر تصویر تذکره حداکثر ۵ مگابایت باشد.',
            'title.required' => 'عنوان ملک را وارد کنید.',
            'property_category.required' => 'دسته ملک را انتخاب کنید.',
            'price.required' => 'قیمت را وارد کنید.',
            'price_words.required' => 'مبلغ به حروف را وارد کنید.',
            'province.required' => 'ولایت را انتخاب کنید.',
            'district.required' => 'ولسوالی یا ناحیه را انتخاب کنید.',
            'station.required' => 'ساحه یا ایستگاه را وارد کنید.',
            'address.required' => 'آدرس توضیحی را وارد کنید.',
            'features.required' => 'حداقل یک امکان را انتخاب کنید.',
            'details.required' => 'جزئیات بیشتر را وارد کنید.',

            'current_owner_name.required' => 'نام مالک فعلی را وارد کنید.',
            'current_owner_phone.required' => 'شماره تماس مالک فعلی را وارد کنید.',
            'previous_owner_name.required' => 'نام مالک قبلی را وارد کنید.',
            'previous_owner_phone.required' => 'شماره تماس مالک قبلی را وارد کنید.',

            'rent_contract_duration.required' => 'مدت قرارداد را وارد کنید.',
            'rent_start_date.required' => 'تاریخ شروع را وارد کنید.',
            'rent_end_date.required' => 'تاریخ ختم را وارد کنید.',
            'rent_owner_name.required' => 'نام مالک را وارد کنید.',
            'tenant_name.required' => 'نام کرایه‌گیرنده را وارد کنید.',
            'rent_owner_phone.required' => 'شماره تماس مالک را وارد کنید.',
            'tenant_phone.required' => 'شماره تماس کرایه‌گیرنده را وارد کنید.',

            'buyback_contract_duration.required' => 'مدت قرارداد را وارد کنید.',
            'buyback_start_date.required' => 'تاریخ شروع را وارد کنید.',
            'buyback_end_date.required' => 'تاریخ ختم را وارد کنید.',
            'buyback_owner_name.required' => 'نام مالک را وارد کنید.',
            'buyback_recipient_name.required' => 'نام بیع وفا گیرنده را وارد کنید.',
            'buyback_owner_phone.required' => 'شماره تماس مالک را وارد کنید.',
            'buyback_recipient_phone.required' => 'شماره تماس بیع وفا گیرنده را وارد کنید.',
        ];
    }

    /** @return array<int, mixed> */
    private function jalaliDateRule(): array
    {
        return [
            'required',
            'string',
            'max:20',
            function (string $attribute, mixed $value, \Closure $fail): void {
                try {
                    Verta::parse($value)->toCarbon();
                } catch (\Throwable) {
                    $fail('تاریخ شمسی معتبر وارد کنید.');
                }
            },
        ];
    }

    /** @param 'current_owner'|'previous_owner'|'landlord'|'tenant'|'owner'|'recipient' $role
     * @param  'name'|'phone'  $field
     */
    private function participantField(string $role, string $field): string
    {
        return match ($role) {
            'current_owner' => 'current_owner_'.$field,
            'previous_owner' => 'previous_owner_'.$field,
            'landlord' => 'rent_owner_'.$field,
            'tenant' => 'tenant_'.$field,
            'owner' => 'buyback_owner_'.$field,
            'recipient' => 'buyback_recipient_'.$field,
        };
    }

    /** @return list<array{role: string, name: string, phone: string|null, created_at: CarbonInterface, updated_at: CarbonInterface}> */
    private function participantRows(CarbonInterface $now): array
    {
        $participants = match (true) {
            $this->isSale() || $this->isPurchase() => [
                ['role' => 'current_owner', 'name' => $this->current_owner_name, 'phone' => $this->current_owner_phone],
                ['role' => 'previous_owner', 'name' => $this->previous_owner_name, 'phone' => $this->previous_owner_phone],
            ],
            $this->isRent() => [
                ['role' => 'landlord', 'name' => $this->rent_owner_name, 'phone' => $this->rent_owner_phone],
                ['role' => 'tenant', 'name' => $this->tenant_name, 'phone' => $this->tenant_phone],
            ],
            $this->isBuyBack() => [
                ['role' => 'owner', 'name' => $this->buyback_owner_name, 'phone' => $this->buyback_owner_phone],
                ['role' => 'recipient', 'name' => $this->buyback_recipient_name, 'phone' => $this->buyback_recipient_phone],
            ],
            default => [],
        };

        return array_map(static fn (array $participant): array => $participant + ['created_at' => $now, 'updated_at' => $now], $participants);
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        return [
            'provinces' => DB::table('provinces')->orderBy('sort_order')->orderBy('id')->get(),
            'districts' => DB::table('districts')
                ->when($this->province !== '', fn ($query) => $query->where('province_id', DB::table('provinces')->where('name', $this->province)->value('id')))
                ->orderBy('type')
                ->orderBy('name')
                ->get(),
            'featureOptions' => DB::table('features')->where('is_active', true)->orderBy('sort_order')->pluck('name')->all(),
        ];
    }

    public function render(): View
    {
        return view('livewire.admin.transactions.transaction-form');
    }
}
