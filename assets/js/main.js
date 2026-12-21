/**
 * MediPulse Hospital Management System - Main JavaScript Engine
 * Provides interactive UI behaviors, tabs, modals, dropdowns, validation, dynamic elements & notifications.
 */

document.addEventListener('DOMContentLoaded', function () {
    // =========================================================================
    // 1. Staff Portals Dropdown (Click & Outside Click Handler)
    // =========================================================================
    const portalDropdowns = document.querySelectorAll('.portal-dropdown');
    portalDropdowns.forEach(function (dropdown) {
        const btn = dropdown.querySelector('.portal-dropdown-btn');
        if (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });
        }
    });

    // Close dropdowns when clicking anywhere outside
    document.addEventListener('click', function (e) {
        portalDropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });
    });

    // =========================================================================
    // 2. Mobile Navigation Menu Toggle
    // =========================================================================
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            navMenu.classList.toggle('open');
            const icon = mobileMenuBtn.querySelector('i');
            if (icon) {
                if (navMenu.classList.contains('open')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                } else {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            }
        });

        // Close menu when clicking nav links
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('open');
                const icon = mobileMenuBtn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            });
        });
    }

    // =========================================================================
    // 3. Smooth Navigation Scrolling with Header Offset & ScrollSpy
    // =========================================================================
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    const headerHeight = document.querySelector('.site-header') ? document.querySelector('.site-header').offsetHeight : 80;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerHeight;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // ScrollSpy for Active Nav Links
    const sections = document.querySelectorAll('section[id], div[id="portal-section"], footer[id="contact"]');
    const navItems = document.querySelectorAll('.nav-menu .nav-link');

    function highlightNav() {
        const scrollPosition = window.scrollY + 120;
        sections.forEach(function (section) {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            if (scrollPosition >= top && scrollPosition < top + height) {
                navItems.forEach(function (link) {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', highlightNav);

    // =========================================================================
    // 4. Header Scroll Effect & Back-to-Top Button
    // =========================================================================
    const header = document.querySelector('.site-header');
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    window.addEventListener('scroll', function () {
        if (window.scrollY > 40) {
            if (header) header.classList.add('scrolled');
        } else {
            if (header) header.classList.remove('scrolled');
        }

        if (scrollTopBtn) {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // =========================================================================
    // 5. Sidebar Toggle for Dashboards
    // =========================================================================
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggleBtn = document.getElementById('sidebar-toggle') || document.querySelector('.nav__toggle');
    if (sidebarToggleBtn && sidebar) {
        sidebarToggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    // =========================================================================
    // 6. Auto Dismiss Alerts
    // =========================================================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 5000);
    });

    // =========================================================================
    // 7. Client-side Live Table Filter
    // =========================================================================
    const tableSearchInputs = document.querySelectorAll('.table-search-input');
    tableSearchInputs.forEach(function (input) {
        input.addEventListener('keyup', function () {
            const filter = input.value.toLowerCase();
            const wrapper = input.closest('.data-table-wrapper') || document;
            const table = wrapper.querySelector('.data-table');
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            }
        });
    });

    // =========================================================================
    // 8. Appointment Date Minimum Constraint (Prevent Today & Past Dates)
    // =========================================================================
    const datePickers = document.querySelectorAll('input[type="date"]');
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split('T')[0];
    datePickers.forEach(function (picker) {
        if (!picker.getAttribute('min')) {
            picker.setAttribute('min', tomorrowStr);
        }
    });

    // =========================================================================
    // 9. Password Confirmation Validator
    // =========================================================================
    const formsWithPass = document.querySelectorAll('form');
    formsWithPass.forEach(function (form) {
        const pass = form.querySelector('input[name="password"], input[name="newpassword"]');
        const confirmPass = form.querySelector('input[name="confirmpassword"]');
        if (pass && confirmPass) {
            form.addEventListener('submit', function (e) {
                if (pass.value !== confirmPass.value) {
                    e.preventDefault();
                    showToast('Passwords do not match! Please check.', 'error');
                    confirmPass.focus();
                }
            });
        }
    });

    // =========================================================================
    // 10. Auth Modal Backdrop & ESC Key Handler
    // =========================================================================
    const authModal = document.getElementById('authModal');
    if (authModal) {
        authModal.addEventListener('click', function (e) {
            if (e.target === authModal) {
                closeAuthModal();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAuthModal();
        }
    });

    // =========================================================================
    // 11. Real-Time Hero Stats Auto-Refresh (AJAX Polling)
    // =========================================================================
    const heroStatsContainer = document.getElementById('heroStats');
    if (heroStatsContainer) {
        const endpoint = heroStatsContainer.dataset.endpoint || 'api/hero-stats.php';
        const statElements = heroStatsContainer.querySelectorAll('[data-stat]');
        let isFetchingStats = false;

        async function refreshHeroStats() {
            if (isFetchingStats || document.hidden) return;
            isFetchingStats = true;
            try {
                const separator = endpoint.includes('?') ? '&' : '?';
                const response = await fetch(`${endpoint}${separator}_=${Date.now()}`, {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) return;

                const data = await response.json();
                if (!data || data.success !== true) return;

                statElements.forEach(function (el) {
                    const key = el.dataset.stat;
                    const value = data[key];
                    if (value === null || value === undefined || value === '') return;

                    const rawVal = Number(value);
                    if (!Number.isFinite(rawVal)) return;

                    const formatted = rawVal.toLocaleString('en-US');
                    if (el.textContent.trim() !== formatted) {
                        el.textContent = formatted;
                        el.classList.remove('stat-updated');
                        void el.offsetWidth; // Restart transition cleanly
                        el.classList.add('stat-updated');
                        setTimeout(function () {
                            el.classList.remove('stat-updated');
                        }, 700);
                    }
                });
            } catch (err) {
                // Ignore transient polling errors so the UI remains stable
            } finally {
                isFetchingStats = false;
            }
        }

        setInterval(refreshHeroStats, 5000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                refreshHeroStats();
            }
        });
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                refreshHeroStats();
            }
        });
    }
});

// =============================================================================
// GLOBAL FUNCTIONS ACCESSIBLE FROM INLINE ONCLICK HANDLERS
// =============================================================================

/**
 * Switch between Sign In and Registration Tabs
 * @param {'login'|'signup'} type 
 * @param {'hero'|'modal'} context 
 */
function switchAuthTab(type, context = 'hero') {
    const prefix = context === 'modal' ? 'modal' : 'hero';
    const loginForm = document.getElementById(`${prefix}LoginForm`);
    const signupForm = document.getElementById(`${prefix}SignupForm`);
    const loginTab = document.getElementById(`${prefix}LoginTab`);
    const signupTab = document.getElementById(`${prefix}SignupTab`);

    if (type === 'login') {
        if (loginForm) loginForm.style.display = 'block';
        if (signupForm) signupForm.style.display = 'none';
        if (loginTab) loginTab.classList.add('active');
        if (signupTab) signupTab.classList.remove('active');
    } else {
        if (loginForm) loginForm.style.display = 'none';
        if (signupForm) signupForm.style.display = 'block';
        if (loginTab) loginTab.classList.remove('active');
        if (signupTab) signupTab.classList.add('active');
    }
}

/**
 * Open Patient Auth Modal
 * @param {'login'|'signup'} type 
 */
function openAuthModal(type = 'login') {
    const modal = document.getElementById('authModal');
    if (modal) {
        switchAuthTab(type, 'modal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        // Fallback: Smooth scroll to in-page auth box
        const portalSection = document.getElementById('portal-section') || document.getElementById('loginBox');
        if (portalSection) {
            const headerOffset = 80;
            const elementPosition = portalSection.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
            switchAuthTab(type, 'hero');
        }
    }
}

/**
 * Close Patient Auth Modal
 */
function closeAuthModal() {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/**
 * Dynamic Multi-Medicine Prescription Row Adder (Doctor Panel)
 */
function addPrescription() {
    const list = document.getElementById('prescriptionList');
    if (!list) return;

    const row = document.createElement('div');
    row.className = 'prescription-row';
    row.innerHTML = `
        <div class="form-group">
            <label>Medicine Name</label>
            <input type="text" name="medicine[]" placeholder="Medicine name (e.g. Paracetamol)" required>
        </div>
        <div class="form-group">
            <label>Dosage</label>
            <input type="text" name="dosage[]" placeholder="e.g. 500mg" required>
        </div>
        <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration[]" placeholder="e.g. 5 days" required>
        </div>
        <div class="form-group">
            <label>Instructions</label>
            <input type="text" name="instructions[]" placeholder="e.g. 1 Tablet after meal">
        </div>
        <button type="button" class="remove-pres" onclick="this.parentElement.remove()" title="Remove Medicine">
            <i class="fa-solid fa-trash"></i>
        </button>
    `;
    list.appendChild(row);
}

/**
 * Toast Notification System
 * @param {string} message 
 * @param {'info'|'success'|'error'|'warning'} type 
 */
function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.position = 'fixed';
        container.style.top = '24px';
        container.style.right = '24px';
        container.style.zIndex = '99999';
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '10px';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const alertClass = type === 'error' ? 'alert-danger' : type === 'success' ? 'alert-success' : type === 'warning' ? 'alert-warning' : 'alert-success';
    toast.className = `alert ${alertClass}`;
    toast.style.minWidth = '280px';
    toast.style.boxShadow = '0 10px 25px rgba(15, 23, 42, 0.15)';
    toast.style.margin = '0';
    toast.style.animation = 'fadeInUp 0.3s ease';
    toast.innerHTML = `<i class="fa-solid fa-${type === 'error' ? 'circle-exclamation' : 'circle-check'}"></i> <span>${message}</span>`;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}

/**
 * Confirmation dialog helper
 */
function confirmAction(message, url) {
    if (confirm(message)) {
        window.location.href = url;
    }
}
