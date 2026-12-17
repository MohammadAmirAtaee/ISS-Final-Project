<?php

namespace App\Livewire\Admin\Documents;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;

#[Layout('layouts.admin')]
#[Title('ثبت سند | راهنمای معاملات عروج')]
class RegisterDocument extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    /* ============ Query String ============ */
    #[Url]
    public string $transaction_number = '';

    /* ============ حالت ویرایش ============ */
    public ?int $editId = null;

    public bool $isEditMode = false;

    /* ============ سربرگ ============ */
    public ?TemporaryUploadedFile $landlord_photo = null;

    public ?TemporaryUploadedFile $tenant_photo = null;

    public string $office_name = 'عروج';

    public string $office_phone = '';

    public string $document_type = 'سند معامله کرایی';

    /* ============ اطلاعات متا ============ */
    public string $document_serial_number = '';

    public string $transaction_date = '';

    public string $document_price = '33.3';

    /* ============ کرایه‌دهنده ============ */
    public string $landlord_name = '';

    public string $landlord_father_name = '';

    public string $landlord_id_details = '';

    public string $landlord_main_address_province = '';

    public string $landlord_main_address_district = '';

    public string $landlord_main_address_street = '';

    public string $landlord_current_address_province = '';

    public string $landlord_current_address_district = '';

    public string $landlord_current_address_street = '';

    /* ============ مشخصات ملک ============ */
    public string $property_document_type = '';

    public string $property_document_number = '';

    public string $property_document_date = '';

    public string $property_document_reference = '';

    public string $property_area = '';

    public string $property_province = '';

    public string $property_district = '';

    public string $property_area_details = '';

    public string $property_type = '';

    public string $property_room_count = '';

    public string $property_kitchen_count = '';

    public string $property_bathroom_count = '';

    public string $property_boundary_east = '';

    public string $property_boundary_west = '';

    public string $property_boundary_south = '';

    public string $property_boundary_north = '';

    /* ============ کرایه‌گیرنده ============ */
    public string $tenant_name = '';

    public string $tenant_father_name = '';

    public string $tenant_id_details = '';

    public string $tenant_main_address_province = '';

    public string $tenant_main_address_district = '';

    public string $tenant_main_address_street = '';

    public string $tenant_current_address_province = '';

    public string $tenant_current_address_district = '';

    public string $tenant_current_address_street = '';

    /* ============ قرارداد ============ */
    public string $contract_start_date = '';

    public string $contract_end_date = '';

    public string $price_in_numbers = '';

    public string $price_in_words = '';

    public string $price_half = '';

    public string $commission_fee = '';

    public string $suggested_price_half = '';

    public string $suggested_commission_fee = '';

    /* ============ شهود ============ */
    public string $witness_1_name = '';

    public string $witness_1_father_name = '';

    public string $witness_1_id_details = '';

    public string $witness_2_name = '';

    public string $witness_2_father_name = '';

    public string $witness_2_id_details = '';

    /* ============ فوتر ============ */
    public string $register_book_number = '';

    public string $register_page_number = '';

    /* ============ Mount ============ */
    public function mount(?int $id = null): void
    {
        if ($id) {
            $this->editId = $id;
            $this->isEditMode = true;
            $this->loadDocumentData($id);
        } else {
            $this->transaction_date = Verta::instance(now())->format('Y/m/d');
        }
        // اگر transaction_number از query string آمده باشد، خودکار پر می‌شود
        $this->refreshCalculatedAmounts();
    }

    /**
     * بارگذاری مشخصات سند از دیتابیس
     */
    private function loadDocumentData(int $id): void
    {
        $document = DB::table('documents')->where('id', $id)->whereNull('deleted_at')->first();
        if ($document === null) {
            abort(404);
        }

        $this->transaction_number = DB::table('transactions')->where('id', $document->transaction_id)->value('transaction_number') ?? '';
        $this->office_name = $document->office_name ?? '';
        $this->office_phone = $document->office_phone ?? '';
        $this->document_type = $document->document_type;
        $this->document_serial_number = $document->document_serial_number;
        $this->transaction_date = Verta::instance(Carbon::parse($document->transaction_date))->format('Y/m/d');
        $this->document_price = (string) ($document->document_price ?? '');
        $this->register_book_number = $document->register_book_number ?? '';
        $this->register_page_number = $document->register_page_number ?? '';

        $details = DB::table('document_property_details')->where('document_id', $id)->first();
        if ($details) {
            $this->property_document_type = $details->property_document_type;
            $this->property_document_number = $details->property_document_number ?? '';
            $this->property_document_date = $details->property_document_date ? Verta::instance(Carbon::parse($details->property_document_date))->format('Y/m/d') : '';
            $this->property_document_reference = $this->property_document_date.'-'.$this->property_document_number;
            $this->property_area = (string) $details->area;
            $this->property_province = $details->province_name;
            $this->property_district = $details->district_name;
            $this->property_area_details = $details->area_details ?? '';
            $this->property_type = $details->property_type;
            $this->property_room_count = (string) ($details->room_count ?? '');
            $this->property_kitchen_count = (string) ($details->kitchen_count ?? '');
            $this->property_bathroom_count = (string) ($details->bathroom_count ?? '');
            $this->property_boundary_east = $details->boundary_east;
            $this->property_boundary_west = $details->boundary_west;
            $this->property_boundary_south = $details->boundary_south;
            $this->property_boundary_north = $details->boundary_north;
        }

        foreach (DB::table('document_participants')->where('document_id', $id)->get() as $participant) {
            $prefix = $participant->role;
            foreach (['name', 'father_name', 'id_details'] as $field) {
                $property = $prefix.'_'.$field;
                if (property_exists($this, $property)) {
                    $this->{$property} = $participant->{$field} ?? '';
                }
            }
            foreach (['main_address_province', 'main_address_district', 'main_address_street', 'current_address_province', 'current_address_district', 'current_address_street'] as $field) {
                $property = $prefix.'_'.$field;
                if (property_exists($this, $property)) {
                    $this->{$property} = $participant->{$field} ?? '';
                }
            }
        }

        $contract = DB::table('document_contract_details')->where('document_id', $id)->first();
        if ($contract) {
            $this->contract_start_date = $contract->contract_start_date ? Verta::instance(Carbon::parse($contract->contract_start_date))->format('Y/m/d') : '';
            $this->contract_end_date = $contract->contract_end_date ? Verta::instance(Carbon::parse($contract->contract_end_date))->format('Y/m/d') : '';
            $this->price_in_numbers = (string) ($contract->contract_amount ?? '');
            $this->price_in_words = $contract->amount_in_words ?? '';
            $this->price_half = $contract->half_amount !== null ? (string) $contract->half_amount : '';
            $this->commission_fee = $contract->commission_amount !== null ? (string) $contract->commission_amount : '';
        }

        $this->refreshCalculatedAmounts();
    }

    /* ============ Computed ============ */
    public function isPropertyType(string $type): bool
    {
        return $this->property_type === $type;
    }

    public function isDocumentType(string $type): bool
    {
        return $this->property_document_type === $type;
    }

    /** @return Collection<int, object{transaction_number: string, deal_type: string, title: string|null}> */
    public function getAvailableTransactionsProperty(): Collection
    {
        return DB::table('transactions')
            ->leftJoin('transaction_property_snapshots as snapshots', 'snapshots.transaction_id', '=', 'transactions.id')
            ->whereNull('transactions.deleted_at')
            ->orderByDesc('transactions.transaction_date')
            ->get([
                'transactions.transaction_number',
                'transactions.deal_type',
                'snapshots.title',
            ]);
    }

    /* ============ عکس‌ها ============ */
    public function removeLandlordPhoto(): void
    {
        $this->landlord_photo = null;
    }

    public function removeTenantPhoto(): void
    {
        $this->tenant_photo = null;
    }

    public function updatedPriceInNumbers(): void
    {
        $this->refreshCalculatedAmounts();
    }

    public function updatedTransactionNumber(): void
    {
        $this->refreshCalculatedAmounts();
    }

    private function refreshCalculatedAmounts(): void
    {
        if (! is_numeric($this->price_in_numbers)) {
            if ($this->price_half === $this->suggested_price_half) {
                $this->price_half = '';
            }

            if ($this->commission_fee === $this->suggested_commission_fee) {
                $this->commission_fee = '';
            }

            $this->suggested_price_half = '';
            $this->suggested_commission_fee = '';

            return;
        }

        $amount = (float) $this->price_in_numbers;
        $dealType = DB::table('transactions')->where('transaction_number', $this->transaction_number)->value('deal_type');

        $halfSuggestion = number_format($amount / 2, 2, '.', '');
        $commissionSuggestion = number_format($dealType === 'کرایی' ? $amount / 2 : $amount * 0.015, 2, '.', '');

        if ($this->price_half === '' || $this->price_half === $this->suggested_price_half) {
            $this->price_half = $halfSuggestion;
        }

        if ($this->commission_fee === '' || $this->commission_fee === $this->suggested_commission_fee) {
            $this->commission_fee = $commissionSuggestion;
        }

        $this->suggested_price_half = $halfSuggestion;
        $this->suggested_commission_fee = $commissionSuggestion;
    }

    /* ============ Save ============ */
    public function save(): ?RedirectResponse
    {
        $this->syncPropertyDocumentFields();

        $rules = [
            'transaction_number' => ['required', 'string', 'max:50', Rule::exists('transactions', 'transaction_number')->whereNull('deleted_at')],

            'landlord_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'tenant_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',

            'office_name' => 'required|string|max:255',
            'office_phone' => ['required', 'string', 'max:50', 'regex:/^[\d۰-۹\s+()-]{8,}$/'],
            'document_type' => 'required|string|max:50',

            'document_serial_number' => 'required|string|max:80|unique:documents,document_serial_number'.($this->editId ? ','.$this->editId : ''),
            'transaction_date' => $this->jalaliDateRule(),
            'document_price' => 'nullable|numeric|min:0|max:9999999999999999.99',

            'landlord_name' => 'required|string|max:255',
            'landlord_father_name' => 'required|string|max:255',
            'landlord_id_details' => 'required|string|max:500',
            'landlord_main_address_province' => 'nullable|string|max:100',
            'landlord_main_address_district' => 'nullable|string|max:100',
            'landlord_main_address_street' => 'nullable|string|max:255',
            'landlord_current_address_province' => 'nullable|string|max:100',
            'landlord_current_address_district' => 'nullable|string|max:100',
            'landlord_current_address_street' => 'nullable|string|max:255',

            'tenant_name' => 'required|string|max:255',
            'tenant_father_name' => 'required|string|max:255',
            'tenant_id_details' => 'required|string|max:500',
            'tenant_main_address_province' => 'nullable|string|max:100',
            'tenant_main_address_district' => 'nullable|string|max:100',
            'tenant_main_address_street' => 'nullable|string|max:255',
            'tenant_current_address_province' => 'nullable|string|max:100',
            'tenant_current_address_district' => 'nullable|string|max:100',
            'tenant_current_address_street' => 'nullable|string|max:255',

            'property_document_type' => 'required|in:رسمی,عرفی',
            'property_document_number' => 'nullable|string|max:100',
            'property_document_date' => ['nullable', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail): void {
                if ($value === null || $value === '') {
                    return;
                }

                try {
                    Verta::parse($value)->toCarbon();
                } catch (\Throwable) {
                    $fail('تاریخ سند شمسی معتبر وارد کنید.');
                }
            }],
            'property_area' => 'required|numeric|min:1|max:9999999999.99',
            'property_room_count' => 'nullable|integer|min:0|max:65535',
            'property_kitchen_count' => 'nullable|integer|min:0|max:65535',
            'property_bathroom_count' => 'nullable|integer|min:0|max:65535',
            'property_province' => 'required|string|max:100',
            'property_district' => 'required|string|max:100',
            'property_area_details' => 'required|string|max:255',
            'property_type' => 'required|in:زمین,حویلی,آپارتمان',

            'property_boundary_east' => 'required|string|max:500',
            'property_boundary_west' => 'required|string|max:500',
            'property_boundary_south' => 'required|string|max:500',
            'property_boundary_north' => 'required|string|max:500',

            'contract_start_date' => $this->jalaliDateRule(),
            'contract_end_date' => $this->jalaliDateRule(),
            'price_in_numbers' => 'required|numeric|min:0|max:9999999999999999.99',
            'price_in_words' => 'required|string|max:255',
            'price_half' => 'nullable|numeric|min:0|max:9999999999999999.99',
            'commission_fee' => 'nullable|numeric|min:0|max:9999999999999999.99',

            'witness_1_name' => 'required|string|max:255',
            'witness_1_father_name' => 'required|string|max:255',
            'witness_1_id_details' => 'required|string|max:500',
            'witness_2_name' => 'required|string|max:255',
            'witness_2_father_name' => 'required|string|max:255',
            'witness_2_id_details' => 'required|string|max:500',

            'register_book_number' => 'required|string|max:50',
            'register_page_number' => 'required|string|max:50',
        ];

        $validated = $this->validate($rules, $this->messages());
        $transaction = DB::table('transactions')->where('transaction_number', $this->transaction_number)->whereNull('deleted_at')->first();

        if (! $transaction) {
            $this->addError('transaction_number', 'معامله با این شماره یافت نشد.');

            return null;
        }

        if (Verta::parse($this->contract_start_date)->toCarbon()->gt(Verta::parse($this->contract_end_date)->toCarbon())) {
            $this->addError('contract_end_date', 'تاریخ ختم باید بعد از تاریخ شروع باشد.');

            return null;
        }

        $oldParticipants = $this->editId
            ? DB::table('document_participants')->where('document_id', $this->editId)->get()->keyBy('role')
            : collect();
        $newLandlordPhoto = $this->landlord_photo?->store('documents/participants', 'public');
        $newTenantPhoto = $this->tenant_photo?->store('documents/participants', 'public');
        if ($newLandlordPhoto === false || $newTenantPhoto === false) {
            throw new RuntimeException('Unable to store document participant photo.');
        }
        $now = now();
        $contractAmount = (float) $validated['price_in_numbers'];
        $suggestedHalfAmount = $contractAmount / 2;
        $halfAmount = $validated['price_half'] ?? null;
        $commissionAmount = $validated['commission_fee'] ?? null;

        DB::transaction(function () use ($validated, $transaction, $oldParticipants, $newLandlordPhoto, $newTenantPhoto, $now, $contractAmount, $halfAmount, $commissionAmount): void {
            $documentValues = [
                'transaction_id' => $transaction->id,
                'created_by' => auth()->id(),
                'document_serial_number' => $validated['document_serial_number'],
                'document_type' => $validated['document_type'],
                'transaction_date' => Verta::parse($validated['transaction_date'])->toCarbon()->toDateString(),
                'document_price' => $validated['document_price'] !== '' ? $validated['document_price'] : null,
                'currency' => 'AFN',
                'office_name' => $validated['office_name'],
                'office_phone' => $validated['office_phone'],
                'register_book_number' => $validated['register_book_number'],
                'register_page_number' => $validated['register_page_number'],
                'updated_at' => $now,
            ];

            if ($this->editId) {
                DB::table('documents')->where('id', $this->editId)->update($documentValues);
                $documentId = $this->editId;
                DB::table('document_property_details')->where('document_id', $documentId)->delete();
                DB::table('document_participants')->where('document_id', $documentId)->delete();
                DB::table('document_contract_details')->where('document_id', $documentId)->delete();
            } else {
                $documentId = DB::table('documents')->insertGetId($documentValues + ['created_at' => $now]);
            }

            DB::table('document_property_details')->insert([
                'document_id' => $documentId,
                'property_document_type' => $validated['property_document_type'],
                'property_document_number' => $validated['property_document_number'] ?: null,
                'property_document_date' => ($validated['property_document_date'] ?? '') !== '' ? Verta::parse($validated['property_document_date'])->toCarbon()->toDateString() : null,
                'area' => $validated['property_area'],
                'province_name' => $validated['property_province'],
                'district_name' => $validated['property_district'],
                'area_details' => $validated['property_area_details'],
                'property_type' => $validated['property_type'],
                'room_count' => $this->property_room_count !== '' ? $this->property_room_count : null,
                'kitchen_count' => $this->property_kitchen_count !== '' ? $this->property_kitchen_count : null,
                'bathroom_count' => $this->property_bathroom_count !== '' ? $this->property_bathroom_count : null,
                'boundary_east' => $validated['property_boundary_east'],
                'boundary_west' => $validated['property_boundary_west'],
                'boundary_south' => $validated['property_boundary_south'],
                'boundary_north' => $validated['property_boundary_north'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $participants = [
                $this->documentParticipant('landlord', $validated, $newLandlordPhoto, $oldParticipants['landlord']->photo_path ?? null, $now),
                $this->documentParticipant('tenant', $validated, $newTenantPhoto, $oldParticipants['tenant']->photo_path ?? null, $now),
                $this->documentParticipant('witness_1', $validated, null, $oldParticipants['witness_1']->photo_path ?? null, $now),
                $this->documentParticipant('witness_2', $validated, null, $oldParticipants['witness_2']->photo_path ?? null, $now),
            ];

            foreach ($participants as $participant) {
                DB::table('document_participants')->insert($participant + ['document_id' => $documentId]);
            }

            DB::table('document_contract_details')->insert([
                'document_id' => $documentId,
                'contract_start_date' => Verta::parse($validated['contract_start_date'])->toCarbon()->toDateString(),
                'contract_end_date' => Verta::parse($validated['contract_end_date'])->toCarbon()->toDateString(),
                'contract_amount' => $contractAmount,
                'half_amount' => $halfAmount,
                'currency' => 'AFN',
                'amount_in_words' => $validated['price_in_words'],
                'commission_amount' => $commissionAmount,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        $this->price_half = $halfAmount !== null ? number_format((float) $halfAmount, 2, '.', '') : '';
        $this->commission_fee = $commissionAmount !== null ? number_format((float) $commissionAmount, 2, '.', '') : '';

        $message = $this->isEditMode
            ? 'سند با موفقیت به‌روزرسانی شد.'
            : 'سند با موفقیت ثبت شد.';

        session()->flash('success', $message);

        if (! $this->isEditMode) {
            return redirect()->route('admin.documents.index');
        }

        return null;
    }

    private function syncPropertyDocumentFields(): void
    {
        [$this->property_document_date, $this->property_document_number] = array_pad(
            explode('-', trim($this->property_document_reference), 2),
            2,
            '',
        );

        $this->property_document_date = trim($this->property_document_date);
        $this->property_document_number = trim($this->property_document_number);
    }

    /** @param 'landlord'|'tenant'|'witness_1'|'witness_2' $role
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function documentParticipant(string $role, array $validated, ?string $newPhotoPath, ?string $existingPhotoPath, CarbonInterface $now): array
    {
        $prefix = match ($role) {
            'landlord' => 'landlord',
            'tenant' => 'tenant',
            'witness_1' => 'witness_1',
            'witness_2' => 'witness_2',
        };

        return [
            'role' => $role,
            'name' => $validated[$prefix.'_name'],
            'father_name' => $validated[$prefix.'_father_name'],
            'id_details' => $validated[$prefix.'_id_details'],
            'main_address_province' => property_exists($this, $prefix.'_main_address_province') ? ($this->{$prefix.'_main_address_province'} ?: null) : null,
            'main_address_district' => property_exists($this, $prefix.'_main_address_district') ? ($this->{$prefix.'_main_address_district'} ?: null) : null,
            'main_address_street' => property_exists($this, $prefix.'_main_address_street') ? ($this->{$prefix.'_main_address_street'} ?: null) : null,
            'current_address_province' => property_exists($this, $prefix.'_current_address_province') ? ($this->{$prefix.'_current_address_province'} ?: null) : null,
            'current_address_district' => property_exists($this, $prefix.'_current_address_district') ? ($this->{$prefix.'_current_address_district'} ?: null) : null,
            'current_address_street' => property_exists($this, $prefix.'_current_address_street') ? ($this->{$prefix.'_current_address_street'} ?: null) : null,
            'photo_disk' => $newPhotoPath || $existingPhotoPath ? 'public' : null,
            'photo_path' => $newPhotoPath ?? $existingPhotoPath,
            'created_at' => $now,
            'updated_at' => $now,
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

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'transaction_number.required' => 'شماره معامله یافت نشد.',
            'office_name.required' => 'نام دفتر را وارد کنید.',
            'office_phone.required' => 'شماره تماس دفتر را وارد کنید.',
            'office_phone.regex' => 'شماره تماس دفتر معتبر وارد کنید.',
            'document_serial_number.required' => 'شماره مسلسل سند را وارد کنید.',
            'transaction_date.required' => 'تاریخ انجام معامله را وارد کنید.',
            'landlord_name.required' => 'نام کرایه‌دهنده را وارد کنید.',
            'landlord_father_name.required' => 'نام پدر کرایه‌دهنده را وارد کنید.',
            'landlord_id_details.required' => 'مشخصات تذکره کرایه‌دهنده را وارد کنید.',
            'tenant_name.required' => 'نام کرایه‌گیرنده را وارد کنید.',
            'tenant_father_name.required' => 'نام پدر کرایه‌گیرنده را وارد کنید.',
            'tenant_id_details.required' => 'مشخصات تذکره کرایه‌گیرنده را وارد کنید.',
            'property_document_type.required' => 'نوعیت سند را انتخاب کنید.',
            'property_area.required' => 'مساحت ملک را وارد کنید.',
            'property_type.required' => 'نوعیت ملک را انتخاب کنید.',
            'property_boundary_east.required' => 'حد شرقی را وارد کنید.',
            'property_boundary_west.required' => 'حد غربی را وارد کنید.',
            'property_boundary_south.required' => 'حد جنوبی را وارد کنید.',
            'property_boundary_north.required' => 'حد شمالی را وارد کنید.',
            'contract_start_date.required' => 'تاریخ شروع قرارداد را وارد کنید.',
            'contract_end_date.required' => 'تاریخ ختم قرارداد را وارد کنید.',
            'price_in_numbers.required' => 'قیمت به عدد را وارد کنید.',
            'price_in_words.required' => 'قیمت به حروف را وارد کنید.',
            'witness_1_name.required' => 'نام شاهد اول را وارد کنید.',
            'witness_1_father_name.required' => 'نام پدر شاهد اول را وارد کنید.',
            'witness_1_id_details.required' => 'مشخصات تذکره شاهد اول را وارد کنید.',
            'witness_2_name.required' => 'نام شاهد دوم را وارد کنید.',
            'witness_2_father_name.required' => 'نام پدر شاهد دوم را وارد کنید.',
            'witness_2_id_details.required' => 'مشخصات تذکره شاهد دوم را وارد کنید.',
            'register_book_number.required' => 'شماره کتاب ثبت را وارد کنید.',
            'register_page_number.required' => 'شماره صفحه را وارد کنید.',
        ];
    }

    public function render(): View
    {
        return view('livewire.admin.documents.register-document');
    }
}
