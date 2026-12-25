/**
 * Responsive navigation: off-canvas sidebar drawer below the `lg` breakpoint.
 * On desktop the sidebar is persistent and this module stays out of the way.
 *
 * While the drawer is open:
 *  - the rest of the page is inert (not focusable, hidden from assistive tech)
 *  - Tab / Shift+Tab wrap inside the drawer (explicit focus trap)
 *  - Escape closes the drawer
 *  - background scrolling is locked
 *
 * While the drawer is closed on mobile, the sidebar itself is inert so its
 * off-screen links cannot be reached by keyboard.
 *
 * Fails silently if the required elements are not on the page.
 */

const DESKTOP_QUERY = '(min-width: 64rem)'; // matches Tailwind's `lg`

const FOCUSABLE_SELECTOR = [
    'a[href]',
    'area[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    'summary',
    '[contenteditable="true"]',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

export function initNavigation() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const sidebar = document.querySelector('[data-nav-sidebar]');

    if (!toggle || !sidebar) {
        return;
    }

    const backdrop = document.querySelector('[data-nav-backdrop]');
    const closeButton = document.querySelector('[data-nav-close]');
    const inertTargets = document.querySelectorAll('[data-nav-inert]');
    const desktop = window.matchMedia(DESKTOP_QUERY);
    const root = document.documentElement;

    let isOpen = false;
    let previousOverflow = '';

    // Lets the drawer itself receive focus when it has no focusable children.
    if (!sidebar.hasAttribute('tabindex')) {
        sidebar.setAttribute('tabindex', '-1');
    }

    function getFocusableElements() {
        return Array.from(sidebar.querySelectorAll(FOCUSABLE_SELECTOR)).filter(
            (element) =>
                !element.matches(':disabled') &&
                !element.closest('[hidden], [inert]') &&
                element.getClientRects().length > 0,
        );
    }

    // On mobile, a closed drawer is off-screen and must not be keyboard-reachable.
    function syncSidebarInert() {
        sidebar.inert = !desktop.matches && !isOpen;
    }

    function onKeydown(event) {
        if (event.key === 'Escape') {
            setOpen(false);
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = getFocusableElements();

        // Nothing to tab to: keep focus on the drawer itself.
        if (focusable.length === 0) {
            event.preventDefault();
            sidebar.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;
        const focusIsOutside = !sidebar.contains(active);

        if (event.shiftKey) {
            // Shift+Tab from the first element (or the drawer itself) wraps to the last.
            if (active === first || active === sidebar || focusIsOutside) {
                event.preventDefault();
                last.focus();
            }
        } else if (active === last || focusIsOutside) {
            // Tab from the last element wraps to the first.
            event.preventDefault();
            first.focus();
        }
    }

    function focusInitialElement() {
        const focusable = getFocusableElements();

        if (closeButton && focusable.includes(closeButton)) {
            closeButton.focus();
        } else if (focusable.length > 0) {
            focusable[0].focus();
        } else {
            sidebar.focus();
        }
    }

    function setOpen(open, { restoreFocus = true } = {}) {
        if (open === isOpen) {
            return;
        }

        // The drawer is a mobile-only pattern.
        if (open && desktop.matches) {
            return;
        }

        isOpen = open;

        sidebar.dataset.open = String(open);
        toggle.setAttribute('aria-expanded', String(open));

        if (backdrop) {
            backdrop.hidden = !open;
        }

        if (open) {
            previousOverflow = root.style.overflow;
            root.style.overflow = 'hidden';
        } else {
            root.style.overflow = previousOverflow;
        }

        // Background is inert only while open; the sidebar is inert only while closed on mobile.
        inertTargets.forEach((element) => {
            element.inert = open;
        });
        syncSidebarInert();

        if (open) {
            document.addEventListener('keydown', onKeydown);
            focusInitialElement();
        } else {
            document.removeEventListener('keydown', onKeydown);

            if (restoreFocus) {
                toggle.focus();
            }
        }
    }

    toggle.addEventListener('click', () => setOpen(true));
    closeButton?.addEventListener('click', () => setOpen(false));
    backdrop?.addEventListener('click', () => setOpen(false));

    // Crossing the breakpoint: reset drawer state so desktop is never affected.
    desktop.addEventListener('change', () => {
        if (desktop.matches) {
            const focusWasInDrawer = sidebar.contains(document.activeElement);

            // Closing without restoring focus: the toggle is hidden on desktop.
            setOpen(false, { restoreFocus: false });

            // If focus was on a control that is now hidden (such as the close
            // button), move it to the first visible link instead of losing it.
            if (focusWasInDrawer && !sidebar.contains(document.activeElement)) {
                const [firstVisible] = getFocusableElements();
                (firstVisible ?? sidebar).focus();
            }
        }

        syncSidebarInert();
    });

    syncSidebarInert();
}