<div>
    <section class="tab-content active" id="tab-overview">
        
        {{-- Hero --}}
        <div class="overview-hero">
            <div>
                <span class="eyebrow">پنل مدیریت معاملات</span>
                <h2>نمای سریع وضعیت دفتر</h2>
                <p>خلاصه معاملات، درآمد، مصارف و آخرین فعالیت‌ها در یک نگاه.</p>
            </div>
            <a class="btn btn-primary" href="#">
                <i class="fas fa-plus"></i> افزودن ملک
            </a>
        </div>

        {{-- Stats --}}
        <div class="stats-grid overview-grid">
            @foreach($stats as $stat)
                <x-admin.stat-card 
                    :icon="$stat['icon']" 
                    :num="$stat['num']" 
                    :label="$stat['label']" 
                    :sub="$stat['sub']" 
                />
            @endforeach
        </div>

        {{-- Columns --}}
        <div class="overview-columns">
            
            {{-- Recent Activity --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-clock-rotate-left"></i> آخرین فعالیت‌ها</h3>
                </div>
                <div id="recent-activity">
                    @foreach($recentActivities as $activity)
                        <div class="activity-item">
                            <span><i class="fas fa-{{ $activity['icon'] }}"></i></span>
                            <div>
                                <strong>{{ $activity['code'] }}</strong>
                                <small>{{ $activity['detail'] }}</small>
                            </div>
                            <em class="{{ $activity['status_class'] }}">{{ $activity['status'] }}</em>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Followups --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-triangle-exclamation"></i> پیگیری‌های مهم</h3>
                </div>
                <div id="followup-list">
                    @foreach($followups as $item)
                        <div class="activity-item followup">
                            <span><i class="fas fa-bell"></i></span>
                            <div>
                                <strong>{{ $item['name'] }}</strong>
                                <small>{{ $item['detail'] }}</small>
                            </div>
                            <em>{{ $item['date'] }}</em>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</div>