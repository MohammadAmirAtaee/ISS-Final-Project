<?php

namespace App\Livewire\Admin\Backup;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('بکاپ | راهنمای معاملات عروج')]
class BackupManager extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    /**
     * فایل بکاپ JSON
     */
    public ?TemporaryUploadedFile $backupFile = null;

    /**
     * موقعیت ذخیره بکاپ
     */
    public string $backupLocation = '';

    /**
     * پیام وضعیت
     */
    public string $statusMessage = '';

    /**
     * اعتبارسنجی فایل بکاپ
     */
    public function updatedBackupFile(): void
    {
        $this->validate([
            'backupFile' => 'required|file|mimes:json|max:10240', // حداکثر ۱۰MB
        ]);

        $this->statusMessage = 'فایل برای ارسال به Backend انتخاب شد.';
    }

    /**
     * گرفتن بکاپ (فعلاً UI — بعداً پیاده‌سازی می‌شود)
     */
    public function createBackup(): void
    {
        // TODO: بعداً با یک Job پیاده‌سازی می‌شود
        $this->statusMessage = 'دریافت بکاپ بعداً توسط Laravel پیاده‌سازی می‌شود.';
    }

    /**
     * ذخیره بکاپ (فعلاً UI)
     */
    public function saveBackup(): void
    {
        $this->validate([
            'backupFile' => 'required|file|mimes:json|max:10240',
            'backupLocation' => 'required|string|max:255',
        ]);

        // TODO: بعداً ذخیره واقعی
        $this->statusMessage = 'بکاپ بعداً توسط Laravel ذخیره می‌شود.';
    }

    public function render(): View
    {
        return view('livewire.admin.backup.backup-manager');
    }
}
