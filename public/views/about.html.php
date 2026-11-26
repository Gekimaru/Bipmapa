<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <header>
            <p>Dokumentacja &middot; metodologia</p>
            <h1>O projekcie bipmap</h1>
            <p>Niezależna platforma wizualizacji i monitorowania wydatków publicznych oraz zamówień rządowych i samorządowych w Polsce.</p>
            <dl>
                <dt>Ostatnia aktualizacja</dt>
                <dd><time datetime="<?= $e(str_replace(' ', 'T', $sync['updatedAt'])) ?>"><?= $e($sync['updatedAt']) ?></time></dd>
                <dt>Ogłoszenia</dt>
                <dd><?= $e(number_format($sync['notices'], 0, ',', ' ')) ?></dd>
                <dt>Zamawiający</dt>
                <dd><?= $e(number_format($sync['authorities'], 0, ',', ' ')) ?></dd>
            </dl>
        </header>

        <nav aria-label="Spis treści">
            <ol>
                <li><a href="#sources">Źródła danych</a></li>
                <li><a href="#geocoding">Geokodowanie i ograniczenia</a></li>
                <li><a href="#contact">Kod i kontakt</a></li>
            </ol>
        </nav>

        <section id="sources" aria-labelledby="sources-heading">
            <h2 id="sources-heading">Źródła danych</h2>
            <p>Dane pochodzą z Biuletynu Zamówień Publicznych na platformie e-Zamówienia. Import działa codziennie w nocy.</p>
            <ol>
                <li>Portal e-Zamówienia (pliki BZP)</li>
                <li>Parser i normalizator (weryfikacja NIP / TERYT)</li>
                <li>Baza PostgreSQL (zindeksowane ogłoszenia)</li>
            </ol>
            <ul>
<?php foreach ($sources as $source): ?>
                <li><?= $e($source) ?></li>
<?php endforeach; ?>
            </ul>
        </section>

        <section id="geocoding" aria-labelledby="geocoding-heading">
            <h2 id="geocoding-heading">Geokodowanie i ograniczenia</h2>
            <h3>Poziom 1 &ndash; pełna precyzja</h3>
            <p>Adres punktowy siedziby lub obiektu &ndash; znacznik z ciągłą obwódką.</p>
            <h3>Poziom 2 &ndash; przybliżenie</h3>
            <p>Centroid gminy lub miasta, gdy podano tylko miejscowość &ndash; znacznik z przerywaną obwódką.</p>
            <details>
                <summary>Zastrzeżenie prawne i opóźnienia</summary>
                <p>Dane mogą zawierać opóźnienia. Wiążącym źródłem jest oryginalne ogłoszenie w BZP.</p>
            </details>
        </section>

        <section id="contact" aria-labelledby="contact-heading">
            <h2 id="contact-heading">Kod i kontakt</h2>
            <h3>Stos technologiczny</h3>
            <dl>
                <dt>Backend</dt><dd>PHP 8.3 (własne MVC)</dd>
                <dt>Baza danych</dt><dd>PostgreSQL</dd>
                <dt>Warstwa mapy</dt><dd>Leaflet i kafelki OpenStreetMap</dd>
                <dt>Geokodowanie</dt><dd>Nominatim</dd>
                <dt>Licencja</dt><dd>MIT</dd>
            </dl>
            <p><a href="https://github.com/Gekimaru/Bipmapa" rel="noopener noreferrer">Repozytorium GitHub</a></p>

            <form action="/about" method="post">
                <fieldset>
                    <legend>Zgłoś korektę geolokalizacji</legend>
                    <p>
                        <label for="ref">Numer ogłoszenia BZP lub NIP zamawiającego</label>
                        <input type="text" id="ref" name="ref" placeholder="np. 2027/BZP 00012942/01" required>
                    </p>
                    <p>
                        <label for="address">Prawidłowy adres lub link do BIP</label>
                        <input type="text" id="address" name="address" placeholder="np. ul. Lipowa 4, 05-800 Pruszków">
                    </p>
                    <p>
                        <label for="notes">Uwagi analityczne (opcjonalnie)</label>
                        <textarea id="notes" name="notes" rows="3"></textarea>
                    </p>
                </fieldset>
                <p><button type="submit">Prześlij zgłoszenie</button></p>
            </form>
        </section>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
