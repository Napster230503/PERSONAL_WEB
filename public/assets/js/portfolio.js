const root = document.documentElement;
const theme = document.querySelector('.theme-switcher');
const themeTrigger = theme.querySelector('summary');
const themeOptions = theme.querySelectorAll('[data-theme-option]');

function updateThemeOptions() {
    for (const option of themeOptions) {
        option.setAttribute('aria-pressed', String(option.dataset.themeOption === root.dataset.themeChoice));
    }
}

updateThemeOptions();
theme.addEventListener('click', (event) => {
    const option = event.target.closest('[data-theme-option]');
    if (option) {
        document.dispatchEvent(new CustomEvent('portfolio:theme', { detail: option.dataset.themeOption }));
        updateThemeOptions();
        theme.open = false;
        themeTrigger.focus();
    }
});
document.addEventListener('click', (event) => {
    if (!theme.contains(event.target)) {
        theme.open = false;
    }
});

const mobile = window.matchMedia('(max-width: 991.98px)');
const penHoverAvailable = window.matchMedia('(any-hover: hover) and (any-pointer: fine)');
const sidebar = document.getElementById('portfolio-sidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarClose = sidebar.querySelector('[data-sidebar-dismiss]');
const backdrop = document.querySelector('.sidebar-backdrop');
const pageRegions = document.querySelectorAll('.portfolio-topbar, .app-main, .portfolio-footer, .skip-link');
let hoverPointer = null;
let sidebarHasKeyboardFocus = false;

function syncSidebarPreview() {
    const open = root.dataset.sidebarOpen === 'true';
    const collapsed = root.dataset.sidebarCollapsed === 'true';
    const preview = !mobile.matches && collapsed && (hoverPointer !== null || sidebarHasKeyboardFocus);
    root.toggleAttribute('data-sidebar-preview', preview);
    sidebarToggle.setAttribute('aria-expanded', String(mobile.matches ? open : !collapsed || preview));
}

function syncSidebar() {
    const open = mobile.matches && root.dataset.sidebarOpen === 'true';
    sidebar.inert = mobile.matches && !open;
    backdrop.hidden = !open;
    for (const region of pageRegions) {
        region.inert = open;
    }
    syncSidebarPreview();
}

function closeSidebar() {
    if (root.dataset.sidebarOpen === 'true') {
        delete root.dataset.sidebarOpen;
        syncSidebar();
        sidebarToggle.focus();
    }
}

syncSidebar();
mobile.addEventListener('change', () => {
    const focusInSidebar = sidebar.contains(document.activeElement);
    const closeButtonFocused = document.activeElement === sidebarClose;
    hoverPointer = null;
    sidebarHasKeyboardFocus = focusInSidebar && document.activeElement.matches(':focus-visible');
    delete root.dataset.sidebarOpen;
    syncSidebar();
    if ((mobile.matches && focusInSidebar) || closeButtonFocused) {
        sidebarToggle.focus();
    }
});
sidebarToggle.addEventListener('click', () => {
    if (mobile.matches) {
        root.dataset.sidebarOpen = 'true';
        syncSidebar();
        sidebarClose.focus();
        return;
    }

    const collapsed = root.dataset.sidebarCollapsed === 'true';
    hoverPointer = null;
    root.dataset.sidebarCollapsed = String(!collapsed);
    syncSidebar();
    try {
        localStorage.setItem('sidebar-state', collapsed ? 'expanded' : 'collapsed');
    } catch {
        // The sidebar remains usable when storage is unavailable.
    }
});
sidebar.addEventListener('pointerenter', (event) => {
    const canHover = event.pointerType === 'mouse' || (event.pointerType === 'pen' && penHoverAvailable.matches);
    if (!mobile.matches && canHover && root.dataset.sidebarCollapsed === 'true' && event.buttons === 0) {
        hoverPointer = event.pointerId;
        syncSidebarPreview();
    }
});
function endSidebarHover(event) {
    if (event.pointerId === hoverPointer) {
        hoverPointer = null;
        syncSidebarPreview();
    }
}

sidebar.addEventListener('pointerleave', endSidebarHover);
sidebar.addEventListener('pointercancel', endSidebarHover);
penHoverAvailable.addEventListener('change', () => {
    if (!penHoverAvailable.matches) {
        hoverPointer = null;
        syncSidebarPreview();
    }
});
sidebar.addEventListener('focusin', (event) => {
    sidebarHasKeyboardFocus = event.target.matches(':focus-visible');
    syncSidebarPreview();
});
sidebar.addEventListener('focusout', (event) => {
    if (!sidebar.contains(event.relatedTarget)) {
        sidebarHasKeyboardFocus = false;
        syncSidebarPreview();
    }
});
sidebarClose.addEventListener('click', closeSidebar);
backdrop.addEventListener('click', closeSidebar);
sidebar.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
        closeSidebar();
    }
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        if (theme.open) {
            theme.open = false;
            themeTrigger.focus();
        } else if (root.hasAttribute('data-sidebar-preview')) {
            hoverPointer = null;
            sidebarHasKeyboardFocus = false;
            syncSidebarPreview();
            if (sidebar.contains(document.activeElement)) {
                sidebarToggle.focus();
            }
        } else {
            closeSidebar();
        }
    }
});

const homeNav = document.querySelector('[data-home-navigation]');
if (homeNav) {
    const overview = homeNav.querySelector('[data-home-overview]');
    const sections = homeNav.querySelectorAll('[data-home-section]');
    const updateCurrentLocation = () => {
        const fragment = window.location.hash.slice(1);
        let hasSection = false;
        for (const section of sections) {
            if (fragment === section.dataset.homeSection) {
                section.setAttribute('aria-current', 'location');
                hasSection = true;
            } else {
                section.removeAttribute('aria-current');
            }
        }
        if (hasSection) {
            overview.removeAttribute('aria-current');
        } else {
            overview.setAttribute('aria-current', 'page');
        }
    };
    window.addEventListener('hashchange', updateCurrentLocation);
    updateCurrentLocation();
}

for (const form of document.querySelectorAll('[data-submit-feedback]')) {
    const submit = form.querySelector('button[type="submit"]');
    const caption = submit.querySelector('[data-submit-label]');
    const spinner = submit.querySelector('[data-submit-spinner]');
    const idleCaption = caption.textContent;

    form.addEventListener('submit', () => {
        submit.disabled = true;
        caption.textContent = form.dataset.submitFeedback;
        spinner.hidden = false;
        form.setAttribute('aria-busy', 'true');
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        caption.textContent = idleCaption;
        spinner.hidden = true;
        form.removeAttribute('aria-busy');
    });
}

for (const dismiss of document.querySelectorAll('[data-dismiss-notice]')) {
    dismiss.addEventListener('click', () => {
        dismiss.closest('.portfolio-notice').remove();
        document.getElementById('name').focus();
    });
}
