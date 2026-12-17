<?php

use App\Livewire\Admin\Documents\DocumentWitnessIdentityManager;
use App\Livewire\Admin\Transactions\TransactionForm;
use App\Models\User;
use Database\Seeders\AfghanistanLocationSeeder;
use Database\Seeders\RealEstateSampleSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('manages witness identity images through the separate document identity screen', function () {
    Storage::fake('local');
    Storage::fake('public');
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();
    $documentId = (int) DB::table('documents')->where('document_serial_number', 'SAMPLE-DOC-001')->value('id');
    $front = UploadedFile::fake()->createWithContent('witness-front.jpg', file_get_contents(public_path('images/h1.jpg')));

    Livewire::actingAs($user)
        ->test(DocumentWitnessIdentityManager::class, ['id' => $documentId])
        ->set('identityUploads.witness_1.front', $front)
        ->call('save')
        ->assertHasNoErrors();

    $witness = DB::table('document_participants')->where('document_id', $documentId)->where('role', 'witness_1')->first();
    expect($witness->identity_front_disk)->toBe('local')
        ->and(Storage::disk('local')->exists($witness->identity_front_path))->toBeTrue()
        ->and(Storage::disk('public')->exists($witness->identity_front_path))->toBeFalse();

    $this->get(route('admin.identity-images.image', ['source' => 'documents', 'parentId' => $documentId, 'role' => 'witness_1', 'side' => 'front']))
        ->assertOk()
        ->assertHeader('Cache-Control', 'max-age=0, no-store, private');

    $this->get(route('admin.identity-images.print', ['source' => 'documents', 'parentId' => $documentId, 'role' => 'witness_1']))
        ->assertOk()
        ->assertSee('شاهد اول')
        ->assertSee($witness->name);

    Livewire::actingAs($user)
        ->test(DocumentWitnessIdentityManager::class, ['id' => $documentId])
        ->call('deleteIdentityImage', 'witness_1', 'front');

    expect(DB::table('document_participants')->where('id', $witness->id)->value('identity_front_path'))->toBeNull()
        ->and(Storage::disk('local')->exists($witness->identity_front_path))->toBeFalse();
});

it('shows tazkira upload controls for the parties in purchase transactions', function () {
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    Livewire::actingAs($user)
        ->test(TransactionForm::class)
        ->set('deal_type', 'خرید')
        ->assertSee('فروشنده ملک')
        ->assertSee('خریدار')
        ->assertSee('تصاویر تذکره طرفین')
        ->assertSee('identityUploads.current_owner.front', false)
        ->assertSee('identityUploads.previous_owner.back', false);
});

it('requires authentication before an identity image can be viewed', function () {
    $this->get(route('admin.identity-images.image', ['source' => 'documents', 'parentId' => 1, 'role' => 'witness_1', 'side' => 'front']))
        ->assertRedirect(route('login'));
});

it('forbids an authenticated non-administrator from identity image routes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.identity-images.image', ['source' => 'documents', 'parentId' => 1, 'role' => 'witness_1', 'side' => 'front']))
        ->assertForbidden();
});

it('denies Livewire identity actions to authenticated non-administrators', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(DocumentWitnessIdentityManager::class, ['id' => 1])
        ->assertForbidden();
});
