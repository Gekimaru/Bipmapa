    <div class="admin-shell">
    <aside class="admin-sidebar" aria-labelledby="modules-heading">
        <h2 id="modules-heading">Moduły systemu</h2>
        <nav class="side-nav" aria-label="Panel administratora">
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
        <header class="page-header">
            <p class="eyebrow">Moduł zarządzania</p>
            <h1>Przegląd systemu</h1>
            <p class="muted">Główny pulpit operacyjny, kluczowe wskaźniki BZP i status procesów w tle.</p>
            <button type="button" class="btn btn--ghost btn--sm">Odśwież stan</button>
        </header>

        <section aria-labelledby="kpi-heading">
            <h2 id="kpi-heading" class="visually-hidden">Wskaźniki</h2>
            <dl class="stat-grid">
                <div class="stat">
                    <dt>Ostatni import</dt>
                    <dd><?= $e($imports[0]['date']) ?></dd>
                    <dd><span class="badge <?= $imports[0]['status'] === 'OK' ? 'badge--success' : 'badge--danger' ?>"><?= $e($imports[0]['status']) ?></span></dd>
                </div>
                <div class="stat">
                    <dt>Ogłoszenia dziś</dt>
                    <dd><?= $e(number_format($counts['today'], 0, ',', ' ')) ?></dd>
                </div>
                <div class="stat">
                    <dt>Zamawiający w bazie</dt>
                    <dd><?= $e(number_format($counts['authorities'], 0, ',', ' ')) ?></dd>
                </div>
                <div class="stat">
                    <dt>Do geokodowania</dt>
                    <dd><?= $e($counts['toGeocode']) ?></dd>
                </div>
                <div class="stat">
                    <dt>Lokalizacje przybliżone</dt>
                    <dd><?= $e($counts['approx']) ?></dd>
                </div>
            </dl>
        </section>

        <section class="card" aria-labelledby="imports-heading">
            <h2 id="imports-heading">Import BZP</h2>
            <div class="table-wrap" tabindex="0" role="region" aria-labelledby="imports-heading">
                <table class="data-table">
                    <caption class="visually-hidden">Historia importów</caption>
                    <thead>
                        <tr>
                            <th scope="col">Data</th>
                            <th scope="col" class="num">Pobrano</th>
                            <th scope="col" class="num">Dodano</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
<?php foreach ($imports as $import): ?>
                        <tr>
                            <td><?= $e($import['date']) ?></td>
                            <td class="num"><?= $e($import['fetched']) ?></td>
                            <td class="num"><?= $e($import['added']) ?></td>
                            <td><span class="badge <?= $import['status'] === 'OK' ? 'badge--success' : 'badge--danger' ?>"><?= $e($import['status']) ?></span></td>
                        </tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="actions"><button type="button" class="btn btn--primary">Uruchom import</button></p>
        </section>

        <section class="card" aria-labelledby="geo-heading">
            <h2 id="geo-heading">Geokodowanie OSM - kolejka (<?= count($geocodingQueue) ?>)</h2>
            <ul class="plain-list">
<?php foreach ($geocodingQueue as $item): ?>
                <li><strong><?= $e($item['authority']) ?></strong> - <?= $e($item['reason']) ?></li>
<?php endforeach; ?>
            </ul>
        </section>

        <section class="card" aria-labelledby="events-heading">
            <h2 id="events-heading">Ostatnie zdarzenia systemowe</h2>
            <ul class="plain-list">
<?php foreach ($events as $event): ?>
                <li>
                    <span class="mono"><?= $e($event['time']) ?></span>
                    <code><?= $e($event['job']) ?></code>
                    <span class="badge <?= $event['level'] === 'Sukces' ? 'badge--success' : 'badge--info' ?>"><?= $e($event['level']) ?></span>
                    <?= $e($event['text']) ?>
                </li>
<?php endforeach; ?>
            </ul>
        </section>
    </main>
    </div>
