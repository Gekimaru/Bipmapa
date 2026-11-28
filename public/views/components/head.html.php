<?php
/**
 * Component: document <head> (meta, title, theme bootstrap, stylesheets, scripts).
 * Props: string $pageTitle - page name shown before "| Bipmapa" in the title.
 *
 * @var string $pageTitle
 */

// Order matters: tokens first (variables), then base and layout, then components (one file each).
$stylesheets = [
    'tokens',
    'base',
    'layout',
    'components/buttons',
    'components/forms',
    'components/navigation',
    'components/cards',
    'components/badges',
    'components/disclosure',
    'components/map',
    'components/tables',
    'components/lists',
    'components/theme-switch',
];
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title><?= $e($pageTitle) ?> | Bipmapa</title>
    <!-- Theme before any CSS, so the page never flashes in the wrong theme (FOUC).
         Saved choice (localStorage "theme") wins, otherwise the OS preference. -->
    <script>
        (() => {
            let saved = null;
            try {
                saved = localStorage.getItem('theme');
            } catch {
                saved = null; // storage blocked (privacy mode)
            }
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme =
                saved === 'light' || saved === 'dark' ? saved : (prefersDark ? 'dark' : 'light');
        })();
    </script>
<?php foreach ($stylesheets as $stylesheet): ?>
    <link rel="stylesheet" href="/styles/<?= $e($stylesheet) ?>.css">
<?php endforeach; ?>
    <script type="module" src="/js/theme.js"></script>
</head>
