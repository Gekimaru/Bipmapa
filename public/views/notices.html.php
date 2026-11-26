<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <header>
            <p>Moduł analityczny</p>
            <h1>Rejestr ogłoszeń i przetargów publicznych</h1>
            <p>Baza ogłoszeń z Biuletynu Zamówień Publicznych (BZP) oraz portalu e-Zamówienia o zasięgu krajowym i unijnym.</p>
            <p><a href="/">Pokaż na mapie (<?= $e($total) ?>)</a></p>
        </header>

        <section aria-labelledby="search-heading">
            <h2 id="search-heading">Wyszukiwarka ogłoszeń</h2>
            <form action="/notices" method="get" role="search">
                <p>
                    <label for="q">Szukaj w tytułach ogłoszeń</label>
                    <input type="search" id="q" name="q" maxlength="100" value="<?= $e($query) ?>">
                    <button type="submit">Szukaj</button>
                </p>
                <fieldset>
                    <legend>Typ ogłoszenia</legend>
<?php foreach (['all' => 'Wszystkie', 'announcements' => 'Ogłoszenia o zamówieniu', 'results' => 'Wyniki postępowań'] as $value => $label): ?>
                    <input type="radio" id="type-<?= $e($value) ?>" name="type" value="<?= $e($value) ?>"<?= $type === $value ? ' checked' : '' ?>>
                    <label for="type-<?= $e($value) ?>"><?= $e($label) ?> (<?= $e($counts[$value]) ?>)</label>
<?php endforeach; ?>
                </fieldset>
            </form>
        </section>

        <section aria-labelledby="results-heading">
            <h2 id="results-heading"><?= $e($total) ?> wyników (strona <?= $e($page) ?> z <?= $e($lastPage) ?>)</h2>
<?php if ($notices === []): ?>
            <p>Brak ogłoszeń spełniających kryteria.</p>
<?php else: ?>
            <table>
                <caption>Ogłoszenia i wyniki postępowań</caption>
                <thead>
                    <tr>
                        <th scope="col">Typ / status</th>
                        <th scope="col">Numer BZP</th>
                        <th scope="col">Tytuł postępowania</th>
                        <th scope="col">Zamawiający i miejscowość</th>
                        <th scope="col">Kategoria CPV</th>
                        <th scope="col">Data i termin</th>
                        <th scope="col">Wartość szac. (PLN)</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($notices as $notice): ?>
                    <tr>
                        <td><?= $e($notice['type']) ?></td>
                        <td><?= $e($notice['bzpNumber']) ?></td>
                        <td><a href="/notices/<?= $e($notice['id']) ?>"><?= $e($notice['title']) ?></a></td>
                        <td>
                            <a href="/authorities/<?= $e($notice['authorityId']) ?>"><?= $e($notice['authorityName']) ?></a><br>
                            <?= $e($notice['city']) ?>
                        </td>
                        <td><?= $e($notice['cpv']) ?></td>
                        <td>
                            <time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time>
<?php if ($notice['deadline'] !== ''): ?>
                            <br>termin: <time datetime="<?= $e($notice['deadline']) ?>"><?= $e($notice['deadline']) ?></time>
<?php else: ?>
                            <br>rozstrzygnięte
<?php endif; ?>
                        </td>
                        <td><?= $e(number_format($notice['value'], 0, ',', ' ')) ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
<?php endif; ?>

            <nav aria-label="Paginacja">
                <ul>
<?php if ($page > 1): ?>
                    <li><a href="/notices?q=<?= $e(rawurlencode($query)) ?>&amp;type=<?= $e($type) ?>&amp;page=<?= $e($page - 1) ?>" rel="prev">Poprzednia</a></li>
<?php endif; ?>
                    <li>Strona <?= $e($page) ?> z <?= $e($lastPage) ?></li>
<?php if ($page < $lastPage): ?>
                    <li><a href="/notices?q=<?= $e(rawurlencode($query)) ?>&amp;type=<?= $e($type) ?>&amp;page=<?= $e($page + 1) ?>" rel="next">Następna</a></li>
<?php endif; ?>
                </ul>
            </nav>
        </section>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
