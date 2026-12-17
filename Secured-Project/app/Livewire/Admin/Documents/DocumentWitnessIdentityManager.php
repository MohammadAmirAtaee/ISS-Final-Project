<?php

namespace App\Livewire\Admin\Documents;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('تذکره شهود سند | رهنمای معاملات عروج')]
class DocumentWitnessIdentityManager extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    public int $documentId;

    /** @var array<string, array<string, TemporaryUploadedFile|null>> */
    public array $identityUploads = [];

    public function mount(int $id): void
    {
        abort_unless(DB::table('documents')->where('id', $id)->whereNull('deleted_at')->exists(), 404);
        $this->documentId = $id;
    }

    public function save(): void
    {
        $roles = $this->witnesses()->keyBy('role');
        $rules = [];

        foreach ($roles->keys() as $role) {
            foreach (['front', 'back'] as $side) {
                $rules["identityUploads.{$role}.{$side}"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
            }
        }

        $this->validate($rules, [
            'identityUploads.*.*.image' => 'فایل تذکره باید تصویر باشد.',
            'identityUploads.*.*.mimes' => 'فرمت تذکره باید JPG، PNG یا WebP باشد.',
            'identityUploads.*.*.max' => 'حجم هر تصویر تذکره حداکثر ۵ مگابایت باشد.',
        ]);

        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use ($roles, &$newPaths, &$oldPaths): void {
                foreach ($roles as $role => $participant) {
                    foreach (['front', 'back'] as $side) {
                        $upload = $this->identityUploads[$role][$side] ?? null;
                        if (! $upload instanceof TemporaryUploadedFile) {
                            continue;
                        }

                        $path = $upload->store("identities/documents/{$this->documentId}", 'local');
                        if (! is_string($path)) {
                            throw new \RuntimeException('تذکره ذخیره نشد.');
                        }

                        $newPaths[] = $path;
                        $oldPath = $participant->{'identity_'.$side.'_path'};
                        if (is_string($oldPath) && $oldPath !== '') {
                            $oldPaths[] = $oldPath;
                        }

                        DB::table('document_participants')->where('id', $participant->id)->update([
                            "identity_{$side}_disk" => 'local',
                            "identity_{$side}_path" => $path,
                            'updated_at' => now(),
                        ]);
                    }
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPaths);
            throw $exception;
        }

        Storage::disk('local')->delete($oldPaths);
        $this->identityUploads = [];
        session()->flash('success', 'تصویرهای تذکره شهود ذخیره شد.');
    }

    public function deleteIdentityImage(string $role, string $side): void
    {
        abort_unless(in_array($role, ['witness_1', 'witness_2'], true) && in_array($side, ['front', 'back'], true), 404);

        $participant = DB::table('document_participants')->where('document_id', $this->documentId)->where('role', $role)->first();
        if ($participant === null) {
            abort(404);
        }

        $path = $participant->{'identity_'.$side.'_path'};
        DB::table('document_participants')->where('id', $participant->id)->update([
            "identity_{$side}_disk" => null,
            "identity_{$side}_path" => null,
            'updated_at' => now(),
        ]);

        if (is_string($path) && $path !== '') {
            Storage::disk('local')->delete($path);
        }

        unset($this->identityUploads[$role][$side]);
        session()->flash('success', 'تصویر تذکره حذف شد.');
    }

    /** @return Collection<int, \stdClass> */
    private function witnesses(): Collection
    {
        return DB::table('document_participants')
            ->where('document_id', $this->documentId)
            ->whereIn('role', ['witness_1', 'witness_2'])
            ->orderBy('role')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.admin.documents.document-witness-identity-manager', [
            'witnesses' => $this->witnesses(),
        ]);
    }
}
