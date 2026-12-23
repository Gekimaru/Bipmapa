    <main id="content" class="map-page">
        <h1 class="visually-hidden">Mapa zamówień publicznych</h1>

        <aside class="filters card" aria-labelledby="filters-heading">
            <h2 id="filters-heading">Filtry</h2>
            <form action="/notices" method="get">
                <details class="disclosure filter-group" open>
                    <summary>Data publikacji i typ</summary>
                    <p class="hint">Wybierz zakres dat publikacji ogłoszeń lub wyników postępowań.</p>
                    <p class="field">
                        <label for="from">Od</label>
                        <input type="date" id="from" name="from">
                    </p>
                    <p class="field">
                        <label for="to">Do</label>
                        <input type="date" id="to" name="to">
                    </p>
                    <p class="field">
                        <label for="type">Typ</label>
                        <select id="type" name="type">
                            <option value="all">Wszystkie</option>
                            <option value="announcements">Ogłoszenia o zamówieniach</option>
                            <option value="results">Wyniki postępowań</option>
                        </select>
                    </p>
                </details>

                <details class="disclosure filter-group">
                    <summary>Kategoria CPV i treść</summary>
                    <p class="field">
                        <label for="q">Szukaj w treści</label>
                        <input type="search" id="q" name="q" maxlength="100" placeholder="np. remont, sprzęt medyczny">
                    </p>
                    <fieldset>
                        <legend>Kategorie CPV</legend>
<?php foreach ($cpvList as $cpv): ?>
                        <p class="check">
                            <input type="checkbox" id="cpv-<?= $e($cpv['id']) ?>" name="cpv[]" value="<?= $e($cpv['id']) ?>">
                            <label for="cpv-<?= $e($cpv['id']) ?>"><?= $e($cpv['name']) ?> (<?= $e($cpv['code']) ?>)</label>
                        </p>
<?php endforeach; ?>
                    </fieldset>
                </details>

                <details class="disclosure filter-group">
                    <summary>Województwo</summary>
                    <p class="field">
                        <label for="voivodeship">Województwo</label>
                        <select id="voivodeship" name="voivodeship">
                            <option value="">Wszystkie</option>
<?php foreach ($voivodeships as $slug => $label): ?>
                            <option value="<?= $e($slug) ?>"><?= $e($label) ?></option>
<?php endforeach; ?>
                        </select>
                    </p>
                </details>

                <p class="actions">
                    <button type="submit" class="btn btn--primary">Zastosuj filtry</button>
                    <button type="reset" class="btn btn--ghost">Reset</button>
                </p>
                <p class="hint"><?= count($authorities) ?> zamawiających w widoku</p>
            </form>
        </aside>

        <section class="map-column" aria-labelledby="map-heading">
            <h2 id="map-heading" class="visually-hidden">Zamawiający na mapie</h2>
            <div class="map-frame">
                <div id="map" class="map-placeholder">
                    <p>Mapa zostanie wyświetlona tutaj (Leaflet + OpenStreetMap).</p>
                </div>
                <aside class="legend card" aria-labelledby="legend-heading">
                    <h3 id="legend-heading">Legenda</h3>
                    <p>Wielkość i barwa klastra (wolumen): 1-10, 11-50, 50+.</p>
                    <p>Precyzja lokalizacji: ciągła obwódka - dokładny adres siedziby; przerywana - przybliżona (gmina).</p>
                </aside>
            </div>
            <h3>Zamawiający (<?= count($authorities) ?>)</h3>
            <ul class="result-list">
<?php foreach ($authorities as $authority): ?>
                <li>
                    <a href="/authorities/<?= $e($authority['id']) ?>"><?= $e($authority['name']) ?></a>
                    <span class="muted"><?= $e($authority['city']) ?>, <?= $e($authority['voivodeship']) ?></span>
                    <span class="badge <?= $authority['precision'] === 'dokładna' ? 'badge--success' : 'badge--warning' ?>">lokalizacja <?= $e($authority['precision']) ?></span>
                </li>
<?php endforeach; ?>
            </ul>
        </section>
    </main>
