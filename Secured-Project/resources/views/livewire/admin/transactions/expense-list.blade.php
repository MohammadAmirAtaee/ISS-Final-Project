@php
    use Carbon\Carbon;
    use Hekmatinasser\Verta\Verta;
@endphp
<div>
    <section class="tab-content active" id="tab-expenses">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-receipt"></i> ثبت مصارف</h3>
                <span class="count-badge">{{ $filteredExpenses->total() }}</span>
            </div>

            {{-- پیام موفقیت --}}
            @if (session('success'))
                <div class="success-banner show" style="margin:14px 20px;">{{ session('success') }}</div>
            @endif

            {{-- کارت آخرین تاریخ --}}
            <div class="stats-grid" style="margin:20px;">
                <div class="stat-item" style="border-right-color:#d4a843;">
                    <span class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </span>
                    <div class="stat-num" style="font-size:1.6rem;">
                        {{ $this->lastExpenseDate ?? '—' }}
                    </div>
                    <div class="stat-label">آخرین تاریخ ثبت مصرف</div>
                    <div class="stat-sub">شمسی</div>
                </div>
            </div>

            {{-- فیلتر تاریخ --}}
            <div class="filter-group">
                <label>فلتر بر اساس تاریخ:</label>

                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">سال:</span>
                    <input type="number" wire:model.live.debounce.400ms="filterYear" placeholder="1405" min="1300" max="1500" style="width: 100px;" />
                </div>

                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">ماه:</span>
                    <input type="number" wire:model.live.debounce.400ms="filterMonth" placeholder="1-12" min="1" max="12" style="width: 80px;" />
                </div>

                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-size:12px; color:#667789; font-weight:600;">روز:</span>
                    <input type="number" wire:model.live.debounce.400ms="filterDay" placeholder="1-31" min="1" max="31" style="width: 80px;" />
                </div>

                @if($filterYear || $filterMonth || $filterDay)
                    <button type="button" class="btn btn-ghost btn-sm" wire:click="resetFilters">
                        <i class="fas fa-times"></i> پاک کردن
                    </button>
                @endif
            </div>

            {{-- جدول --}}
            <div class="table-wrap">
                @if(count($filteredExpenses) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ماه</th>
                                <th>تاریخ</th>
                                <th>مقدار کرایه</th>
                                <th>برق</th>
                                <th>چوکی‌دار</th>
                                <th>مالیات</th>
                                <th>هزینه اضافی</th>
                                <th>توضیح</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($filteredExpenses as $index => $expense)
                                <tr wire:key="expense-{{ $expense['id'] }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $expense['month'] }}</td>
                                    <td>{{ Verta::instance(Carbon::parse($expense['created_at']))->format('Y/m/d', true) }}</td>
                                    <td>{{ $expense['rent'] }}</td>
                                    <td>{{ $expense['electricity'] }}</td>
                                    <td>{{ $expense['chowkidar'] }}</td>
                                    <td>{{ $expense['tax'] }}</td>
                                    <td>{{ $expense['extra'] }}</td>
                                    <td>{{ $expense['description'] }}</td>
                                    <td>
                                        <div class="actions-cell">
                                            {{-- ویرایش --}}
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm"
                                                wire:click="openEditModal({{ $expense['id'] }})"
                                                title="ویرایش"
                                            >
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- حذف --}}
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                title="حذف"
                                                wire:click="delete({{ $expense['id'] }})"
                                                onclick="return confirm('آیا از حذف مطمئن هستید؟')"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state" style="text-align:center; padding:40px 20px;">
                        <i class="fas fa-inbox" style="font-size:3rem; opacity:0.3;"></i>
                        <p style="margin-top:12px; color:#667789;">هیچ مصرفی با این فیلترها یافت نشد.</p>
                        <button type="button" class="btn btn-outline mt-12" wire:click="resetFilters">پاک کردن فیلترها</button>
                    </div>
                @endif
            </div>

            {{-- دکمه افزودن --}}
            <button type="button" class="btn btn-primary mt-12" wire:click="openCreateModal">
                <i class="fas fa-plus"></i> افزودن مصرف
            </button>
        </div>
    </section>
    {{ $filteredExpenses->links('livewire.admin.partials.pagination') }}

    {{-- ⭐⭐⭐ مودال مصارف ⭐⭐⭐ --}}
    @if($showModal)
        <div class="modal-overlay open" wire:click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <h4>
                        <i class="fas fa-receipt"></i>
                        @if($isEditMode)
                            ویرایش مصرف #{{ $editId }}
                        @else
                            افزودن مصرف
                        @endif
                    </h4>
                    <button class="modal-close" type="button" wire:click="closeModal">&times;</button>
                </div>

                <form wire:submit="save" style="padding:20px;">
                    <div class="form-group">
                        <label>ماه</label>
                        <input type="text" wire:model="month" placeholder="مثلاً ماه جاری" />
                        @error('month') <span style="color:#c0392b; font-size:12px;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>مقدار کرایه</label>
                        <input type="text" wire:model="rentAmount" placeholder="مثلاً ۱۰,۰۰۰" />
                    </div>

                    <div class="form-group">
                        <label>مقدار پول برق</label>
                        <input type="text" wire:model="electricity" placeholder="مثلاً ۳,۵۰۰" />
                    </div>

                    <div class="form-group">
                        <label>مقدار پول چوکی‌دار</label>
                        <input type="text" wire:model="chowkidar" placeholder="مثلاً ۴,۰۰۰" />
                    </div>

                    <div class="form-group">
                        <label>مالیات</label>
                        <input type="text" wire:model="tax" placeholder="مثلاً ۲,۰۰۰" />
                    </div>

                    <div class="form-group">
                        <label>هزینه‌های اضافی</label>
                        <input type="text" wire:model="extraCosts" placeholder="مثلاً ۱,۵۰۰" />
                    </div>

                    <div class="form-group">
                        <label>توضیح</label>
                        <textarea wire:model="description" rows="3" placeholder="توضیحات..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" wire:click="closeModal">لغو</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                @if($isEditMode)
                                    ✓ ذخیره تغییرات
                                @else
                                    ✓ ذخیره
                                @endif
                            </span>
                            <span wire:loading>در حال ذخیره...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
