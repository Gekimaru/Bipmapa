<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <nav aria-label="Okruszki">
            <a href="/">bipmap</a> / <a href="/notices">Zamawiający</a> / <span aria-current="page"><?= $e($authority['name']) ?></span>
        </nav>

        <header>
            <p>NIP: <?= $e($authority['nip']) ?></p>
            <h1><?= $e($authority['name']) ?></h1>
            <p><?= $e($authority['description']) ?></p>
            <p>
                <button type="button">Obserwuj (<?= $e($authority['followers']) ?>)</button>
                <a href="<?= $e($authority['website']) ?>" rel="noopener noreferrer">Profil BZP / e-Zamówienia</a>
            </p>
            <dl>
                <dt>Siedziba i adres</dt>
                <dd><?= $e($authority['address']) ?></dd>
                <dt>Lokalizacja administracyjna</dt>
                <dd>Woj. <?= $e($authority['voivodeship']) ?>, powiat: <?= $e($authority['powiat']) ?></dd>
                <dt>Typ zamawiającego</dt>
                <dd><?= $e($authority['orgType']) ?> (<?= $e($authority['type']) ?>)</dd>
            </dl>
        </header>

        <section aria-labelledby="stats-heading">
            <h2 id="stats-heading">Wskaźniki</h2>
            <dl>
                <dt>Ogłoszenia ogółem</dt>
                <dd><?= $e($authority['total']) ?></dd>
                <dt>W toku (aktywne)</dt>
                <dd><?= $e($authority['active']) ?></dd>
                <dt>Rozstrzygnięte</dt>
                <dd><?= $e($authority['resolved']) ?></dd>
                <dt>Szacunek budżetów (PLN, z VAT)</dt>
                <dd><?= $e($authority['budget']) ?></dd>
            </dl>
        </section>

        <section aria-labelledby="geo-heading">
            <h2 id="geo-heading">Geolokalizacja siedziby</h2>
            <p><?= $e($authority['lat']) ?>&deg; N, <?= $e($authority['lng']) ?>&deg; E &ndash; lokalizacja <?= $e($authority['precision']) ?></p>
            <p><a href="/">Otwórz na pełnej mapie</a></p>
            <details>
                <summary>Zgłoś błędną lokalizację</summary>
                <form action="/authorities/<?= $e($authority['id']) ?>/report" method="post">
                    <p>
                        <label for="report-comment">Opis problemu</label>
                        <textarea id="report-comment" name="comment" rows="3" maxlength="500" required></textarea>
                    </p>
                    <p><button type="submit">Wyślij zgłoszenie</button></p>
                </form>
            </details>
        </section>

        <section aria-labelledby="notices-heading">
            <h2 id="notices-heading">Postępowania i ogłoszenia zamawiającego (<?= count($notices) ?>)</h2>
<?php if ($notices === []): ?>
            <p>Ten zamawiający nie ma jeszcze ogłoszeń.</p>
<?php else: ?>
            <table>
                <caption>Ogłoszenia zamawiającego</caption>
                <thead>
                    <tr>
                        <th scope="col">Tytuł postępowania</th>
                        <th scope="col">Klasyfikacja CPV</th>
                        <th scope="col">Status / typ</th>
                        <th scope="col">Publikacja</th>
                        <th scope="col">Szacunek (PLN)</th>
                        <th scope="col">Akcje</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($notices as $notice): ?>
                    <tr>
                        <td><?= $e($notice['title']) ?><br><?= $e($notice['bzpNumber']) ?></td>
                        <td><?= $e($notice['cpv']) ?></td>
                        <td><?= $e($notice['type']) ?></td>
                        <td><time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time></td>
                        <td><?= $e(number_format($notice['value'], 0, ',', ' ')) ?></td>
                        <td><a href="/notices/<?= $e($notice['id']) ?>">Szczegóły</a></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
<?php endif; ?>
        </section>

        <details>
            <summary>Dodatkowe analizy i alerty</summary>
            <h2>Struktura zamówień wg CPV</h2>
            <ul>
<?php foreach ($cpvShare as $i => $share): ?>
                <li>
                    <label for="share-<?= $e($i) ?>"><?= $e($share['label']) ?></label>
                    <meter id="share-<?= $e($i) ?>" min="0" max="100" value="<?= $e($share['percent']) ?>"><?= $e($share['percent']) ?>%</meter>
                    <?= $e($share['percent']) ?>%
                </li>
<?php endforeach; ?>
            </ul>
        </details>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
