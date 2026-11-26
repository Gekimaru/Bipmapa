<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <h1>Mapa zamówień publicznych</h1>

        <aside aria-label="Filtry">
            <h2>Filtry</h2>
            <form action="/notices" method="get">
                <details open>
                    <summary>Data publikacji i typ</summary>
                    <p>Wybierz zakres dat publikacji ogłoszeń lub wyników postępowań.</p>
                    <p>
                        <label for="from">Od</label>
                        <input type="date" id="from" name="from">
                    </p>
                    <p>
                        <label for="to">Do</label>
                        <input type="date" id="to" name="to">
                    </p>
                    <p>
                        <label for="type">Typ</label>
                        <select id="type" name="type">
                            <option value="all">Wszystkie</option>
                            <option value="procurements">Ogłoszenia o zamówieniach</option>
                            <option value="results">Wyniki postępowań</option>
                        </select>
                    </p>
                </details>

                <details>
                    <summary>Kategoria CPV i treść</summary>
                    <p>
                        <label for="q">Szukaj w treści</label>
                        <input type="search" id="q" name="q" maxlength="100" placeholder="np. remont, sprzęt medyczny">
                    </p>
                    <fieldset>
                        <legend>Kategorie CPV</legend>
<?php foreach ($cpvList as $cpv): ?>
                        <p>
                            <input type="checkbox" id="cpv-<?= $e($cpv['id']) ?>" name="cpv[]" value="<?= $e($cpv['id']) ?>">
                            <label for="cpv-<?= $e($cpv['id']) ?>"><?= $e($cpv['name']) ?> (<?= $e($cpv['code']) ?>)</label>
                        </p>
<?php endforeach; ?>
                    </fieldset>
                </details>

                <details>
                    <summary>Województwo</summary>
                    <p>
                        <label for="voivodeship">Województwo</label>
                        <select id="voivodeship" name="voivodeship">
                            <option value="">Wszystkie</option>
<?php foreach ($voivodeships as $slug => $label): ?>
                            <option value="<?= $e($slug) ?>"><?= $e($label) ?></option>
<?php endforeach; ?>
                        </select>
                    </p>
                </details>

                <p>
                    <button type="submit">Zastosuj filtry</button>
                    <button type="reset">Reset</button>
                </p>
                <p><?= count($authorities) ?> zamawiających w widoku</p>
            </form>
        </aside>

        <section aria-labelledby="map-heading">
            <h2 id="map-heading">Zamawiający na mapie</h2>
            <div id="map">
                <p>Mapa zostanie wyświetlona tutaj (Leaflet + OpenStreetMap).</p>
            </div>
            <aside aria-labelledby="legend-heading">
                <h3 id="legend-heading">Legenda</h3>
                <p>Wielkość i barwa klastra (wolumen): 1-10, 11-50, 50+.</p>
                <p>Precyzja lokalizacji: ciągła obwódka &ndash; dokładny adres siedziby; przerywana &ndash; przybliżona (gmina).</p>
            </aside>
            <h3>Zamawiający (<?= count($authorities) ?>)</h3>
            <ul>
<?php foreach ($authorities as $authority): ?>
                <li>
                    <a href="/authorities/<?= $e($authority['id']) ?>"><?= $e($authority['name']) ?></a>
                    &ndash; <?= $e($authority['city']) ?>, <?= $e($authority['voivodeship']) ?>
                    (lokalizacja <?= $e($authority['precision']) ?>)
                </li>
<?php endforeach; ?>
            </ul>
        </section>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
