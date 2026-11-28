    <main id="content" class="page">
        <nav class="breadcrumb" aria-label="Okruszki">
            <ol>
                <li><a href="/">bipmap</a></li>
                <li><a href="/notices">Zamawiający</a></li>
                <li><span aria-current="page"><?= $e($authority['name']) ?></span></li>
            </ol>
        </nav>

        <header class="card stack stack--sm">
            <p class="badge badge--info">NIP: <?= $e($authority['nip']) ?></p>
            <h1><?= $e($authority['name']) ?></h1>
            <p class="muted"><?= $e($authority['description']) ?></p>
            <p class="actions">
                <button type="button" class="btn btn--soft">★ Obserwuj (<?= $e($authority['followers']) ?>)</button>
                <a class="btn btn--ghost" href="<?= $e($authority['website']) ?>" rel="noopener noreferrer">Profil BZP / e-Zamówienia</a>
            </p>
            <dl class="facts">
                <div>
                    <dt>Siedziba i adres</dt>
                    <dd><?= $e($authority['address']) ?></dd>
                </div>
                <div>
                    <dt>Lokalizacja administracyjna</dt>
                    <dd>Woj. <?= $e($authority['voivodeship']) ?>, powiat: <?= $e($authority['powiat']) ?></dd>
                </div>
                <div>
                    <dt>Typ zamawiającego</dt>
                    <dd><?= $e($authority['orgType']) ?> (<?= $e($authority['type']) ?>)</dd>
                </div>
            </dl>
        </header>

        <div class="with-aside">
            <div class="stack">
                <section aria-labelledby="stats-heading">
                    <h2 id="stats-heading">Wskaźniki</h2>
                    <dl class="stat-grid">
                        <div class="stat">
                            <dt>Ogłoszenia ogółem</dt>
                            <dd><?= $e($authority['total']) ?></dd>
                        </div>
                        <div class="stat">
                            <dt>W toku (aktywne)</dt>
                            <dd><?= $e($authority['active']) ?></dd>
                        </div>
                        <div class="stat">
                            <dt>Rozstrzygnięte</dt>
                            <dd><?= $e($authority['resolved']) ?></dd>
                        </div>
                        <div class="stat">
                            <dt>Szacunek budżetów (PLN, z VAT)</dt>
                            <dd><?= $e($authority['budget']) ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="card" aria-labelledby="notices-heading">
                    <h2 id="notices-heading">Postępowania i ogłoszenia zamawiającego (<?= count($notices) ?>)</h2>
<?php if ($notices === []): ?>
                    <p>Ten zamawiający nie ma jeszcze ogłoszeń.</p>
<?php else: ?>
                    <div class="table-wrap" tabindex="0" role="region" aria-labelledby="notices-heading">
                        <table class="data-table data-table--stack">
                            <caption class="visually-hidden">Ogłoszenia zamawiającego</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Tytuł postępowania</th>
                                    <th scope="col">Klasyfikacja CPV</th>
                                    <th scope="col">Status / typ</th>
                                    <th scope="col">Publikacja</th>
                                    <th scope="col" class="num">Szacunek (PLN)</th>
                                    <th scope="col">Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
<?php foreach ($notices as $notice): ?>
                                <tr>
                                    <td data-label="Tytuł"><strong><?= $e($notice['title']) ?></strong><br><span class="mono muted"><?= $e($notice['bzpNumber']) ?></span></td>
                                    <td data-label="CPV"><?= $e($notice['cpv']) ?></td>
                                    <td data-label="Status / typ"><span class="badge <?= $notice['status'] === 'active' ? 'badge--success' : 'badge--info' ?>"><?= $e($notice['type']) ?></span></td>
                                    <td data-label="Publikacja"><time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time></td>
                                    <td data-label="Szacunek (PLN)" class="num"><?= $e(number_format($notice['value'], 0, ',', ' ')) ?></td>
                                    <td data-label="Akcje"><a href="/notices/<?= $e($notice['id']) ?>">Szczegóły</a></td>
                                </tr>
<?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
<?php endif; ?>
                </section>

                <details class="disclosure">
                    <summary>Dodatkowe analizy i alerty</summary>
                    <h2>Struktura zamówień wg CPV</h2>
                    <ul class="share-list">
<?php foreach ($cpvShare as $i => $share): ?>
                        <li>
                            <label for="share-<?= $e($i) ?>"><?= $e($share['label']) ?></label>
                            <span><?= $e($share['percent']) ?>%</span>
                            <meter id="share-<?= $e($i) ?>" min="0" max="100" value="<?= $e($share['percent']) ?>"><?= $e($share['percent']) ?>%</meter>
                        </li>
<?php endforeach; ?>
                    </ul>
                </details>
            </div>

            <section class="card" aria-labelledby="geo-heading">
                <h2 id="geo-heading">Geolokalizacja siedziby</h2>
                <p><?= $e($authority['lat']) ?>° N, <?= $e($authority['lng']) ?>° E</p>
                <p><span class="badge <?= $authority['precision'] === 'dokładna' ? 'badge--success' : 'badge--warning' ?>">lokalizacja <?= $e($authority['precision']) ?></span></p>
                <p><a href="/">Otwórz na pełnej mapie →</a></p>
                <details class="disclosure">
                    <summary>Zgłoś błędną lokalizację</summary>
                    <form action="/authorities/<?= $e($authority['id']) ?>/report" method="post">
                        <p class="field">
                            <label for="report-comment">Opis problemu</label>
                            <textarea id="report-comment" name="comment" rows="3" maxlength="500" required></textarea>
                        </p>
                        <p><button type="submit" class="btn btn--primary btn--sm">Wyślij zgłoszenie</button></p>
                    </form>
                </details>
            </section>
        </div>
    </main>
