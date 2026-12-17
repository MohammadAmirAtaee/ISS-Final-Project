<?php

use App\Http\Controllers\Admin\IdentityImageController;
use App\Http\Middleware\EnsureAdministrator;
/*
|--------------------------------------------------------------------------
| Admin Components
|--------------------------------------------------------------------------
*/
use App\Livewire\Admin\Backup\BackupManager;
use App\Livewire\Admin\Dashboard\Overview;
use App\Livewire\Admin\Documents\DocumentList;
use App\Livewire\Admin\Documents\DocumentWitnessIdentityManager;
use App\Livewire\Admin\Documents\RegisterDocument;
use App\Livewire\Admin\Documents\ShowDocument;
use App\Livewire\Admin\Properties\PropertyForm;
use App\Livewire\Admin\Properties\PropertyList;
use App\Livewire\Admin\Properties\ShowProperty;
use App\Livewire\Admin\Settings\BrandSettings;
use App\Livewire\Admin\Statistics\StatisticsOverview;
use App\Livewire\Admin\Transactions\BailList;
use App\Livewire\Admin\Transactions\ExpenseList;
use App\Livewire\Admin\Transactions\IncomeList;
use App\Livewire\Admin\Transactions\PurchaseList;
use App\Livewire\Admin\Transactions\RentList;
use App\Livewire\Admin\Transactions\SalesList;
use App\Livewire\Admin\Transactions\ShowTransaction;
use App\Livewire\Admin\Transactions\TransactionForm;
use App\Livewire\Public\AboutPage;
use App\Livewire\Public\ContactPage;
use App\Livewire\Public\Home\HomePage;
use App\Livewire\Public\Properties\MortgageList;
use App\Livewire\Public\Properties\PropertyDetail;
use App\Livewire\Public\Properties\PropertyIndex;
use App\Livewire\Public\Properties\SaleList;
use App\Livewire\Public\Register\RegisterProperty;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes — سایت عمومی
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/contact', ContactPage::class)->name('contact');

Route::prefix('properties')->name('properties.')->group(function () {
    Route::get('/', PropertyIndex::class)->name('index');
    Route::get('/rent', App\Livewire\Public\Properties\RentList::class)->name('rent');
    Route::get('/mortgage', MortgageList::class)->name('mortgage');
    Route::get('/sale', SaleList::class)->name('sale');
    Route::get('/{id}', PropertyDetail::class)->name('show');
});

Route::get('/register-property', RegisterProperty::class)->name('register-property');

/*
|--------------------------------------------------------------------------
| Admin Routes — پنل مدیریت
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', EnsureAdministrator::class])->prefix('admin')->name('admin.')->group(function () {

    // ============ نمای کلی ============
    Route::get('/', Overview::class)->name('dashboard');

    // ============ املاک (ثبت ملک — بدون معامله) ============
    Route::prefix('properties')->name('properties.')->group(function () {
        Route::get('/', PropertyList::class)->name('list');
        Route::get('/create', PropertyForm::class)->name('create');
        Route::get('/{id}/edit', PropertyForm::class)->name('edit');
        Route::get('/{id}/view', ShowProperty::class)->name('view');
    });

    // ============ معاملات (ثبت معامله — خرید/فروش/کرایه/بیع وفا) ============
    Route::prefix('transactions')->name('transactions.')->group(function () {

        // لیست‌ها
        Route::get('/purchase', PurchaseList::class)->name('purchase');
        Route::get('/sales', SalesList::class)->name('sales');
        Route::get('/rent', RentList::class)->name('rent');
        Route::get('/bail', BailList::class)->name('bail');

        // فرم ثبت/ویرایش معامله (مشترک)
        Route::get('/create', TransactionForm::class)->name('create');
        Route::get('/{id}/edit', TransactionForm::class)->name('edit');
        Route::get('/{id}/view', ShowTransaction::class)->name('view');
    });

    Route::get('/identity-images/{source}/{parentId}/{role}/print', [IdentityImageController::class, 'print'])->name('identity-images.print');
    Route::get('/identity-images/{source}/{parentId}/{role}/{side}', [IdentityImageController::class, 'image'])->name('identity-images.image');

    // ============ مالی ============
    Route::get('/expenses', ExpenseList::class)->name('expenses');
    Route::get('/income', IncomeList::class)->name('income');

    // ============ اسناد ============
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', DocumentList::class)->name('index');
        Route::get('/register', RegisterDocument::class)->name('register');
        Route::get('/{id}/edit', RegisterDocument::class)->name('edit');
        Route::get('/{id}/view', ShowDocument::class)->name('view');
        Route::get('/{id}/witness-identities', DocumentWitnessIdentityManager::class)->name('witness-identities');
    });

    // ============ آمار ============
    Route::get('/statistics', StatisticsOverview::class)->name('statistics');

    // ============ تنظیمات برند ============
    Route::get('/settings', BrandSettings::class)->name('settings');

    // ============ بکاپ ============
    Route::get('/backup', BackupManager::class)->name('backup');

});
