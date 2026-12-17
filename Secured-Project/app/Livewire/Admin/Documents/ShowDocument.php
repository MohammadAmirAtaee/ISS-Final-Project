<?php

namespace App\Livewire\Admin\Documents;

use Hekmatinasser\Verta\Verta;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('مشاهده سند | راهنمای معاملات عروج')]
class ShowDocument extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    public ?int $documentId = null;

    public bool $autoPrint = false;

    public string $office_name = '';

    public string $office_phone = '';

    public string $document_type = '';

    public string $document_serial_number = '';

    public string $transaction_date = '';

    public string $document_price = '';

    public string $transaction_number = '';

    public string $landlord_name = '';

    public string $landlord_father_name = '';

    public string $landlord_id_details = '';

    public string $landlord_main_address_province = '';

    public string $landlord_main_address_district = '';

    public string $landlord_main_address_street = '';

    public string $landlord_current_address_province = '';

    public string $landlord_current_address_district = '';

    public string $landlord_current_address_street = '';

    public string $tenant_name = '';

    public string $tenant_father_name = '';

    public string $tenant_id_details = '';

    public string $tenant_main_address_province = '';

    public string $tenant_main_address_district = '';

    public string $tenant_main_address_street = '';

    public string $tenant_current_address_province = '';

    public string $tenant_current_address_district = '';

    public string $tenant_current_address_street = '';

    public string $property_document_type = '';

    public string $property_document_number_and_date = '';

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

    public string $contract_start_date = '';

    public string $contract_end_date = '';

    public string $price_in_numbers = '';

    public string $price_in_words = '';

    public string $price_half = '';

    public string $commission_fee = '';

    public string $witness_1_name = '';

    public string $witness_1_father_name = '';

    public string $witness_1_id_details = '';

    public string $witness_2_name = '';

    public string $witness_2_father_name = '';

    public string $witness_2_id_details = '';

    public string $register_book_number = '';

    public string $register_page_number = '';

    public function mount(int $id): void
    {
        $this->documentId = $id;
        $this->autoPrint = request()->boolean('print');
        $document = DB::table('documents')->where('id', $id)->whereNull('deleted_at')->first();
        if ($document === null) {
            abort(404);
        }
        $this->transaction_number = DB::table('transactions')->where('id', $document->transaction_id)->value('transaction_number') ?? '';
        $this->document_type = $document->document_type;
        $this->document_serial_number = $document->document_serial_number;
        $this->transaction_date = Verta::enToFaNumbers(Verta::instance($document->transaction_date)->format('Y/m/d'));
        $this->document_price = (string) ($document->document_price ?? '');
        $this->office_name = $document->office_name ?? '';
        $this->office_phone = $document->office_phone ?? '';
        $this->register_book_number = $document->register_book_number ?? '';
        $this->register_page_number = $document->register_page_number ?? '';
        $details = DB::table('document_property_details')->where('document_id', $id)->first();
        if ($details) {
            foreach (['property_document_type' => 'property_document_type', 'property_area' => 'area', 'property_province' => 'province_name', 'property_district' => 'district_name', 'property_area_details' => 'area_details', 'property_type' => 'property_type', 'property_room_count' => 'room_count', 'property_kitchen_count' => 'kitchen_count', 'property_bathroom_count' => 'bathroom_count', 'property_boundary_east' => 'boundary_east', 'property_boundary_west' => 'boundary_west', 'property_boundary_south' => 'boundary_south', 'property_boundary_north' => 'boundary_north'] as $property => $column) {
                $this->{$property} = (string) ($details->{$column} ?? '');
            }
            $docDate = $details->property_document_date ? Verta::enToFaNumbers(Verta::instance($details->property_document_date)->format('Y/m/d')) : '';
            $this->property_document_number_and_date = trim(($details->property_document_number ?? '').' '.$docDate);
        }
        $prefixes = ['landlord', 'tenant', 'witness_1', 'witness_2'];
        foreach (DB::table('document_participants')->where('document_id', $id)->get() as $person) {
            if (! in_array($person->role, $prefixes, true)) {
                continue;
            }
            foreach (['name', 'father_name', 'id_details', 'main_address_province', 'main_address_district', 'main_address_street', 'current_address_province', 'current_address_district', 'current_address_street'] as $field) {
                $property = $person->role.'_'.$field;
                if (property_exists($this, $property)) {
                    $this->{$property} = (string) ($person->{$field} ?? '');
                }
            }
        }
        $contract = DB::table('document_contract_details')->where('document_id', $id)->first();
        if ($contract) {
            $this->contract_start_date = $contract->contract_start_date ? Verta::enToFaNumbers(Verta::instance($contract->contract_start_date)->format('Y/m/d')) : '';
            $this->contract_end_date = $contract->contract_end_date ? Verta::enToFaNumbers(Verta::instance($contract->contract_end_date)->format('Y/m/d')) : '';
            $this->price_in_numbers = (string) ($contract->contract_amount ?? '');
            $this->price_in_words = $contract->amount_in_words ?? '';
            $this->price_half = (string) ($contract->half_amount ?? '');
            $this->commission_fee = (string) ($contract->commission_amount ?? '');
        }
    }

    public function render(): View
    {
        return view('livewire.admin.documents.show-document');
    }
}
