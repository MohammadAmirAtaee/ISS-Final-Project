/**
 * App JavaScript — حداقلی
 * 
 * در Livewire 4، اکثر تعاملات UI (تب‌ها، مودال‌ها، فیلترها)
 * به صورت خودکار توسط Livewire مدیریت می‌شوند.
 * 
 * این فایل فقط شامل چیزهایی است که Livewire نمی‌تواند:
 * - Dark Mode با LocalStorage
 * - تاریخ شمسی
 * - Toggle Sidebar در موبایل (اگر Alpine.js کافی نباشد)
 */

// Dark Mode — Persistence با LocalStorage
document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeToggle) {
            themeToggle.querySelector('i').className = 'fas fa-sun';
        }
    }
    
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
            }
        });
    }
});

// تاریخ شمسی — با Intl API (بدون پکیج)
document.addEventListener('DOMContentLoaded', () => {
    const dateEl = document.getElementById('currentDate');
    if (dateEl && !dateEl.textContent.trim()) {
        const now = new Date();
        dateEl.textContent = new Intl.DateTimeFormat('fa-IR', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).format(now);
    }
});

// Sidebar Toggle — موبایل
document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburgerBtn');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    
    if (hamburger && sidebar) {
        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            if (mainContent) mainContent.classList.toggle('expanded');
        });
    }
});