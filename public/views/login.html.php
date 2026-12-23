    <main id="content" class="page page--narrow">
        <section class="card auth-card" aria-labelledby="auth-heading">
            <h1 id="auth-heading">Dostęp do portalu</h1>
            <p class="muted">Zapisuj filtry i obserwuj zamawiających.</p>
            <nav class="tabs" aria-label="Logowanie lub rejestracja">
                <ul>
                    <li><a href="/login" aria-current="page">Zaloguj się</a></li>
                    <li><a href="/register">Załóż konto</a></li>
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

            <form action="/login" method="post">
                <fieldset>
                    <legend class="visually-hidden">Logowanie</legend>
                    <p class="field">
                        <label for="email">Adres e-mail</label>
                        <input type="email" id="email" name="email" value="<?= $e($email) ?>" placeholder="np. jan.kowalski@firma.pl" autocomplete="email" required>
                        <?= $component('field-error', ['field' => 'email', 'errors' => $errors]) ?>
                    </p>                    

                    <p class="field">
                        <label for="password">Hasło</label>
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                        <a class="small" href="/login">Nie pamiętasz hasła?</a>
                        <?= $component('field-error', ['field' => 'password', 'errors' => $errors]) ?>
                    </p>
                    <p class="check">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        <label for="remember">Zapamiętaj mnie na tym urządzeniu</label>
                    </p>
                </fieldset>
                <p><button type="submit" class="btn btn--primary btn--block">Zaloguj się</button></p>
            </form>
            <p class="small muted">Twoje dane chronione zgodnie z RODO. <a href="/about">Polityka prywatności</a></p>
        </section>

        <aside class="callout" aria-labelledby="public-heading">
            <h2 id="public-heading">Dostęp do danych jest w pełni publiczny i bezpłatny</h2>
            <p class="muted">Przeglądanie mapy, statystyk zamówień oraz bazy ogłoszeń z BZP nie wymaga logowania. Konto pozwala na zapisywanie obszarów poszukiwań i obserwowanych zamawiających.</p>
        </aside>
    </main>
