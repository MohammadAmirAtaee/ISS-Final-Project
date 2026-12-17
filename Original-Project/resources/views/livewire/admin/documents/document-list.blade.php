@php
    use Carbon\Carbon;
    use Hekmatinasser\Verta\Verta;
@endphp

<div>
    <section class="tab-content active" id="tab-documents">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-folder-open"></i> اسناد</h3>
                <div class="flex-center">
                    <span class="count-badge">{{ $filteredDocuments->total() }}</span>
                    <a class="btn btn-primary" href="{{ route('admin.documents.register') }}" wire:navigate>
                        <i class="fas fa-plus"></i> افزودن سند
                    </a>
                </div>
            </div>

            {{-- کارت آخرین تاریخ ثبت --}}
            <div class="stats-grid" style="margin-bottom:20px;">
                <div class="stat-item" style="border-right-color:#d4a843;">
                    <span class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </span>
                    <div class="stat-num" style="font-size:1.6rem;">
                        {{ $this->lastDocumentDate ?? '—' }}
                    </div>
                    <div class="stat-label">آخرین تاریخ ثبت سند</div>
                    <div class="stat-sub">شمسی</div>
                </div>
            </div>

            {{-- ⭐ جستجوی چندگانه --}}
            <div class="filter-group" style="margin-bottom:14px;">
                <div style="flex:1; position:relative; min-width:280px;">
                    <input
                        type="search"
                        wire:model.live.debounce.250ms="search"
                        placeholder="🔍 جستجو در شماره معامله، شماره سند، عنوان، نام کرایه‌دهنده یا کرایه‌گیرنده..."
                        style="width:100%; padding:10px 16px 10px 44px; border:1.5px solid #e2e9ef; border-radius:30px; background:#f9fafb; font-size:14px; outline:none; transition:all 0.2s;"
                        onfocus="this.style.borderColor='#d4a843'; this.style.background='#fff';"
                        onblur="this.style.borderColor='#e2e9ef'; this.style.background='#f9fafb';"
                    />
                    <i class="fas fa-search" style="position:absolute; right:16px; top:50%; transform:translateY(-50%); color:#8b98a8; font-size:14px; pointer-events:none;"></i>

                    {{-- دکمه پاک کردن جستجو --}}
                    @if($search !== '')
                        <button
                            type="button"
                            wire:click="$set('search', '')"
                            style="position:absolute; left:12px; top:50%; transform:translateY(-50%); background:#e2e9ef; border:none; width:24px; height:24px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#667789; font-size:12px;"
                            title="پاک کردن جستجو"
                        >
                            ×
                        </button>
                    @endif
                </div>
            </div>

            {{-- ⭐ فیلتر کتگوری + تاریخ --}}
            <div class="filter-group">
                <label>فلتر:</label>

                {{-- کتگوری --}}
                <select wire:model.live="category">
                    <option value="all">همه دسته‌ها</option>
                    <option value="purchase">خرید</option>
                    <option value="sales">فروش</option>
                    <option value="rent">کرایه</option>
                    <option value="bail">بیع وفا</option>
                </select>

                {{-- سال --}}
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">سال:</span>
                    <input
                        type="number"
                        wire:model.live.debounce.400ms="filterYear"
                        placeholder="1405"
                        min="1300"
                        max="1500"
                        style="width: 100px;"
                    />
                </div>

                {{-- ماه --}}
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">ماه:</span>
                    <input
                        type="number"
                        wire:model.live.debounce.400ms="filterMonth"
                        placeholder="1-12"
                        min="1"
                        max="12"
                        style="width: 80px;"
                    />
                </div>

                {{-- روز --}}
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">روز:</span>
                    <input
                        type="number"
                        wire:model.live.debounce.400ms="filterDay"
                        placeholder="1-31"
                        min="1"
                        max="31"
                        style="width: 80px;"
                    />
                </div>

                @if($this->hasActiveFilters())
                    <button
                        type="button"
                        class="btn btn-ghost btn-sm"
                        wire:click="resetFilters"
                        title="پاک کردن فیلترها"
                    >
                        <i class="fas fa-times"></i> پاک کردن
                    </button>
                @endif
            </div>

            {{-- گرید اسناد --}}
            @if(count($filteredDocuments) > 0)
                <div class="doc-grid">
                    @foreach($filteredDocuments as $document)
                        <div class="doc-item" wire:key="doc-{{ $document['id'] }}">

                            {{-- آیکون --}}
                            <div class="doc-icon">
                                <i class="fas fa-file-image"></i>
                            </div>

                            {{-- نام سند --}}
                            <div class="doc-name">{{ $document['name'] }}</div>

                            {{-- دسته --}}
                            <div class="doc-cat">{{ $document['category_label'] }}</div>

                            {{-- کد معامله --}}
                            <div class="doc-cat" style="margin-top:6px; font-size:0.72rem; color:#d4a843; font-family:monospace; direction:ltr; font-weight:700;">
                                {{ $document['transaction_number'] }}
                            </div>

                            {{-- شماره سند --}}
                            <div class="doc-cat" style="margin-top:3px; font-size:0.7rem; color:#8b98a8; font-family:monospace; direction:ltr;">
                                {{ $document['document_serial_number'] }}
                            </div>

                            {{-- طرفین --}}
                            <div class="doc-cat" style="margin-top:6px; font-size:0.72rem; color:#667789;">
                                {{ $document['landlord_name'] }} → {{ $document['tenant_name'] }}
                            </div>

                            {{-- ولایت --}}
                            <div class="doc-cat" style="margin-top:3px; font-size:0.72rem; color:#667789;">
                                📍 {{ $document['property_province'] }}
                            </div>

                            {{-- تاریخ شمسی --}}
                            <div class="doc-cat" style="margin-top:4px; font-size:0.7rem; color:#8b98a8;">
                                {{ Verta::instance(Carbon::parse($document['created_at']))->format('Y/m/d', true) }}
                            </div>

                            {{-- دکمه‌های عملیات --}}
                            <div style="display:flex; gap:6px; margin-top:12px;">
                                <a href="{{ route('admin.documents.view', $document['id']) }}"
                                   wire:navigate
                                   class="btn btn-secondary btn-sm"
                                   style="flex:1;"
                                   title="مشاهده">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.documents.edit', $document['id']) }}"
                                   wire:navigate
                                   class="btn btn-warning btn-sm"
                                   style="flex:1;"
                                   title="ویرایش">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $document['id'] }})" wire:confirm="سند حذف شود؟" title="حذف"><i class="fas fa-trash"></i></button>
                            </div>
                            <a href="{{ route('admin.documents.witness-identities', $document['id']) }}" wire:navigate class="btn btn-outline btn-sm" style="display:flex; justify-content:center; margin-top:7px;" title="مدیریت تذکره شهود">
                                <i class="fas fa-id-card" style="margin-left:6px;"></i> تذکره شهود
                            </a>
                            <a href="{{ route('admin.documents.view', $document['id']) }}?print=1" target="_blank" rel="noopener" class="btn btn-outline btn-sm" style="display:flex; justify-content:center; margin-top:7px;" title="چاپ سند">
                                <i class="fas fa-print" style="margin-left:6px;"></i> چاپ سند
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state" style="text-align:center; padding:40px 20px;">
                    <i class="fas fa-inbox" style="font-size:3rem; opacity:0.3;"></i>
                    <p style="margin-top:12px; color:#667789;">
                        @if($this->hasActiveFilters())
                            هیچ سندی با این فیلترها یافت نشد.
                        @else
                            هیچ سندی ثبت نشده است.
                        @endif
                    </p>
                    @if($this->hasActiveFilters())
                        <button
                            type="button"
                            class="btn btn-outline mt-12"
                            wire:click="resetFilters"
                        >
                            پاک کردن فیلترها
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </section>
    {{ $filteredDocuments->links('livewire.admin.partials.pagination') }}
</div>
