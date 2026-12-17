<div>
    <section class="tab-content active" id="tab-statistics">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-chart-bar"></i> آمار و نمودارها</h3>
            </div>

            {{-- فیلتر نوعیت --}}
            <div class="filter-group">
                <label>فلتر بر اساس نوع:</label>
                <select wire:model.live="type">
                    <option value="all">همه</option>
                    <option value="house">خانه</option>
                    <option value="block">واحد</option>
                    <option value="apartment">آپارتمان</option>
                    <option value="shop">دوکان</option>
                </select>

                @if($type !== 'all')
                    <button
                        type="button"
                        class="btn btn-ghost btn-sm"
                        wire:click="resetFilters"
                    >
                        <i class="fas fa-times"></i> پاک کردن
                    </button>
                @endif
            </div>

            {{-- کارت‌های آماری --}}
            <div class="stats-grid">
                @foreach($stats as $stat)
                    <div class="stat-item">
                        <span class="stat-icon">
                            <i class="fas fa-{{ $stat['icon'] }}"></i>
                        </span>
                        <div class="stat-num">{{ $stat['num'] }}</div>
                        <div class="stat-label">{{ $stat['label'] }}</div>
                        <div class="stat-sub">{{ $stat['sub'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- نمودارها --}}
            <div class="chart-row">
                {{-- نمودار ۱: توزیع معاملات --}}
                <div class="chart-box">
                    <h4><i class="fas fa-chart-bar"></i> توزیع معاملات</h4>
                    <div class="chart-placeholder">
                        @foreach($distribution as $item)
                            <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f0f0f0;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <span style="width:12px; height:12px; border-radius:3px; background:{{ $item['color'] }};"></span>
                                    <span style="font-weight:600;">{{ $item['label'] }}</span>
                                </div>
                                <span style="font-weight:700; color:{{ $item['color'] }};">{{ $item['value'] }}</span>
                            </div>
                        @endforeach
                        <small style="display:block; margin-top:12px; opacity:0.7; text-align:center;">
                            نمودار واقعی توسط Laravel/Blade یا داده Backend تکمیل می‌شود.
                        </small>
                    </div>
                </div>

                {{-- نمودار ۲: مقایسه درآمد و مصرف --}}
                <div class="chart-box">
                    <h4><i class="fas fa-chart-line"></i> مقایسه درآمد و مصرف</h4>
                    <div class="chart-placeholder">
                        <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f0f0;">
                            <span>درآمد ماه جاری:</span>
                            <strong style="color:#27ae60;">{{ $comparison['income_current'] }} افغانی</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f0f0;">
                            <span>مصارف ماه جاری:</span>
                            <strong style="color:#e74c5e;">{{ $comparison['expense_current'] }} افغانی</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f0f0;">
                            <span>درآمد ماه قبل:</span>
                            <strong style="color:#27ae60;">{{ $comparison['income_previous'] }} افغانی</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding:10px 0;">
                            <span>مصارف ماه قبل:</span>
                            <strong style="color:#e74c5e;">{{ $comparison['expense_previous'] }} افغانی</strong>
                        </div>
                        <small style="display:block; margin-top:12px; opacity:0.7; text-align:center;">
                            داده‌های واقعی این بخش از Backend تأمین می‌شود.
                        </small>
                    </div>
                </div>
            </div>

            {{-- بخش مقایسه --}}
            <div class="compare-grid">
                <div class="compare-box" style="border-right-color:#e74c5e;">
                    <div class="label">مصارف ماه جاری</div>
                    <div class="value">{{ $comparison['expense_current'] }} افغانی</div>
                    <div class="change up">▲ افزایش ۲,۷۰۰ نسبت به ماه قبل</div>
                </div>

                <div class="compare-box" style="border-right-color:#27ae60;">
                    <div class="label">درآمد ماه جاری</div>
                    <div class="value">{{ $comparison['income_current'] }} افغانی</div>
                    <div class="change up">▲ افزایش ۱۵,۰۰۰ نسبت به ماه قبل</div>
                </div>

                <div class="compare-box primary-box">
                    <div class="label">مقایسه درآمد و مصارف ماه جاری</div>
                    <div class="value">💰 درآمد بیشتر از مصرف است</div>
                    <div class="change" style="background:rgba(255,255,255,0.15); color:#fff;">
                        اختلاف: {{ $comparison['difference'] }} افغانی
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>