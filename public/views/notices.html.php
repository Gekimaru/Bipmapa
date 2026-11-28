    <main id="content" class="page">
        <header class="page-header">
            <p class="eyebrow">Moduł analityczny</p>
            <h1>Rejestr ogłoszeń i przetargów publicznych</h1>
            <p class="muted">Baza ogłoszeń z Biuletynu Zamówień Publicznych (BZP) oraz portalu e-Zamówienia o zasięgu krajowym i unijnym.</p>
            <p><a class="btn btn--primary" href="/">Pokaż na mapie (<?= $e($total) ?>)</a></p>
        </header>

        <section class="card" aria-labelledby="search-heading">
            <h2 id="search-heading" class="visually-hidden">Wyszukiwarka ogłoszeń</h2>
            <form action="/notices" method="get" role="search">
                <p class="search-row">
                    <label for="q">Szukaj w tytułach ogłoszeń</label>
                    <input type="search" id="q" name="q" maxlength="100" value="<?= $e($query) ?>">
                    <button type="submit" class="btn btn--primary">Szukaj</button>
                </p>
                <fieldset class="segmented">
                    <legend class="visually-hidden">Typ ogłoszenia</legend>
<?php foreach (['all' => 'Wszystkie', 'announcements' => 'Ogłoszenia o zamówieniu', 'results' => 'Wyniki postępowań'] as $value => $label): ?>
                    <input type="radio" id="type-<?= $e($value) ?>" name="type" value="<?= $e($value) ?>"<?= $type === $value ? ' checked' : '' ?>>
                    <label for="type-<?= $e($value) ?>"><?= $e($label) ?> (<?= $e($counts[$value]) ?>)</label>
<?php endforeach; ?>
                </fieldset>
            </form>
        </section>

        <section class="card" aria-labelledby="results-heading">
            <h2 id="results-heading"><?= $e($total) ?> wyników (strona <?= $e($page) ?> z <?= $e($lastPage) ?>)</h2>
<?php if ($notices === []): ?>
            <p>Brak ogłoszeń spełniających kryteria.</p>
<?php else: ?>
            <div class="table-wrap" tabindex="0" role="region" aria-labelledby="results-heading">
                <table class="data-table data-table--stack">
                    <caption class="visually-hidden">Ogłoszenia i wyniki postępowań</caption>
                    <thead>
                        <tr>
                            <th scope="col">Typ / status</th>
                            <th scope="col">Numer BZP</th>
                            <th scope="col">Tytuł postępowania</th>
                            <th scope="col">Zamawiający i miejscowość</th>
                            <th scope="col">Kategoria CPV</th>
                            <th scope="col">Data i termin</th>
                            <th scope="col" class="num">Wartość szac. (PLN)</th>
                        </tr>
                    </thead>
                    <tbody>
<?php foreach ($notices as $notice): ?>
                        <tr>
                            <td data-label="Typ / status"><span class="badge <?= $notice['status'] === 'active' ? 'badge--success' : 'badge--info' ?>"><?= $e($notice['type']) ?></span></td>
                            <td data-label="Numer BZP" class="mono"><?= $e($notice['bzpNumber']) ?></td>
                            <td data-label="Tytuł"><a href="/notices/<?= $e($notice['id']) ?>"><?= $e($notice['title']) ?></a></td>
                            <td data-label="Zamawiający">
                                <a href="/authorities/<?= $e($notice['authorityId']) ?>"><?= $e($notice['authorityName']) ?></a><br>
                                <span class="muted"><?= $e($notice['city']) ?></span>
                            </td>
                            <td data-label="CPV"><?= $e($notice['cpv']) ?></td>
                            <td data-label="Data i termin">
                                <time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time>
<?php if ($notice['deadline'] !== ''): ?>
                                <br>termin: <time datetime="<?= $e($notice['deadline']) ?>"><?= $e($notice['deadline']) ?></time>
<?php else: ?>
                                <br><span class="muted">rozstrzygnięte</span>
<?php endif; ?>
                            </td>
                            <td data-label="Wartość (PLN)" class="num"><?= $e(number_format($notice['value'], 0, ',', ' ')) ?></td>
                        </tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
<?php endif; ?>

            <nav class="pagination" aria-label="Paginacja">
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
