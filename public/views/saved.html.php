    <main id="content" class="page">
        <header class="page-header">
            <p class="eyebrow">Panel użytkownika / monitorowanie</p>
            <h1>Moje zapisane</h1>
            <p class="muted">Zapisane widoki mapy i obserwowani zamawiający.</p>
            <p class="actions">
                <span class="badge">Zapisane widoki: <?= $e($user['viewsUsed']) ?>/<?= $e($user['viewsLimit']) ?></span>
                <span class="badge">Obserwowani: <?= $e($user['followedUsed']) ?>/<?= $e($user['followedLimit']) ?></span>
                <a class="btn btn--primary btn--sm" href="/">Przejdź do mapy</a>
            </p>
        </header>

        <div class="with-aside">
            <div class="stack">
                <section class="card stack stack--sm" aria-labelledby="views-heading">
                    <h2 id="views-heading">Zapisane widoki (<?= count($savedViews) ?>)</h2>
                    <details class="disclosure">
                        <summary>Jak działają zapisane widoki?</summary>
                        <p class="hint">Ustaw filtry na mapie i kliknij „Zapisz ten widok”. Widok przechowuje zasięg, filtry CPV i słowa kluczowe.</p>
                    </details>
<?php if ($savedViews === []): ?>
                    <p>Nie masz jeszcze zapisanych widoków.</p>
<?php else: ?>
                    <ul class="card-grid">
<?php foreach ($savedViews as $view): ?>
                        <li>
                            <article class="saved-view">
                                <h3><?= $e($view['name']) ?></h3>
                                <p><span class="badge badge--success"><?= $e($view['offers']) ?> aktywnych ofert</span></p>
                                <p class="hint">Zapisano: <time datetime="<?= $e($view['saved']) ?>"><?= $e($view['saved']) ?></time></p>
                                <ul class="small">
                                    <li>Województwo: <?= $e($view['voivodeship']) ?></li>
                                    <li>CPV: <?= $e($view['cpv']) ?></li>
                                </ul>
                                <p class="actions">
                                    <a class="btn btn--primary btn--sm" href="/">Otwórz na mapie</a>
                                    <button type="button" class="btn btn--ghost btn--sm">Edytuj</button>
                                    <button type="button" class="btn btn--danger btn--sm">Usuń</button>
                                </p>
                            </article>
                        </li>
<?php endforeach; ?>
                    </ul>
<?php endif; ?>
                </section>

                <section class="card stack stack--sm" aria-labelledby="followed-heading">
                    <h2 id="followed-heading">Obserwowani zamawiający</h2>
                    <p class="muted">Śledzone instytucje publiczne, urzędy oraz przedsiębiorstwa komunalne.</p>
<?php if ($followed === []): ?>
                    <p>Nie obserwujesz jeszcze żadnego zamawiającego.</p>
<?php else: ?>
                    <div class="table-wrap" tabindex="0" role="region" aria-labelledby="followed-heading">
                        <table class="data-table">
                            <caption class="visually-hidden">Obserwowani zamawiający</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Zamawiający</th>
                                    <th scope="col">Miejscowość</th>
                                    <th scope="col">NIP</th>
                                    <th scope="col" class="num">Liczba ogłoszeń</th>
                                    <th scope="col">Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
<?php foreach ($followed as $authority): ?>
                                <tr>
                                    <th scope="row"><?= $e($authority['name']) ?></th>
                                    <td><?= $e($authority['city']) ?></td>
                                    <td class="mono"><?= $e($authority['nip']) ?></td>
                                    <td class="num"><?= $e($authority['total']) ?></td>
                                    <td><a href="/authorities/<?= $e($authority['id']) ?>">Profil</a></td>
                                </tr>
<?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
<?php endif; ?>
                </section>
            </div>

            <aside class="card stack stack--sm" aria-labelledby="account-heading">
                <h2 id="account-heading"><?= $e($user['name']) ?></h2>
                <p class="muted"><?= $e($user['email']) ?></p>
                <p><span class="badge badge--info">Rola: <?= $e($user['role']) ?></span></p>
                <p class="field">
                    <label for="views-meter">Zapisane filtry mapy</label>
                    <meter id="views-meter" min="0" max="<?= $e($user['viewsLimit']) ?>" value="<?= $e($user['viewsUsed']) ?>"><?= $e($user['viewsUsed']) ?></meter>
                </p>
                <p class="field">
                    <label for="followed-meter">Obserwowane podmioty</label>
                    <meter id="followed-meter" min="0" max="<?= $e($user['followedLimit']) ?>" value="<?= $e($user['followedUsed']) ?>"><?= $e($user['followedUsed']) ?></meter>
                </p>
                <p><a href="/login">Zmień hasło</a></p>
                <form action="/logout" method="post"><button type="submit" class="btn btn--ghost btn--block">Wyloguj</button></form>
            </aside>
        </div>
    </main>
