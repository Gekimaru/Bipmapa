    <main id="content" class="page page--narrow">
        <section class="card auth-card" aria-labelledby="auth-heading">
            <h1 id="auth-heading">Dostęp do portalu</h1>
            <p class="muted">Zapisuj filtry i obserwuj zamawiających.</p>
            <nav class="tabs" aria-label="Logowanie lub rejestracja">
                <ul>
                    <li><a href="/login">Zaloguj się</a></li>
                    <li><a href="/register" aria-current="page">Załóż konto</a></li>
                </ul>
            </nav>

<?php if ($messages !== []): ?>
            <div class="alert alert--error" role="alert">
                <ul>
<?php foreach ($messages as $message): ?>
                    <li><?= $e($message) ?></li>
<?php endforeach; ?>
                </ul>
            </div>
<?php endif; ?>

            <form action="/register" method="post">
                <fieldset>
                    <legend class="visually-hidden">Rejestracja</legend>
                    <p class="field">
                        <label for="email">Adres e-mail</label>
                        <input type="email" id="email" name="email" value="<?= $e($email) ?>" placeholder="np. jan.kowalski@firma.pl" autocomplete="email" required>
                    </p>
                    <p class="field">
                        <label for="password">Hasło (min. <?= $e($minPasswordLength) ?> znaków)</label>
                        <input type="password" id="password" name="password" minlength="<?= $e($minPasswordLength) ?>" autocomplete="new-password" required>
                    </p>
                    <p class="field">
                        <label for="password_confirm">Powtórz hasło</label>
                        <input type="password" id="password_confirm" name="password_confirm" minlength="<?= $e($minPasswordLength) ?>" autocomplete="new-password" required>
                    </p>
                </fieldset>
                <p><button type="submit" class="btn btn--primary btn--block">Załóż konto</button></p>
            </form>
            <p class="small muted">Twoje dane chronione zgodnie z RODO. <a href="/about">Polityka prywatności</a></p>
        </section>
    </main>
