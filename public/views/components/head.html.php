<?php
/**
 * Component: document <head> (meta, title, stylesheets).
 * Props: string $pageTitle - page name shown before "| Bipmapa" in the title.
 *
 * @var string $pageTitle
 */
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> | Bipmapa</title>
    <link rel="stylesheet" href="/styles/main.css">
</head>
