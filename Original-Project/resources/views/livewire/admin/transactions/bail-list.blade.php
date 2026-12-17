<div>
    <section class="tab-content active" id="tab-bail">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-handshake"></i> لیست بیع وفا</h3>
                <div class="flex-center">
                    <span class="count-badge">{{ $filteredBails->total() }}</span>

                    {{-- ⭐ دکمه افزودن → به فرم معامله --}}
                    <a class="btn btn-primary" href="{{ route('admin.transactions.create', ['type' => 'buyback']) }}" wire:navigate>
                        <i class="fas fa-plus"></i> افزودن
                    </a>

                    {{-- ⭐ دکمه ثبت سند --}}
                    <a class="btn btn-outline" href="{{ route('admin.documents.register') }}" wire:navigate>
                        <i class="fas fa-file-circle-plus"></i> ثبت سند
                    </a>
                </div>
            </div>

            {{-- فیلترها --}}
            <div class="filter-group">
                <label>فلتر:</label>

                <input type="search" wire:model.live.debounce.300ms="search" placeholder="جستجو..." />

                <select wire:model.live="type">
                    <option value="all">همه</option>
                    <option value="house">خانه</option>
                    <option value="block">واحد</option>
                    <option value="apartment">آپارتمان</option>
                    <option value="shop">دوکان</option>
                </select>

                <select wire:model.live="status">
                    <option value="all">همه وضعیت‌ها</option>
                    <option value="new">جدید</option>
                    <option value="progress">در جریان</option>
                    <option value="completed">تکمیل‌شده</option>
                    <option value="cancelled">لغوشده</option>
                </select>

                @if ($search !== '' || $type !== 'all' || $status !== 'all')
                    <button type="button" class="btn btn-ghost btn-sm" wire:click="resetFilters"
                        title="پاک کردن فیلترها">
                        <i class="fas fa-times"></i> پاک کردن
                    </button>
                @endif
            </div>

            {{-- جدول --}}
            <div class="table-wrap">
                @if (count($filteredBails) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>کد</th>
                                <th>وضعیت</th>
                                <th>نوعیت</th>
                                <th>صاحب</th>
                                <th>طرف دیگر</th>
                                <th>مبلغ/کرایه</th>
                                <th>اطاق</th>
                                <th>مدت قرارداد</th>
                                <th>موقعیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filteredBails as $index => $bail)
                                <tr wire:key="bail-{{ $bail['id'] }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $bail['code'] }}</td>
                                    <td>
                                        <span class="status-pill status-{{ $bail['status'] }}">
                                            {{ $bail['status_label'] }}
                                        </span>
                                    </td>
                                    <td>{{ $bail['type_label'] }}</td>
                                    <td>{{ $bail['owner'] }}</td>
                                    <td>{{ $bail['other_party'] }}</td>
                                    <td>{{ $bail['amount'] }}</td>
                                    <td>{{ $bail['rooms'] }}</td>
                                    <td>{{ $bail['duration'] }}</td>
                                    <td>{{ $bail['location'] }}</td>
                                    <td>
                                        <div class="actions-cell">
                                            {{-- ⭐ ثبت سند (با کد معامله) --}}
                                            <a class="btn btn-info btn-sm"
                                                href="{{ route('admin.documents.register', ['transaction_number' => $bail['code']]) }}"
                                                wire:navigate title="ثبت سند">
                                                <i class="fas fa-file-circle-plus"></i>
                                            </a>

                                            {{-- ⭐ مشاهده معامله --}}
                                            <a class="btn btn-secondary btn-sm"
                                                href="{{ route('admin.transactions.view', $bail['id']) }}" wire:navigate
                                                title="مشاهده">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- ⭐ ویرایش معامله --}}
                                            <a class="btn btn-warning btn-sm"
                                                href="{{ route('admin.transactions.edit', $bail['id']) }}" wire:navigate
                                                title="ویرایش">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- حذف --}}
                                            <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $bail['id'] }})" wire:confirm="معامله حذف شود؟" title="حذف"
                                                onclick="return confirm('آیا از حذف مطمئن هستید؟')">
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
                        <p style="margin-top:12px; color:#667789;">
                            هیچ بیع وفایی با این فیلترها یافت نشد.
                        </p>
                        <button type="button" class="btn btn-outline mt-12" wire:click="resetFilters">
                            پاک کردن فیلترها
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>
    {{ $filteredBails->links('livewire.admin.partials.pagination') }}
</div>
