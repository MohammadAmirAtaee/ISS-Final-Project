<div>
    <div class="document-page">

        {{-- دکمه چاپ --}}
        <button class="btn-print" type="button" onclick="window.print()">🖨️ چاپ</button>

        {{-- نوار حالت نمایش --}}
        <div class="view-mode-banner"
            style="background:#e3f2fd; border:1px solid #90caf9; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:14px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:20px;">👁️</span>
                <div>
                    <strong style="display:block; color:#1565c0; font-size:14px;">حالت نمایش</strong>
                    <span style="font-size:12px; color:#1565c0;">در حال مشاهده سند #{{ $documentId }}</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.documents.edit', $documentId) }}" wire:navigate
                   class="btn btn-primary"
                   style="min-height:36px; padding:6px 16px; font-size:12.5px;">
                    ✏️ ویرایش
                </a>
                <a href="{{ route('admin.documents.witness-identities', $documentId) }}" wire:navigate
                   class="btn btn-secondary"
                   style="min-height:36px; padding:6px 16px; font-size:12.5px;">
                    🪪 تذکره شهود
                </a>
                <a href="{{ route('admin.documents.index') }}" wire:navigate
                   class="btn btn-outline"
                   style="min-height:36px; padding:6px 16px; font-size:12.5px;">
                    بازگشت
                </a>
            </div>
        </div>

        {{-- استایل read-only --}}
        <style>
            .readonly-form input,
            .readonly-form select,
            .readonly-form textarea {
                background: #f8f9fa !important;
                color: #333 !important;
                cursor: not-allowed !important;
                pointer-events: none !important;
                border-color: #e2e9ef !important;
            }
        </style>

        <div class="page readonly-form">

            {{-- ==================== سربرگ ==================== --}}
            <div class="header-section">
                <label class="photo-box right">
                    <span>عکس<br>کرایه‌دهنده</span>
                </label>

                <div class="header-center">
                    <div class="quran-text">
                        ای کسانیکه ایمان آورده اید به قرارداد ها وفا کنید. (مائده آیه اول)
                    </div>
                    <div class="office-title">
                        دفتر رهنمای معاملات ( {{ $office_name }} )
                    </div>
                    <div class="contact-info">
                        شماره تماس دفتر: {{ $office_phone }}
                    </div>
                    <div class="doc-type-text">{{ $document_type }}</div>
                </div>

                <label class="photo-box left">
                    <span>عکس<br>کرایه‌گیرنده</span>
                </label>
            </div>

            {{-- ==================== اطلاعات متا ==================== --}}
            <div class="meta-info">
                <div class="meta-right">
                    <div>نمبر مسلسل سند: {{ $document_serial_number }}</div>
                    <div>تاریخ انجام معامله: {{ $transaction_date }}</div>
                </div>
                <div class="meta-center">
                    انجام معامله در کاپی و یا اسکن این سند باطل و مدار اعتبار نمی باشد
                </div>
                <div class="meta-left">
                    <div>قیمت سند ( {{ $document_price }} ) افغانی</div>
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

                <tr class="compact-row">
                    <td rowspan="3" class="label-cell">اسم</td>
                    <td rowspan="3" class="party-name-field">{{ $landlord_name }}</td>
                    <td colspan="2" class="label-cell">نوعیت سند</td>
                    <td colspan="2">
                        <div class="checkbox-group" style="padding: 3px 5px;">
                            <label>رسمی <input type="radio" @checked($property_document_type === 'رسمی') disabled></label>
                            <label>عرفی <input type="radio" @checked($property_document_type === 'عرفی') disabled></label>
                        </div>
                    </td>
                    <td rowspan="3" class="label-cell">اسم</td>
                    <td rowspan="3" class="party-name-field">{{ $tenant_name }}</td>
                </tr>
                <tr class="compact-row">
                    <td colspan="2" class="label-cell">نمبر و تاریخ سند</td>
                    <td colspan="2">{{ $property_document_number_and_date }}</td>
                </tr>
                <tr class="compact-row">
                    <td colspan="2" class="label-cell">مساحت ملکیت</td>
                    <td colspan="2">( {{ $property_area }} ) متر مربع</td>
                </tr>

                <tr>
                    <td rowspan="2" class="label-cell party-father-cell tenant-father-cell">ولد</td>
                    <td rowspan="2" class="party-father-cell tenant-father-cell">{{ $landlord_father_name }}</td>
                    <td colspan="2" class="label-cell">موقعیت ملکیت</td>
                    <td colspan="2">
                        ولایت ( {{ $property_province }} ) ناحیه/ولسوالی ( {{ $property_district }} )
                        <hr>
                        قریه/گذر/کوچه: {{ $property_area_details }}
                    </td>
                    <td rowspan="2" class="label-cell party-father-cell tenant-father-cell">ولد</td>
                    <td rowspan="2" class="party-father-cell tenant-father-cell">{{ $tenant_father_name }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="label-cell">نوعیت ملکیت</td>
                    <td colspan="2">
                        <div class="checkbox-group">
                            <label>زمین <input type="radio" @checked($property_type === 'زمین') disabled></label>
                            <label>حویلی <input type="radio" @checked($property_type === 'حویلی') disabled></label>
                            <label>آپارتمان <input type="radio" @checked($property_type === 'آپارتمان') disabled></label>
                        </div>
                    </td>
                </tr>

                <tr class="property-count-row">
                    <td rowspan="4" class="vertical-text"><span>مشخصات تذکره</span></td>
                    <td rowspan="4">{{ $landlord_id_details }}</td>
                    <td colspan="4" style="text-align: right; padding: 4px 10px">
                        تعداد اطاق ( {{ $property_room_count }} ) باب، آشپزخانه ( {{ $property_kitchen_count }} ) باب، تشناب ( {{ $property_bathroom_count }} ) باب
                    </td>
                    <td rowspan="4" class="vertical-text"><span>مشخصات تذکره</span></td>
                    <td rowspan="4">{{ $tenant_id_details }}</td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">شرقاً</td>
                    <td colspan="3" class="boundary-value">{{ $property_boundary_east }}</td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">غرباً</td>
                    <td colspan="3" class="boundary-value">{{ $property_boundary_west }}</td>
                </tr>
                <tr>
                    <td class="label-cell boundary-label">جنوباً</td>
                    <td colspan="3" class="boundary-value">{{ $property_boundary_south }}</td>
                </tr>

                <tr>
                    <th colspan="2" class="header-cell">سکونت اصلی</th>
                    <td class="label-cell boundary-label">شمالاً</td>
                    <td colspan="3" class="boundary-value">{{ $property_boundary_north }}</td>
                    <th colspan="2" class="header-cell">سکونت اصلی</th>
                </tr>
                <tr class="main-residence-row">
                    <td colspan="2" rowspan="6" class="address-block address-main">
                        <div class="address-stack">
                            <div class="address-item">ولایت: {{ $landlord_main_address_province }}</div>
                            <div class="address-item">ولسوالی/ناحیه: {{ $landlord_main_address_district }}</div>
                            <div class="address-item">قریه/گذر: {{ $landlord_main_address_street }}</div>
                        </div>
                    </td>
                    <td colspan="2" class="label-cell">تاریخ آغاز قرارداد</td>
                    <td colspan="2" style="text-align:center">{{ $contract_start_date }}</td>
                    <td colspan="2" rowspan="6" class="address-block address-main">
                        <div class="address-stack">
                            <div class="address-item">ولایت: {{ $tenant_main_address_province }}</div>
                            <div class="address-item">ولسوالی/ناحیه: {{ $tenant_main_address_district }}</div>
                            <div class="address-item">قریه/گذر: {{ $tenant_main_address_street }}</div>
                        </div>
                    </td>
                </tr>
                <tr class="main-residence-row">
                    <td colspan="2" class="label-cell">تاریخ ختم قرارداد</td>
                    <td colspan="2" style="text-align:center">{{ $contract_end_date }}</td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">قیمت به عدد</td>
                    <td colspan="2" style="text-align:center">{{ $price_in_numbers }}</td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">قیمت به حروف</td>
                    <td colspan="2" style="text-align:center">{{ $price_in_words }}</td>
                </tr>
                <tr class="main-residence-row price-row">
                    <td colspan="2" class="label-cell">مناصفه قیمت</td>
                    <td colspan="2" style="text-align:center">{{ $price_half }}</td>
                </tr>
                <tr class="main-residence-row commission-row">
                    <td colspan="2" class="label-cell">حق العمل رهنما</td>
                    <td colspan="2" style="text-align:center">{{ $commission_fee }}</td>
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
                            <div class="address-item">ولایت: {{ $landlord_current_address_province }}</div>
                            <div class="address-item">ولسوالی/ناحیه: {{ $landlord_current_address_district }}</div>
                            <div class="address-item">قریه/گذر: {{ $landlord_current_address_street }}</div>
                        </div>
                    </td>
                    <td colspan="2" rowspan="4" class="address-block address-current">
                        <div class="address-stack">
                            <div class="address-item">ولایت: {{ $tenant_current_address_province }}</div>
                            <div class="address-item">ولسوالی/ناحیه: {{ $tenant_current_address_district }}</div>
                            <div class="address-item">قریه/گذر: {{ $tenant_current_address_street }}</div>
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
                    <td style="text-align: center;">1</td>
                    <td>{{ $witness_1_name }}</td>
                    <td>{{ $witness_1_father_name }}</td>
                    <td>{{ $witness_1_id_details }}</td>
                </tr>
                <tr class="witness-compact">
                    <td style="text-align: center;">2</td>
                    <td>{{ $witness_2_name }}</td>
                    <td>{{ $witness_2_father_name }}</td>
                    <td>{{ $witness_2_id_details }}</td>
                </tr>

                <tr>
                    <td colspan="8" style="padding: 6px 15px; text-align: right; background-color: #f6f6f6;">
                        معامله هذا به شماره {{ $register_book_number }} صفحه {{ $register_page_number }} کتاب ثبت معاملات درج گردید.
                    </td>
                </tr>
            </table>
        </div>
    </div>
    @if ($autoPrint)
        <script>
            window.addEventListener('load', function () {
                window.setTimeout(function () {
                    window.print();
                }, 500);
            }, { once: true });
        </script>
    @endif
</div>
