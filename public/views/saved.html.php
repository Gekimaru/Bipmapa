<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <header>
            <p>Panel użytkownika / monitorowanie</p>
            <h1>Moje zapisane</h1>
            <p>Zapisane widoki mapy i obserwowani zamawiający.</p>
            <p>
                Zapisane widoki: <?= $e($user['viewsUsed']) ?>/<?= $e($user['viewsLimit']) ?>,
                obserwowani: <?= $e($user['followedUsed']) ?>/<?= $e($user['followedLimit']) ?>
                <a href="/">Przejdź do mapy</a>
            </p>
        </header>

        <section aria-labelledby="views-heading">
            <h2 id="views-heading">Zapisane widoki (<?= count($savedViews) ?>)</h2>
            <details>
                <summary>Jak działają zapisane widoki?</summary>
                <p>Ustaw filtry na mapie i kliknij &bdquo;Zapisz ten widok&rdquo;. Widok przechowuje zasięg, filtry CPV i słowa kluczowe.</p>
            </details>
<?php if ($savedViews === []): ?>
            <p>Nie masz jeszcze zapisanych widoków.</p>
<?php else: ?>
            <ul>
<?php foreach ($savedViews as $view): ?>
                <li>
                    <article>
                        <h3><?= $e($view['name']) ?></h3>
                        <p><?= $e($view['offers']) ?> aktywnych ofert</p>
                        <p>Zapisano: <time datetime="<?= $e($view['saved']) ?>"><?= $e($view['saved']) ?></time></p>
                        <ul>
                            <li>Województwo: <?= $e($view['voivodeship']) ?></li>
                            <li>CPV: <?= $e($view['cpv']) ?></li>
                        </ul>
                        <p>
                            <a href="/">Otwórz na mapie</a>
                            <button type="button">Edytuj</button>
                            <button type="button">Usuń</button>
                        </p>
                    </article>
                </li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
        </section>

        <section aria-labelledby="followed-heading">
            <h2 id="followed-heading">Obserwowani zamawiający</h2>
            <p>Śledzone instytucje publiczne, urzędy oraz przedsiębiorstwa komunalne.</p>
<?php if ($followed === []): ?>
            <p>Nie obserwujesz jeszcze żadnego zamawiającego.</p>
<?php else: ?>
            <table>
                <caption>Obserwowani zamawiający</caption>
                <thead>
                    <tr>
                        <th scope="col">Zamawiający</th>
                        <th scope="col">Miejscowość</th>
                        <th scope="col">NIP</th>
                        <th scope="col">Liczba ogłoszeń</th>
                        <th scope="col">Akcje</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($followed as $authority): ?>
                    <tr>
                        <th scope="row"><?= $e($authority['name']) ?></th>
                        <td><?= $e($authority['city']) ?></td>
                        <td><?= $e($authority['nip']) ?></td>
                        <td><?= $e($authority['total']) ?></td>
                        <td><a href="/authorities/<?= $e($authority['id']) ?>">Profil</a></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
<?php endif; ?>
        </section>

        <aside aria-labelledby="account-heading">
            <h2 id="account-heading"><?= $e($user['name']) ?></h2>
            <p><?= $e($user['email']) ?></p>
            <p>Rola w systemie: <?= $e($user['role']) ?></p>
            <p>
                <label for="views-meter">Zapisane filtry mapy</label>
                <meter id="views-meter" min="0" max="<?= $e($user['viewsLimit']) ?>" value="<?= $e($user['viewsUsed']) ?>"><?= $e($user['viewsUsed']) ?></meter>
            </p>
            <p>
                <label for="followed-meter">Obserwowane podmioty</label>
                <meter id="followed-meter" min="0" max="<?= $e($user['followedLimit']) ?>" value="<?= $e($user['followedUsed']) ?>"><?= $e($user['followedUsed']) ?></meter>
            </p>
            <p><a href="/login">Zmień hasło</a></p>
            <form action="/logout" method="post"><button type="submit">Wyloguj</button></form>
        </aside>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
