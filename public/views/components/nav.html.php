<?php
/**
 * Component: site header with search and main navigation.
 * Props: string $active - path of the current page, marked with aria-current.
 *
 * @var string $active
 */
$navItems = [
    '/' => 'Mapa zamówień',
    '/notices' => 'Lista przetargów',
    '/saved' => 'Zapisane',
    '/about' => 'O projekcie',
    '/admin' => 'Admin',
    '/login' => 'Zaloguj',
];
?>
<header class="topbar">
    <a class="brand" href="/"><span class="brand__mark" aria-hidden="true"></span>bipmap</a>
    <form class="search" action="/notices" method="get" role="search">
        <label class="visually-hidden" for="global-search">Szukaj zamawiającego lub przetargu</label>
        <input type="search" id="global-search" name="q" maxlength="100" placeholder="Szukaj zamawiającego lub przetargu...">
        <button type="submit" class="btn btn--primary">Szukaj</button>
    </form>
    <nav class="main-nav" aria-label="Główna nawigacja">
        <ul>
<?php foreach ($navItems as $href => $label): ?>
            <li><a href="<?= $e($href) ?>"<?= $href === $active ? ' aria-current="page"' : '' ?>><?= $e($label) ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
</header>
