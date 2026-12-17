<div style="max-width:1100px; margin:0 auto; padding:24px;">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:22px;">
        <div>
            <h1 style="margin:0; color:var(--navy-900); font-size:22px; font-weight:950;">تذکره شهود سند</h1>
            <p style="margin:6px 0 0; color:var(--muted);">سند شماره {{ $documentId }} — تصاویر در فضای خصوصی ذخیره می‌شوند.</p>
        </div>
        <a href="{{ route('admin.documents.view', $documentId) }}" wire:navigate class="btn btn-outline">بازگشت به سند</a>
    </div>

    @if (session()->has('success'))
        <div role="status" style="padding:12px 16px; margin-bottom:16px; border-radius:10px; background:#edf8f0; color:#23633b;">{{ session('success') }}</div>
    @endif

    @if ($witnesses->isEmpty())
        <div class="card" style="padding:24px;">برای این سند هنوز اطلاعات شاهد ثبت نشده است.</div>
    @else
        <form wire:submit="save">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:18px;">
                @foreach ($witnesses as $witness)
                    <section class="card" wire:key="witness-identity-{{ $witness->id }}" style="padding:22px;">
                        <h2 style="margin:0 0 6px; color:var(--navy-900); font-size:17px;">{{ $witness->role === 'witness_1' ? 'شاهد اول' : 'شاهد دوم' }}</h2>
                        <div style="margin-bottom:18px; color:var(--muted);">{{ $witness->name }}{{ $witness->father_name ? '، ولد '.$witness->father_name : '' }}</div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                            @foreach (['front' => 'روی تذکره', 'back' => 'پشت تذکره'] as $side => $sideLabel)
                                <div wire:key="witness-{{ $witness->id }}-{{ $side }}">
                                    <label style="display:block; margin-bottom:8px; font-weight:800;">{{ $sideLabel }}</label>
                                    @php($upload = $identityUploads[$witness->role][$side] ?? null)
                                    @if ($upload)
                                        <img src="{{ $upload->temporaryUrl() }}" alt="پیش‌نمایش {{ $sideLabel }}" style="width:100%; height:150px; object-fit:contain; border:1px solid #dce3e9; border-radius:8px; margin-bottom:8px;">
                                    @elseif ($witness->{'identity_'.$side.'_path'})
                                        <a href="{{ route('admin.identity-images.image', ['source' => 'documents', 'parentId' => $documentId, 'role' => $witness->role, 'side' => $side]) }}" target="_blank" rel="noopener" style="display:block; margin-bottom:8px;">
                                            <img src="{{ route('admin.identity-images.image', ['source' => 'documents', 'parentId' => $documentId, 'role' => $witness->role, 'side' => $side]) }}" alt="{{ $sideLabel }} {{ $witness->name }}" style="width:100%; height:150px; object-fit:contain; border:1px solid #dce3e9; border-radius:8px;">
                                        </a>
                                    @else
                                        <div style="height:150px; display:grid; place-items:center; color:var(--muted); border:1px dashed #cbd5de; border-radius:8px; margin-bottom:8px;">تصویر ثبت نشده</div>
                                    @endif

                                    <input type="file" accept=".jpg,.jpeg,.png,.webp" wire:model="identityUploads.{{ $witness->role }}.{{ $side }}" aria-label="بارگذاری {{ $sideLabel }} {{ $witness->name }}">
                                    @error('identityUploads.'.$witness->role.'.'.$side) <div style="margin-top:5px; color:#c0392b; font-size:12px;">{{ $message }}</div> @enderror
                                    @if ($witness->{'identity_'.$side.'_path'})
                                        <button type="button" wire:click="deleteIdentityImage('{{ $witness->role }}', '{{ $side }}')" wire:confirm="این تصویر تذکره حذف شود؟" style="margin-top:8px; border:0; background:#a93226; color:#fff; border-radius:7px; padding:7px 10px; cursor:pointer;">حذف تصویر</button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if ($witness->identity_front_path || $witness->identity_back_path)
                            <a href="{{ route('admin.identity-images.print', ['source' => 'documents', 'parentId' => $documentId, 'role' => $witness->role]) }}" target="_blank" rel="noopener" class="btn btn-secondary" style="display:inline-flex; margin-top:16px;">چاپ تذکره</a>
                        @endif
                    </section>
                @endforeach
            </div>

            <div style="display:flex; justify-content:center; padding:22px 0;">
                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary" style="padding:12px 28px;">ذخیره تغییرات تذکره شهود</button>
            </div>
        </form>
    @endif
</div>
