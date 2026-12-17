<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use stdClass;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IdentityImageController extends Controller
{
    public function image(string $source, int $parentId, string $role, string $side): StreamedResponse
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        abort_unless(in_array($side, ['front', 'back'], true), 404);

        $participant = $this->participant($source, $parentId, $role);
        $path = $participant->{'identity_'.$side.'_path'};
        abort_unless(is_string($path) && $path !== '' && Storage::disk('local')->exists($path), 404);

        $mimeType = Storage::disk('local')->mimeType($path);
        abort_unless(in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return Storage::disk('local')->response($path, basename($path), [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    public function print(string $source, int $parentId, string $role): View
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        $participant = $this->participant($source, $parentId, $role);
        $images = [];

        foreach (['front' => 'روی تذکره', 'back' => 'پشت تذکره'] as $side => $label) {
            if ($participant->{'identity_'.$side.'_path'}) {
                $images[] = [
                    'label' => $label,
                    'url' => route('admin.identity-images.image', [$source, $parentId, $role, $side]),
                ];
            }
        }

        abort_if($images === [], 404);

        return view('admin.identity-print', [
            'participantName' => $participant->name,
            'participantRole' => $this->roleLabel($source, $role),
            'images' => $images,
        ]);
    }

    private function participant(string $source, int $parentId, string $role): stdClass
    {
        [$table, $foreignKey, $parentTable, $roles] = match ($source) {
            'transactions' => ['transaction_participants', 'transaction_id', 'transactions', ['current_owner', 'previous_owner', 'landlord', 'tenant', 'owner', 'recipient']],
            'documents' => ['document_participants', 'document_id', 'documents', ['witness_1', 'witness_2']],
            default => abort(404),
        };

        abort_unless(in_array($role, $roles, true), 404);
        abort_unless(DB::table($parentTable)->where('id', $parentId)->whereNull('deleted_at')->exists(), 404);

        return DB::table($table)
            ->where($foreignKey, $parentId)
            ->where('role', $role)
            ->first() ?? abort(404);
    }

    private function roleLabel(string $source, string $role): string
    {
        return match ([$source, $role]) {
            ['transactions', 'current_owner'] => 'فروشنده / مالک',
            ['transactions', 'previous_owner'] => 'خریدار',
            ['transactions', 'landlord'] => 'کرایه‌دهنده',
            ['transactions', 'tenant'] => 'کرایه‌گیرنده',
            ['transactions', 'owner'] => 'مالک بیع وفا',
            ['transactions', 'recipient'] => 'گیرنده بیع وفا',
            ['documents', 'witness_1'] => 'شاهد اول',
            ['documents', 'witness_2'] => 'شاهد دوم',
            default => 'طرف معامله',
        };
    }
}
