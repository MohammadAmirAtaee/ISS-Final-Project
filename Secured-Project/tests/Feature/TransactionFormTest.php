<?php

use App\Livewire\Admin\Transactions\IncomeList;
use App\Livewire\Admin\Transactions\ShowTransaction;
use App\Livewire\Admin\Transactions\TransactionForm;
use App\Models\User;
use Database\Seeders\AfghanistanLocationSeeder;
use Database\Seeders\RealEstateSampleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('stores transaction fields, snapshot features and participants in relational tables', function () {
    Storage::fake('local');
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
    $property = DB::table('properties')->where('deal_type', 'فروشی')->whereNotNull('rooms')->first();
    $province = DB::table('districts')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('districts.id', $property->district_id)->value('provinces.name');
    $feature = DB::table('features')->where('is_active', true)->value('name');
    $nextTransactionId = (int) DB::table('transactions')->max('id') + 1;
    $legacyCodeCollision = 'URO-1405-'.str_pad((string) $nextTransactionId, 6, '0', STR_PAD_LEFT);
    $existingTransactionId = DB::table('transactions')->orderBy('id')->value('id');
    DB::table('transactions')->where('id', $existingTransactionId)->update(['transaction_number' => $legacyCodeCollision]);

    Livewire::test(TransactionForm::class)
        ->assertDontSee('قیمت قابل مذاکره است')
        ->set('deal_type', 'فروشی')
        ->set('status', 'progress')
        ->set('deed_type', $property->deed_type)
        ->set('transaction_date', '1405/07/02')
        ->set('commission', '15000')
        ->set('title', 'فرم تست ملک')
        ->set('property_category', $property->property_category)
        ->set('area', '120')
        ->set('area_unit', 'biswa')
        ->set('floors', '2')
        ->set('rooms', '3')
        ->set('floor_number', '')
        ->set('bathrooms', '1')
        ->set('toilets', '1')
        ->set('price', '1000000')
        ->set('price_words', 'یک میلیون')
        ->set('province', $province)
        ->set('district', (string) $property->district_id)
        ->set('station', 'ایستگاه تست')
        ->set('address', 'آدرس تست')
        ->set('features', [$feature])
        ->set('details', 'شرح آزمایشی')
        ->set('current_owner_name', 'فروشنده تست')
        ->set('current_owner_phone', '0700000000')
        ->set('previous_owner_name', 'خریدار تست')
        ->set('previous_owner_phone', '0700000001')
        ->set('identityUploads.current_owner.front', UploadedFile::fake()->createWithContent('seller-front.jpg', file_get_contents(public_path('images/h1.jpg'))))
        ->set('identityUploads.current_owner.back', UploadedFile::fake()->createWithContent('seller-back.jpg', file_get_contents(public_path('images/h2.jpg'))))
        ->call('save')
        ->assertHasNoErrors()
        ->assertSee('کد معامله: '.$legacyCodeCollision.'-01');

    $transaction = DB::table('transactions')->orderByDesc('id')->first();
    $commissionIncome = DB::table('income_entries')->where('transaction_id', $transaction->id)->first();
    $snapshot = DB::table('transaction_property_snapshots')->where('transaction_id', $transaction->id)->first();
    $seller = DB::table('transaction_participants')->where('transaction_id', $transaction->id)->where('role', 'current_owner')->first();
    expect($transaction->status)->toBe('progress')
        ->and($transaction->transaction_number)->toBe($legacyCodeCollision.'-01')
        ->and((float) $transaction->price_amount)->toBe(1000000.0)
        ->and((bool) $transaction->price_negotiable)->toBeFalse()
        ->and($snapshot->title)->toBe('فرم تست ملک')
        ->and($snapshot->area_unit)->toBe('biswa')
        ->and((float) $snapshot->area_sqm)->toBe(12000.0)
        ->and($commissionIncome)->not->toBeNull()
        ->and((float) $commissionIncome->amount)->toBe(15000.0)
        ->and($commissionIncome->income_date)->toBe($transaction->transaction_date)
        ->and($commissionIncome->purpose)->toBe('commission')
        ->and($seller->identity_front_disk)->toBe('local')
        ->and(Storage::disk('local')->exists($seller->identity_front_path))->toBeTrue()
        ->and(Storage::disk('local')->exists($seller->identity_back_path))->toBeTrue()
        ->and(DB::table('transaction_property_snapshot_features')->where('snapshot_id', $snapshot->id)->value('feature_name'))->toBe($feature)
        ->and(DB::table('transaction_participants')->where('transaction_id', $transaction->id)->where('role', 'current_owner')->value('name'))->toBe('فروشنده تست');

    Livewire::test(IncomeList::class)
        ->assertSee($transaction->transaction_number)
        ->assertSee('کمیسیون دفتر بابت معامله فروشی')
        ->call('openEditModal', $commissionIncome->id)
        ->assertSet('linkedTransaction.code', $transaction->transaction_number)
        ->set('amount', '18000')
        ->set('for', 'تغییر غیرمجاز دلیل')
        ->call('save')
        ->assertHasNoErrors();

    expect((float) DB::table('income_entries')->where('id', $commissionIncome->id)->value('amount'))->toBe(18000.0)
        ->and(DB::table('income_entries')->where('id', $commissionIncome->id)->value('purpose'))->toBe('commission');

    Livewire::test(ShowTransaction::class, ['id' => $transaction->id])
        ->assertDontSee('قابل مذاکره')
        ->assertSee('تصاویر تذکره طرفین')
        ->assertSee('چاپ تذکره');

    Livewire::test(TransactionForm::class, ['id' => $transaction->id])
        ->assertSet('identityPaths.current_owner.front', $seller->identity_front_path)
        ->call('deleteIdentityImage', 'current_owner', 'front')
        ->set('area', '')
        ->call('save')
        ->assertHasNoErrors();

    expect(DB::table('transaction_participants')->where('transaction_id', $transaction->id)->where('role', 'current_owner')->value('identity_front_path'))->toBeNull()
        ->and(Storage::disk('local')->exists($seller->identity_front_path))->toBeFalse()
        ->and(DB::table('transaction_property_snapshots')->where('transaction_id', $transaction->id)->value('area'))->toBeNull()
        ->and(DB::table('transaction_property_snapshots')->where('transaction_id', $transaction->id)->value('area_sqm'))->toBeNull();

    Livewire::test(IncomeList::class)->call('delete', $commissionIncome->id);

    expect(DB::table('income_entries')->where('transaction_id', $transaction->id)->exists())->toBeFalse()
        ->and(DB::table('transactions')->where('id', $transaction->id)->value('commission_income_deleted_at'))->not->toBeNull();

    Livewire::test(TransactionForm::class, ['id' => $transaction->id])
        ->call('save')
        ->assertHasNoErrors();

    expect(DB::table('income_entries')->where('transaction_id', $transaction->id)->exists())->toBeFalse();
});

it('excludes buyback rent from the transaction balance', function () {
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
    $transactionId = (int) DB::table('transactions')->whereNotNull('transaction_number')->value('id');

    DB::table('transactions')->where('id', $transactionId)->update([
        'deal_type' => 'بیع وفا',
        'price_amount' => 1000000,
        'mortgage_amount' => 250000,
    ]);
    DB::table('transaction_payments')->where('transaction_id', $transactionId)->delete();

    Livewire::test(TransactionForm::class)
        ->set('deal_type', 'بیع وفا')
        ->set('price', '1000000')
        ->set('mortgage_rent', '250000')
        ->set('paid_amount', '200000')
        ->call('calculateRemaining')
        ->assertSet('remaining_amount', '800000');

    Livewire::test(ShowTransaction::class, ['id' => $transactionId])
        ->assertSet('transaction.remaining_amount', '1,000,000');
});
