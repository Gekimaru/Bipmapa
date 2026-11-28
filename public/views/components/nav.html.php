<?php
$navItems = [
    '/' => 'Mapa zamówień',
    '/notices' => 'Lista przetargów',
    '/saved' => 'Zapisane',
    '/about' => 'O projekcie',
    '/admin' => 'Admin',
    '/login' => 'Zaloguj',
];
?>
    <header>
        <a href="/">bipmap</a>
        <form action="/notices" method="get" role="search">
            <label for="global-search">Szukaj zamawiającego lub przetargu</label>
            <input type="search" id="global-search" name="q" maxlength="100" placeholder="Szukaj zamawiającego lub przetargu...">
            <button type="submit">Szukaj</button>
        </form>
        <nav aria-label="Główna nawigacja">
            <ul>
<?php foreach ($navItems as $path => $label): ?>
                <li><a href="<?= $e($path) ?>"<?= $path === $active ? ' aria-current="page"' : '' ?>><?= $e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>
    </header>
