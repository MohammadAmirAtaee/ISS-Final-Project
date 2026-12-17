<div>
    <section class="tab-content active" id="tab-backup">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-database"></i> مدیریت بکاپ</h3>
            </div>

            <div class="backup-area" style="display:flex; flex-direction:column; gap:16px; max-width:480px; padding:20px;">

                {{-- دکمه گرفتن بکاپ --}}
                <button
                    class="btn btn-secondary"
                    type="button"
                    wire:click="createBackup"
                    title="این عملیات بعداً توسط Laravel پیاده‌سازی می‌شود"
                    style="align-self:flex-start;"
                >
                    <i class="fas fa-cloud-upload-alt"></i> گرفتن بکاپ
                </button>

                {{-- فایل بکاپ --}}
                <div class="form-group">
                    <label>افزودن بکاپ (فایل JSON)</label>
                    <input
                        type="file"
                        wire:model="backupFile"
                        accept=".json"
                    />
                    @error('backupFile')
                        <span style="color:#c0392b; font-size:12px;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- موقعیت ذخیره --}}
                <div class="form-group">
                    <label>موقعیت فایل بکاپ</label>
                    <input
                        type="text"
                        wire:model="backupLocation"
                        placeholder="مسیر ذخیره ..."
                    />
                    @error('backupLocation')
                        <span style="color:#c0392b; font-size:12px;">{{ $message }}</span>
                    @enderror

                    @if($statusMessage)
                        <small style="display:block; margin-top:6px; color:#667789;">
                            {{ $statusMessage }}
                        </small>
                    @else
                        <small style="display:block; margin-top:6px; color:#667789;">
                            عملیات بکاپ در نسخه Backend توسط Laravel انجام خواهد شد.
                        </small>
                    @endif
                </div>

                {{-- دکمه ذخیره --}}
                <button
                    class="btn btn-primary"
                    type="button"
                    wire:click="saveBackup"
                    title="این عملیات بعداً توسط Laravel پیاده‌سازی می‌شود"
                    style="align-self:flex-start;"
                >
                    <i class="fas fa-save"></i> ذخیره بکاپ
                </button>

            </div>
        </div>
    </section>
</div>