@php
    use Carbon\Carbon;
    use Hekmatinasser\Verta\Verta;
@endphp
<div>
    <section class="tab-content active" id="tab-income">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-coins"></i> درآمد</h3>
                <span class="count-badge">{{ $filteredIncomes->total() }}</span>
            </div>

            {{-- پیام موفقیت --}}
            @if (session('success'))
                <div class="success-banner show" style="margin:14px 20px;">{{ session('success') }}</div>
            @endif

            {{-- کارت آخرین تاریخ --}}
            <div class="stats-grid" style="margin:20px;">
                <div class="stat-item" style="border-right-color:#27ae60;">
                    <span class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </span>
                    <div class="stat-num" style="font-size:1.6rem;">
                        {{ $this->lastIncomeDate ?? '—' }}
                    </div>
                    <div class="stat-label">آخرین تاریخ ثبت درآمد</div>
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
                @if(count($filteredIncomes) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>تاریخ</th>
                                <th>تاریخ معامله</th>
                                <th>کود معامله</th>
                                <th>مقدار درآمد</th>
                                <th>بابت</th>
                                <th>توضیح</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($filteredIncomes as $index => $income)
                                <tr wire:key="income-{{ $income['id'] }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ Verta::instance(Carbon::parse($income['income_date']))->format('Y/m/d', true) }}</td>
                                    <td>{{ $income['transaction_date'] ? Verta::instance(Carbon::parse($income['transaction_date']))->format('Y/m/d', true) : '—' }}</td>
                                    <td>{{ $income['transaction_code'] ?? '—' }}</td>
                                    <td>{{ $income['amount'] }}</td>
                                    <td>{{ $income['for'] }}</td>
                                    <td>{{ $income['description'] }}</td>
                                    <td>
                                        <div class="actions-cell">
                                            {{-- ویرایش --}}
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm"
                                                wire:click="openEditModal({{ $income['id'] }})"
                                                title="ویرایش"
                                            >
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- حذف --}}
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                title="حذف"
                                                wire:click="delete({{ $income['id'] }})"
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
                        <p style="margin-top:12px; color:#667789;">هیچ درآمدی با این فیلترها یافت نشد.</p>
                        <button type="button" class="btn btn-outline mt-12" wire:click="resetFilters">پاک کردن فیلترها</button>
                    </div>
                @endif
            </div>

            {{-- دکمه افزودن --}}
            <button type="button" class="btn btn-primary mt-12" wire:click="openCreateModal">
                <i class="fas fa-plus"></i> افزودن درآمد
            </button>
        </div>
    </section>
    {{ $filteredIncomes->links('livewire.admin.partials.pagination') }}

    {{-- ⭐⭐⭐ مودال درآمد ⭐⭐⭐ --}}
    @if($showModal)
        <div class="modal-overlay open" wire:click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <h4>
                        <i class="fas fa-coins"></i>
                        @if($isEditMode)
                            ویرایش درآمد #{{ $editId }}
                        @else
                            افزودن درآمد
                        @endif
                    </h4>
                    <button class="modal-close" type="button" wire:click="closeModal">&times;</button>
                </div>

                <form wire:submit="save" style="padding: 20px">
                    @if ($linkedTransaction)
                        <div class="form-group" style="padding:12px 14px; border-radius:10px; background:#f4f7f9;">
                            <strong>کمیسیون مربوط به معامله</strong>
                            <div>کود: {{ $linkedTransaction['code'] }}</div>
                            <div>نوع معامله: {{ $linkedTransaction['deal_type'] }}</div>
                            <div>ملک: {{ $linkedTransaction['title'] }}</div>
                            <div>تاریخ معامله: {{ Verta::instance(Carbon::parse($linkedTransaction['transaction_date']))->format('Y/m/d', true) }}</div>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>تاریخ شمسی</label>
                        <input type="text" wire:model="incomeDate" placeholder="۱۴۰۵/۰۱/۰۱" />
                        @error('incomeDate') <span style="color:#c0392b; font-size:12px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>مقدار درآمد</label>
                        <input type="text" wire:model="amount" placeholder="مثلاً ۴۵,۰۰۰" />
                        @error('amount') <span style="color:#c0392b; font-size:12px;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>بابت</label>
                        @if ($linkedTransaction)
                            <input type="text" value="کمیسیون دفتر بابت معامله {{ $linkedTransaction['deal_type'] }}" disabled />
                        @else
                            <input type="text" wire:model="for" placeholder="مثلاً فروش ملک" />
                        @endif
                        @error('for') <span style="color:#c0392b; font-size:12px;">{{ $message }}</span> @enderror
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
