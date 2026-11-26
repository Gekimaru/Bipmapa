<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <h1>Dostęp do portalu</h1>
        <p>Zapisuj filtry i obserwuj zamawiających.</p>
        <nav aria-label="Logowanie lub rejestracja">
            <ul>
                <li><a href="/login">Zaloguj się</a></li>
                <li><a href="/register" aria-current="page">Załóż konto</a></li>
            </ul>
        </nav>

<?php if ($messages !== []): ?>
        <div role="alert">
            <ul>
<?php foreach ($messages as $message): ?>
                <li><?= $e($message) ?></li>
<?php endforeach; ?>
            </ul>
        </div>
<?php endif; ?>

        <form action="/register" method="post">
            <fieldset>
                <legend>Rejestracja</legend>
                <p>
                    <label for="email">Adres e-mail</label>
                    <input type="email" id="email" name="email" value="<?= $e($email) ?>" placeholder="np. jan.kowalski@firma.pl" autocomplete="email" required>
                </p>
                <p>
                    <label for="password">Hasło (min. <?= $e($minPasswordLength) ?> znaków)</label>
                    <input type="password" id="password" name="password" minlength="<?= $e($minPasswordLength) ?>" autocomplete="new-password" required>
                </p>
                <p>
                    <label for="password_confirm">Powtórz hasło</label>
                    <input type="password" id="password_confirm" name="password_confirm" minlength="<?= $e($minPasswordLength) ?>" autocomplete="new-password" required>
                </p>
            </fieldset>
            <p><button type="submit">Załóż konto</button></p>
        </form>
        <p>Twoje dane chronione zgodnie z RODO. <a href="/about">Polityka prywatności</a></p>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
