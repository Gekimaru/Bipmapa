// Theme switch. The inline script in <head> has already set <html data-theme>; this module
// handles the three buttons (light / dark / system), remembers the choice and follows the OS
// preference live while "system" is selected. Modules are deferred, so the DOM is ready here.
const STORAGE_KEY = 'theme';
const root = document.documentElement;
const systemDark = window.matchMedia('(prefers-color-scheme: dark)');
const buttons = document.querySelectorAll('[data-theme-choice]');

/** Saved explicit choice ("light" | "dark"), or null when following the system. */
function savedChoice() {
    try {
        const value = localStorage.getItem(STORAGE_KEY);
        return value === 'light' || value === 'dark' ? value : null;
    } catch {
        return null;
    }
}

function remember(choice) {
    try {
        if (choice === 'system') {
            localStorage.removeItem(STORAGE_KEY); // "system" = no saved decision
        } else {
            localStorage.setItem(STORAGE_KEY, choice);
        }
    } catch {
        // Storage blocked: the theme still applies to this page view.
    }
}

function apply(choice) {
    const systemTheme = systemDark.matches ? 'dark' : 'light';
    root.dataset.theme = choice === 'system' ? systemTheme : choice;
}

/** Exactly one button is pressed: the saved choice, or "system" when nothing is saved. */
function syncButtons() {
    const current = savedChoice() ?? 'system';
    for (const button of buttons) {
        button.setAttribute('aria-pressed', String(button.dataset.themeChoice === current));
    }
}

for (const button of buttons) {
    button.addEventListener('click', () => {
        const choice = button.dataset.themeChoice;
        remember(choice);
        apply(choice);
        syncButtons();
    });
}

// An OS change only matters while following the system; an explicit choice always wins.
systemDark.addEventListener('change', () => {
    if (savedChoice() === null) {
        apply('system');
    }
});

syncButtons();
