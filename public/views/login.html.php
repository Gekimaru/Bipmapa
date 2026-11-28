<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <h1>Dostęp do portalu</h1>
        <p>Zapisuj filtry i obserwuj zamawiających.</p>
        <nav aria-label="Logowanie lub rejestracja">
            <ul>
                <li><a href="/login" aria-current="page">Zaloguj się</a></li>
                <li><a href="/register">Załóż konto</a></li>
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

        <form action="/login" method="post">
            <fieldset>
                <legend>Logowanie</legend>
                <p>
                    <label for="email">Adres e-mail</label>
                    <input type="email" id="email" name="email" value="<?= $e($email) ?>" placeholder="np. jan.kowalski@firma.pl" autocomplete="email" required>
                </p>
                <p>
                    <label for="password">Hasło</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    <a href="/login">Nie pamiętasz hasła?</a>
                </p>
                <p>
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Zapamiętaj mnie na tym urządzeniu</label>
                </p>
            </fieldset>
            <p><button type="submit">Zaloguj się</button></p>
        </form>
        <p>Twoje dane chronione zgodnie z RODO. <a href="/about">Polityka prywatności</a></p>
        <aside aria-labelledby="public-heading">
            <h2 id="public-heading">Dostęp do danych jest w pełni publiczny i bezpłatny</h2>
            <p>Przeglądanie mapy, statystyk zamówień oraz bazy ogłoszeń z BZP nie wymaga logowania. Konto pozwala na zapisywanie obszarów poszukiwań i obserwowanych zamawiających.</p>
        </aside>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
