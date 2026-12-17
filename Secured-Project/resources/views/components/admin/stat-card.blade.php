@props(['icon', 'num', 'label', 'sub' => null])

<div class="stat-item">
    <span class="stat-icon">
        <i class="fas fa-{{ $icon }}"></i>
    </span>
    <div class="stat-num">{{ $num }}</div>
    <div class="stat-label">{{ $label }}</div>
    @if($sub)
        <div class="stat-sub">{{ $sub }}</div>
    @endif
</div>