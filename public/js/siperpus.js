/* ═══════════════════════════════════════
   SIPERPUS — Premium JavaScript Engine
   ═══════════════════════════════════════ */

// ── PRELOADER ──
window.addEventListener('load', function() {
    setTimeout(function() {
        var p = document.getElementById('preloader');
        if (p) p.classList.add('fade-out');
    }, 700);
});

// ── SIDEBAR TOGGLE ──
(function() {
    var sidebar = document.getElementById('sidebar');
    var toggle = document.getElementById('sidebarToggle');
    var overlay = document.getElementById('sidebarOverlay');

    if (toggle && sidebar && overlay) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.add('show');
            overlay.classList.add('show');
        });
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });
    }
})();

// ── NOTIFICATION DROPDOWN ──
(function() {
    var bell = document.getElementById('notifBell');
    var dropdown = document.getElementById('notifDropdown');

    if (bell && dropdown) {
        var badge = bell.querySelector('.notif-badge');
        
        if (badge) {
            var currentCount = badge.innerText.trim();
            var savedCount = localStorage.getItem('siperpus_notif_count');
            if (savedCount === currentCount) {
                badge.style.display = 'none';
            }
        }

        bell.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
            
            if (badge) {
                badge.style.display = 'none';
                localStorage.setItem('siperpus_notif_count', badge.innerText.trim());
            }
        });
        document.addEventListener('click', function() {
            dropdown.classList.remove('show');
        });
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
})();

// ── DELETE CONFIRMATION ──
document.querySelectorAll('[data-confirm]').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (!confirm(el.getAttribute('data-confirm'))) {
            e.preventDefault();
        }
    });
});

// ── DARK MODE TOGGLE ──
(function() {
    var btn = document.createElement('button');
    btn.className = 'theme-toggle-btn';
    btn.id = 'themeToggle';
    btn.title = 'Toggle Dark Mode';

    // Inject to Topbar before user-pill
    var topbar = document.querySelector('.topbar');
    if (topbar) {
        btn.classList.add('topbar-toggle');
        var userPill = topbar.querySelector('.user-pill, .admin-pill');
        if (userPill) {
            // Check if userPill is inside a d-flex wrapper
            var parent = userPill.parentNode;
            if (parent.classList.contains('d-flex')) {
                parent.insertBefore(btn, userPill);
            } else {
                var wrapper = document.createElement('div');
                wrapper.className = 'd-flex align-items-center gap-3';
                parent.insertBefore(wrapper, userPill);
                wrapper.appendChild(btn);
                wrapper.appendChild(userPill);
            }
        } else {
            topbar.appendChild(btn);
        }
    } else {
        document.body.appendChild(btn);
    }

    var currentTheme = localStorage.getItem('siperpus_theme') || 'light';
    
    function applyTheme(theme) {
        if(theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            btn.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            document.documentElement.removeAttribute('data-theme');
            btn.innerHTML = '<i class="fas fa-moon"></i>';
        }
    }

    applyTheme(currentTheme);

    btn.addEventListener('click', function() {
        currentTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem('siperpus_theme', currentTheme);
        applyTheme(currentTheme);
    });
})();
