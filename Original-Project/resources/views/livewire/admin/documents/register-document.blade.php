<div class="document-page">

    {{-- ⭐ نوار حالت ویرایش — فقط در حالت ویرایش ⭐ --}}
    @if ($isEditMode)
        <div class="edit-mode-banner"
            style="background:#fff8e1; border:1px solid #f0d58a; border-radius:10px; padding:14px 18px; display:flex; align-items:center; justify-content:space-between; gap:14px; width:100%; max-width:800px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:20px;">✏️</span>
                <div>
                    <strong style="display:block; color:#8a6f34; font-size:14px;">حالت ویرایش</strong>
                    <span style="font-size:12px; color:#8a6f34;">در حال ویرایش سند #{{ $editId }}</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.documents.view', $editId) }}" wire:navigate class="btn btn-outline"
                    style="min-height:36px; padding:6px 16px; font-size:12.5px;">
                    👁️ نمایش
                </a>
                <a href="{{ route('admin.documents.index') }}" wire:navigate class="btn btn-outline"
                    style="min-height:36px; padding:6px 16px; font-size:12.5px;">
                    انصراف
                </a>
            </div>
        </div>
    @endif

    {{-- ⭐ نوار شماره معامله — فقط در حالت ثبت جدید ⭐ --}}
    @if (!$isEditMode && $transaction_number)
        <div class="transaction-banner"
            style="background:#e3f2fd; border:1px solid #90caf9; border-radius:8px; padding:10px 14px; font-size:13px; color:#1565c0; width:100%; max-width:800px;">
            <strong>شماره معامله:</strong>
            <span
                style="font-family:monospace; direction:ltr; display:inline-block; margin-right:8px;">{{ $transaction_number }}</span>
        </div>
    @endif

    <form wire:submit="save" id="documentForm" novalidate autocomplete="off">
        <div class="page">

            @if (session('success'))
                <div class="success-banner show" style="margin-bottom:10px;">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="document-form-utility" role="alert" style="margin-bottom:14px; padding:12px 16px; border:1px solid #e4a7a3; border-radius:8px; background:#fff4f3; color:#9f2d27;">
                    <ul style="margin:0; padding-right:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($isEditMode || $transaction_number)
                <input type="hidden" wire:model="transaction_number" value="{{ $transaction_number }}">
            @else
                <div class="document-form-utility" style="max-width:800px; margin-bottom:14px;">
                    <label for="document-transaction-number" style="display:block; margin-bottom:6px; font-weight:800;">معامله مربوط</label>
                    <select id="document-transaction-number" wire:model.live="transaction_number" style="width:100%; padding:10px 12px; border:1px solid {{ $errors->has('transaction_number') ? '#c0392b' : '#d6dee6' }}; border-radius:8px;">
                        <option value="">معامله را انتخاب کنید</option>
                        @foreach ($this->availableTransactions as $transaction)
                            <option wire:key="document-transaction-{{ $transaction->transaction_number }}" value="{{ $transaction->transaction_number }}">
                                {{ $transaction->transaction_number }} — {{ $transaction->deal_type }}{{ $transaction->title ? ' — '.$transaction->title : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('transaction_number')
                        <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            {{-- ==================== سربرگ ==================== --}}
            <div class="header-section">
                {{-- عکس کرایه‌دهنده --}}
                <label class="photo-box right">
                    <input type="file" wire:model="landlord_photo" accept="image/*">
                    @if ($landlord_photo)
                        <img src="{{ $landlord_photo->temporaryUrl() }}" style="display:block" alt="">
                        <button type="button" wire:click.prevent.stop="removeLandlordPhoto" class="photo-remove"
                            style="position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:#000;color:#fff;font-size:12px;line-height:1;cursor:pointer;border:0;">×</button>
                    @else
                        <span>عکس<br>کرایه‌دهنده</span>
                    @endif
                </label>

                <div class="header-center">
                    <div class="quran-text">
                        ای کسانیکه ایمان آورده اید به قرارداد ها وفا کنید. (مائده آیه اول)
                    </div>
                    <div class="office-title">
                        <span style="margin-left: 10px"> دفتر رهنمای معاملات</span>(
                        <input type="text" class="inline-input" style="width: 120px; font-weight: bold"
                            wire:model="office_name" placeholder="عروج">
                        )
                    </div>
                    <div class="contact-info">
                        شماره تماس دفتر:
                        <input type="text" class="inline-input" style="width: 150px" dir="ltr"
                            wire:model="office_phone" placeholder="0700000000">
                    </div>
                    <div class="doc-type-text">
                        <input type="text" class="doc-type-text"
                            style="width: 200px; text-align: center; font-weight: 500" wire:model="document_type"
                            placeholder="سته / سند معامله کرایی">
                    </div>
                </div>

                {{-- عکس کرایه‌گیرنده --}}
                <label class="photo-box left">
                    <input type="file" wire:model="tenant_photo" accept="image/*">
                    @if ($tenant_photo)
                        <img src="{{ $tenant_photo->temporaryUrl() }}" style="display:block" alt="">
                        <button type="button" wire:click.prevent.stop="removeTenantPhoto" class="photo-remove"
                            style="position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:#000;color:#fff;font-size:12px;line-height:1;cursor:pointer;border:0;">×</button>
                    @else
                        <span>عکس<br>کرایه‌گیرنده</span>
                    @endif
                </label>
            </div>

            {{-- ==================== اطلاعات متا ==================== --}}
            <div class="meta-info">
                <div class="meta-right">
                    <div>
                        نمبر مسلسل سند:
                        <input type="text" class="inline-input" style="width: 100px" dir="ltr"
                            wire:model="document_serial_number">
                    </div>
                    <div>
                        تاریخ انجام معامله:
                        <input type="text" class="inline-input" style="width: 100px" dir="ltr"
                            wire:model="transaction_date">
                    </div>
                </div>
                <div class="meta-center">
                    انجام معامله در کاپی و یا اسکن این سند باطل و مدار اعتبار نمی باشد
                </div>
                <div class="meta-left">
                    <div>
                        قیمت سند (
                        <input type="text" class="inline-input" style="width: 35px; text-align: center"
                            wire:model="document_price">
                        ) افغانی
                    </div>
                </div>
            </div>

            {{-- ==================== جدول اصلی ==================== --}}
            <table>
                <colgroup>
                    <col style="width: 5%" />
                    <col style="width: 18%" />
                    <col style="width: 7%" />
                    <col style="width: 15%" />
                    <col style="width: 13%" />
                    <col style="width: 19%" />
                    <col style="width: 5%" />
                    <col style="width: 18%" />
                </colgroup>

                <tr>
                    <th colspan="2" class="header-cell">شهرت کرایه دهنده</th>
                    <th colspan="4" class="header-cell">مشخصات، حدود اربعه و کرایه ملکیت</th>
                    <th colspan="2" class="header-cell">شهرت کرایه گیرنده</th>
                </tr>

                {{-- بلوک اول: اسم --}}
                <tr class="compact-row">
                    <td rowspan="3" class="label-cell">اسم</td>
                    <td rowspan="3" class="party-name-field">
                        <input type="text" class="fill-cell" wire:model="landlord_name">
                    </td>
                    <td colspan="2" class="label-cell">نوعیت سند</td>
                    <td colspan="2">
                        <div class="checkbox-group" style="padding: 3px 5px;">
                            <label>رسمی <input type="radio" wire:model.live="property_document_type"
                                    name="property_document_type" value="رسمی"></label>
                            <label>عرفی <input type="radio" wire:model.live="property_document_type"
                                    name="property_document_type" value="عرفی"></label>
                        </div>
                    </td>
                    <td rowspan="3" class="label-cell">اسم</td>
                    <td rowspan="3" class="party-name-field">
                        <input type="text" class="fill-cell" wire:model="tenant_name">
                    </td>
                </tr>
                <tr class="compact-row">
                    <td colspan="2" class="label-cell">نمبر و تاریخ سند</td>
                    <td colspan="2">
                        <input class="fill-cell" type="text" dir="ltr"
                            style="width:100%; text-align:center;" placeholder="1405/07/13-40055"
                            wire:model="property_document_reference">
                    </td>
                </tr>
                <tr class="compact-row">
                    <td colspan="2" class="label-cell">مساحت ملکیت</td>
                    <td colspan="2" style="padding-right: 2px;">
                        ( <input type="text" class="inline-input" style="width: 120px"
                            wire:model="property_area"> )
                        متر مربع
                    </td>
                </tr>

                {{-- بلوک دوم: ولد --}}
                <tr>
                    <td rowspan="2" class="label-cell party-father-cell tenant-father-cell">ولد
                    </td>
                    <td rowspan="2" class="party-father-cell tenant-father-cell">
                        <textarea class="fill-cell" wire:model="landlord_father_name"></textarea>
                    </td>
                    <td colspan="2" class="label-cell">موقعیت ملکیت</td>
                    <td colspan="2" style="padding: 4px 6px;">
                        ولایت (
                        <textarea class="inline-input" style="width: 70px" wire:model="property_province"></textarea>)
                        ناحیه/ولسوالی <br>(
                        <textarea class="inline-input" wire:model="property_district"></textarea>)
                        <hr>
                        قریه/گذر/کوچه:
                        <input type="text" class="inline-input" style="width: 100px"
                            wire:model="property_area_details" />
                    </td>
                    <td rowspan="2" class="label-cell party-father-cell tenant-father-cell">ولد
                    </td>
                    <td rowspan="2" class="party-father-cell tenant-father-cell">
                        <input type="text" class="fill-cell" wire:model="tenant_father_name">
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="label-cell">نوعیت ملکیت</td>
                    <td colspan="2">
                        <div class="checkbox-group">
                            <label>زمین <input type="radio" wire:model.live="property_type" name="property_type"
                                    value="زمین"></label>
                            <label>حویلی <input type="radio" wire:model.live="property_type" name="property_type"
                                    value="حویلی"></label>
                            <label>آپارتمان <input type="radio" wire:model.live="property_type"
                                    name="property_type" value="آپارتمان"></label>
                        </div>
                    </td>
                </tr>

                {{-- بلوک سوم: مشخصات تذکره --}}
                <tr class="property-count-row">
                    <td rowspan="4" class="vertical-text"><span>مشخصات تذکره</span></td>
                    <td rowspan="4">
                        <textarea class="fill-cell" wire:model="landlord_id_details"></textarea>
                    </td>
                    <td colspan="4" style="text-align: right; padding: 4px 10px">
                        تعداد اطاق (
                        <input type="text" class="inline-input" style="width: 30px"
                            wire:model="property_room_count"> )
                        باب، آشپزخانه (
                        <input type="text" class="inline-input" style="width: 30px"
                            wire:model="property_kitchen_count"> )
                        باب، تشناب (
                        <input type="text" class="inline-input" style="width: 30px"
                            wire:model="property_bathroom_count"> ) باب
                    </td>
                    <td rowspan="4" class="vertical-text"><span>مشخصات تذکره</span></td>
                    <td rowspan="4">
                        <textarea class="fill-cell" wire:model="tenant_id_details"></textarea>
                    </td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">شرقاً</td>
                    <td colspan="3" class="boundary-value">
                        <input type="text" class="fill-cell" wire:model="property_boundary_east" />
                    </td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">غرباً</td>
                    <td colspan="3" class="boundary-value">
                        <input type="text" class="fill-cell" wire:model="property_boundary_west" />
                    </td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">جنوباً</td>
                    <td colspan="3" class="boundary-value">
                        <input type="text" class="fill-cell" wire:model="property_boundary_south" />
                    </td>
                </tr>

                {{-- بلوک چهارم: سکونت اصلی --}}
                <tr>
                    <th colspan="2" class="header-cell">سکونت اصلی</th>
                    <td class="label-cell boundary-label">شمالاً</td>
                    <td colspan="3" class="boundary-value">
                        <input type="text" class="fill-cell" wire:model="property_boundary_north" />
                    </td>
                    <th colspan="2" class="header-cell">سکونت اصلی</th>
                </tr>
                <tr class="main-residence-row">
                    <td colspan="2" rowspan="6" class="address-block address-main">
                        <div class="address-stack" style="margin-bottom: 16.7px;">
                            <div class="address-item">ولایت:
                                <input type="text" wire:model="landlord_main_address_province" />
                            </div>
                            <div class="address-item fiexed-height">
                                ولسوالی/ناحیه:
                                <textarea wire:model="landlord_main_address_district"></textarea>
                            </div>
                            <div class="address-item">قریه/گذر:
                                <input type="text" wire:model="landlord_main_address_street" />
                            </div>
                        </div>
                    </td>
                    <td colspan="2" class="label-cell">تاریخ آغاز قرارداد</td>
                    <td colspan="2">
                        <input type="text" style="text-align: center; width: 100%"
                            wire:model="contract_start_date" />
                    </td>
                    <td colspan="2" rowspan="6" class="address-block address-main">
                        <div class="address-stack">
                            <div class="address-item">ولایت:
                                <input type="text" wire:model="tenant_main_address_province" />
                            </div>
                            <div class="address-item fiexed-height">
                                ولسوالی/ناحیه:
                                <textarea wire:model="tenant_main_address_district"></textarea>
                            </div>
                            <div class="address-item">قریه/گذر:
                                <input type="text" wire:model="tenant_main_address_street" />
                            </div>
                        </div>
                    </td>
                </tr>
                <tr class="main-residence-row">
                    <td colspan="2" class="label-cell">تاریخ ختم قرارداد</td>
                    <td colspan="2">
                        <input type="text" style="text-align: center; width: 100%"
                            wire:model="contract_end_date" />
                    </td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">قیمت به عدد</td>
                    <td colspan="2">
                        <input type="text" class="fill-cell"
                            style="text-align: center; min-height: 22px; height: 22px;"
                            wire:model.live="price_in_numbers" />
                    </td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">قیمت به حروف</td>
                    <td colspan="2">
                        <input type="text" class="fill-cell"
                            style="text-align: center; min-height: 22px; height: 22px;" wire:model="price_in_words" />
                    </td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">مناصفه قیمت</td>
                    <td colspan="2">
                        <input type="text" class="fill-cell"
                            style="text-align: center; min-height: 22px; height: 22px;" wire:model="price_half" />
                        <small>پیشنهاد محاسبه‌شده: {{ $suggested_price_half }}</small>
                    </td>
                </tr>
                <tr class="main-residence-row commission-row">
                    <td colspan="2" class="label-cell">حق العمل رهنما</td>
                    <td colspan="2">
                        <input type="text" class="fill-cell" style="text-align: center; min-height: 22px"
                            wire:model="commission_fee" />
                        <small>پیشنهاد محاسبه‌شده: {{ $suggested_commission_fee }}</small>
                    </td>
                </tr>

                <tr class="current-residence-head-row">
                    <th colspan="2" class="header-cell">سکونت فعلی</th>
                    <th colspan="4" rowspan="2" class="header-cell witness-title-cell">
                        <span>شهرت شهود</span>
                    </th>
                    <th colspan="2" class="header-cell">سکونت فعلی</th>
                </tr>

                <tr class="witness-columns-head" style="height: 33px;">
                    <td colspan="2" rowspan="4" class="address-block address-current">
                        <div class="address-stack">
                            <div class="address-item">ولایت:
                                <input type="text" wire:model="landlord_current_address_province" />
                            </div>
                            <div class="address-item fiexed-height">
                                ولسوالی/ناحیه:
                                <textarea wire:model="landlord_current_address_district"></textarea>
                            </div>
                            <div class="address-item">قریه/گذر:
                                <input type="text" wire:model="landlord_current_address_street" />
                            </div>
                        </div>
                    </td>
                    <td colspan="2" rowspan="4" class="address-block address-current">
                        <div class="address-stack">
                            <div class="address-item">ولایت:
                                <input type="text" wire:model="tenant_current_address_province" />
                            </div>
                            <div class="address-item fiexed-height">
                                ولسوالی/ناحیه:
                                <textarea wire:model="tenant_current_address_district"></textarea>
                            </div>
                            <div class="address-item">قریه/گذر:
                                <input type="text" wire:model="tenant_current_address_street" />
                            </div>
                        </div>
                    </td>
                </tr>

                <tr class="witness-columns-labels">
                    <td class="witness-col-head">شماره</td>
                    <td class="witness-col-head">اسم</td>
                    <td class="witness-col-head">ولد</td>
                    <td class="witness-col-head">مشخصات تذکره</td>
                </tr>

                <tr class="witness-compact">
                    <td style="text-align: center; vertical-align: middle;">1</td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_1_name"></textarea>
                    </td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_1_father_name"></textarea>
                    </td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_1_id_details"></textarea>
                    </td>
                </tr>

                <tr class="witness-compact">
                    <td style="text-align: center; vertical-align: middle;">2</td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_2_name"></textarea>
                    </td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_2_father_name"></textarea>
                    </td>
                    <td>
                        <textarea class="witness-textarea" wire:model="witness_2_id_details"></textarea>
                    </td>
                </tr>

                {{-- فوتر جدول --}}
                <tr>
                    <td colspan="8" style="padding: 6px 15px; text-align: right; background-color: #f6f6f6;">
                        معامله هذا به شماره
                        <input type="text" class="inline-input" style="width: 60px"
                            wire:model="register_book_number" /> صفحه
                        <input type="text" class="inline-input" style="width: 60px"
                            wire:model="register_page_number" />
                        کتاب ثبت معاملات درج گردید.
                    </td>
                </tr>
            </table>
        </div>
    {{-- ⭐ نوار دکمه‌ها — بیرون از page و form ⭐ --}}
    <div class="form-actions-bar">
        <button type="button" class="btn-print" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            چاپ سند
        </button>

        @if ($isEditMode)
            <a href="{{ route('admin.documents.index') }}" wire:navigate class="btn-cancel">
                ✗ انصراف
            </a>
        @endif

        <button type="submit" class="btn-submit" wire:loading.attr="disabled">
            <span wire:loading.remove>
                @if ($isEditMode)
                    ✓ ذخیره تغییرات
                @else
                    ✓ ثبت و ارسال فورم
                @endif
            </span>
            <span wire:loading>در حال ارسال...</span>
        </button>
    </div>
</form>
</div>
