@props(['active' => ''])

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <img src="{{ asset('images/logo.jpeg') }}" alt="logo" class="logo" />
        </div>
        <div class="brand-text">
            <h4>راهنمای معاملات عروج</h4>
        </div>
    </div>

    {{-- نمای کلی --}}
    <a class="tab-btn {{ $active === 'overview' ? 'active' : '' }}"
       href="{{ route('admin.dashboard') }}" wire:navigate>
        <i class="fas fa-gauge-high"></i> نمای کلی
    </a>

    {{-- ⭐ املاک (ثبت ملک — بدون معامله) --}}
    <a class="tab-btn {{ $active === 'properties' ? 'active' : '' }}"
       href="{{ route('admin.properties.list') }}" wire:navigate>
        <i class="fas fa-building"></i> املاک
        <span class="badge">3</span>
    </a>

    {{-- ⭐ معاملات — خرید --}}
    <a class="tab-btn {{ $active === 'purchase' ? 'active' : '' }}"
       href="{{ route('admin.transactions.purchase') }}" wire:navigate>
        <i class="fas fa-shopping-cart"></i> خرید
        <span class="badge">3</span>
    </a>

    {{-- ⭐ معاملات — فروش --}}
    <a class="tab-btn {{ $active === 'sales' ? 'active' : '' }}"
       href="{{ route('admin.transactions.sales') }}" wire:navigate>
        <i class="fas fa-hand-holding-usd"></i> فروش
        <span class="badge">3</span>
    </a>

    {{-- ⭐ معاملات — کرایه --}}
    <a class="tab-btn {{ $active === 'rent' ? 'active' : '' }}"
       href="{{ route('admin.transactions.rent') }}" wire:navigate>
        <i class="fas fa-home"></i> کرایه
        <span class="badge">3</span>
    </a>

    {{-- ⭐ معاملات — بیع وفا --}}
    <a class="tab-btn {{ $active === 'bail' ? 'active' : '' }}"
       href="{{ route('admin.transactions.bail') }}" wire:navigate>
        <i class="fas fa-handshake"></i> بیع وفا
        <span class="badge">3</span>
    </a>

    {{-- مصارف --}}
    <a class="tab-btn {{ $active === 'expenses' ? 'active' : '' }}"
       href="{{ route('admin.expenses') }}" wire:navigate>
        <i class="fas fa-receipt"></i> مصارف
        <span class="badge">3</span>
    </a>

    {{-- ⭐ اسناد (route جدید: documents.index) --}}
    <a class="tab-btn {{ $active === 'documents' ? 'active' : '' }}"
       href="{{ route('admin.documents.index') }}" wire:navigate>
        <i class="fas fa-folder-open"></i> اسناد
        <span class="badge">4</span>
    </a>

    {{-- درآمد --}}
    <a class="tab-btn {{ $active === 'income' ? 'active' : '' }}"
       href="{{ route('admin.income') }}" wire:navigate>
        <i class="fas fa-coins"></i> درآمد
        <span class="badge">3</span>
    </a>

    {{-- آمار --}}
    <a class="tab-btn {{ $active === 'statistics' ? 'active' : '' }}"
       href="{{ route('admin.statistics') }}" wire:navigate>
        <i class="fas fa-chart-bar"></i> آمار
    </a>

    {{-- تنظیمات برند --}}
    <a class="tab-btn {{ $active === 'settings' ? 'active' : '' }}"
       href="{{ route('admin.settings') }}" wire:navigate>
        <i class="fas fa-cog"></i> تنظیمات برند
        <span class="badge">3</span>
    </a>

    {{-- بکاپ --}}
    <a class="tab-btn {{ $active === 'backup' ? 'active' : '' }}"
       href="{{ route('admin.backup') }}" wire:navigate>
        <i class="fas fa-database"></i> بکاپ
    </a>
</aside>