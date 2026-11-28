<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <div>
    <aside aria-labelledby="modules-heading">
        <h2 id="modules-heading">Moduły systemu</h2>
        <nav aria-label="Panel administratora">
            <ul>
                <li><a href="/admin" aria-current="page">Przegląd systemu</a></li>
                <li><a href="/admin">Import danych z BZP</a></li>
                <li><a href="/admin">Kolejka geokodowania (<?= $e($counts['toGeocode']) ?>)</a></li>
                <li><a href="/admin">Zgłoszenia korekt (<?= $e($counts['reports']) ?>)</a></li>
                <li><a href="/admin">Dziennik zadań</a></li>
            </ul>
        </nav>
        <p><a href="/">Powrót do mapy</a></p>
    </aside>

    <main id="content">
        <header>
            <p>Moduł zarządzania</p>
            <h1>Przegląd systemu</h1>
            <p>Główny pulpit operacyjny, kluczowe wskaźniki BZP i status procesów w tle.</p>
            <button type="button">Odśwież stan</button>
        </header>

        <section aria-labelledby="kpi-heading">
            <h2 id="kpi-heading">Wskaźniki</h2>
            <dl>
                <dt>Ostatni import</dt>
                <dd><?= $e($imports[0]['date']) ?> (<?= $e($imports[0]['status']) ?>)</dd>
                <dt>Ogłoszenia dziś</dt>
                <dd><?= $e(number_format($counts['today'], 0, ',', ' ')) ?></dd>
                <dt>Zamawiający w bazie</dt>
                <dd><?= $e(number_format($counts['authorities'], 0, ',', ' ')) ?></dd>
                <dt>Do geokodowania</dt>
                <dd><?= $e($counts['toGeocode']) ?></dd>
                <dt>Lokalizacje przybliżone</dt>
                <dd><?= $e($counts['approx']) ?></dd>
            </dl>
        </section>

        <section aria-labelledby="imports-heading">
            <h2 id="imports-heading">Import BZP</h2>
            <table>
                <caption>Historia importów</caption>
                <thead>
                    <tr>
                        <th scope="col">Data</th>
                        <th scope="col">Pobrano</th>
                        <th scope="col">Dodano</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($imports as $import): ?>
                    <tr>
                        <td><?= $e($import['date']) ?></td>
                        <td><?= $e($import['fetched']) ?></td>
                        <td><?= $e($import['added']) ?></td>
                        <td><?= $e($import['status']) ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
            <p><button type="button">Uruchom import</button></p>
        </section>

        <section aria-labelledby="geo-heading">
            <h2 id="geo-heading">Geokodowanie OSM &ndash; kolejka (<?= count($geocodingQueue) ?>)</h2>
            <ul>
<?php foreach ($geocodingQueue as $item): ?>
                <li><?= $e($item['authority']) ?> &ndash; <?= $e($item['reason']) ?></li>
<?php endforeach; ?>
            </ul>
        </section>

        <section aria-labelledby="events-heading">
            <h2 id="events-heading">Ostatnie zdarzenia systemowe</h2>
            <ul>
<?php foreach ($events as $event): ?>
                <li>
                    <?= $e($event['time']) ?>
                    <code><?= $e($event['job']) ?></code>
                    <?= $e($event['level']) ?>: <?= $e($event['text']) ?>
                </li>
<?php endforeach; ?>
            </ul>
        </section>
    </main>
    </div>
<?php require __DIR__ . '/components/footer.html.php'; ?>
