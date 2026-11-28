<?php
/**
 * Component: document <head> (meta, title, stylesheets).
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
];
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> | Bipmapa</title>
<?php foreach ($stylesheets as $stylesheet): ?>
    <link rel="stylesheet" href="/styles/<?= $e($stylesheet) ?>.css">
<?php endforeach; ?>
</head>
