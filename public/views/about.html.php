    <main id="content" class="page page--prose">
        <header class="page-header">
            <p class="eyebrow">Dokumentacja · metodologia</p>
            <h1>O projekcie bipmap</h1>
            <p class="muted">Niezależna platforma wizualizacji i monitorowania wydatków publicznych oraz zamówień rządowych i samorządowych w Polsce.</p>
        </header>

        <dl class="stat-grid">
            <div class="stat">
                <dt>Ostatnia aktualizacja</dt>
                <dd><time datetime="<?= $e(str_replace(' ', 'T', $sync['updatedAt'])) ?>"><?= $e($sync['updatedAt']) ?></time></dd>
            </div>
            <div class="stat">
                <dt>Ogłoszenia</dt>
                <dd><?= $e(number_format($sync['notices'], 0, ',', ' ')) ?></dd>
            </div>
            <div class="stat">
                <dt>Zamawiający</dt>
                <dd><?= $e(number_format($sync['authorities'], 0, ',', ' ')) ?></dd>
            </div>
        </dl>

        <nav class="card" aria-labelledby="toc-heading">
            <h2 id="toc-heading">Spis treści</h2>
            <ol>
                <li><a href="#sources">Źródła danych</a></li>
                <li><a href="#geocoding">Geokodowanie i ograniczenia</a></li>
                <li><a href="#contact">Kod i kontakt</a></li>
            </ol>
        </nav>

        <section id="sources" class="card" aria-labelledby="sources-heading">
            <h2 id="sources-heading">Źródła danych</h2>
            <p>Dane pochodzą z Biuletynu Zamówień Publicznych na platformie e-Zamówienia. Import działa codziennie w nocy.</p>
            <ol>
                <li>Portal e-Zamówienia (pliki BZP)</li>
                <li>Parser i normalizator (weryfikacja NIP / TERYT)</li>
                <li>Baza PostgreSQL (zindeksowane ogłoszenia)</li>
            </ol>
            <ul class="plain-list">
<?php foreach ($sources as $source): ?>
                <li><?= $e($source) ?></li>
<?php endforeach; ?>
            </ul>
        </section>

        <section id="geocoding" class="card" aria-labelledby="geocoding-heading">
            <h2 id="geocoding-heading">Geokodowanie i ograniczenia</h2>
            <h3>Poziom 1 - pełna precyzja</h3>
            <p>Adres punktowy siedziby lub obiektu - znacznik z ciągłą obwódką.</p>
            <h3>Poziom 2 - przybliżenie</h3>
            <p>Centroid gminy lub miasta, gdy podano tylko miejscowość - znacznik z przerywaną obwódką.</p>
            <details class="disclosure">
                <summary>Zastrzeżenie prawne i opóźnienia</summary>
                <p class="hint">Dane mogą zawierać opóźnienia. Wiążącym źródłem jest oryginalne ogłoszenie w BZP.</p>
            </details>
        </section>

        <section id="contact" class="card" aria-labelledby="contact-heading">
            <h2 id="contact-heading">Kod i kontakt</h2>
            <h3>Stos technologiczny</h3>
            <dl class="facts">
                <div><dt>Backend</dt><dd>PHP 8.3 (własne MVC)</dd></div>
                <div><dt>Baza danych</dt><dd>PostgreSQL</dd></div>
                <div><dt>Warstwa mapy</dt><dd>Leaflet i kafelki OpenStreetMap</dd></div>
                <div><dt>Geokodowanie</dt><dd>Nominatim</dd></div>
                <div><dt>Licencja</dt><dd>MIT</dd></div>
            </dl>
            <p><a href="https://github.com/Gekimaru/Bipmapa" rel="noopener noreferrer">Repozytorium GitHub</a></p>

            <form action="/about" method="post">
                <fieldset>
                    <legend>Zgłoś korektę geolokalizacji</legend>
                    <p class="field">
                        <label for="ref">Numer ogłoszenia BZP lub NIP zamawiającego</label>
                        <input type="text" id="ref" name="ref" placeholder="np. 2027/BZP 00012942/01" required>
                    </p>
                    <p class="field">
                        <label for="address">Prawidłowy adres lub link do BIP</label>
                        <input type="text" id="address" name="address" placeholder="np. ul. Lipowa 4, 05-800 Pruszków">
                    </p>
                    <p class="field">
                        <label for="notes">Uwagi analityczne (opcjonalnie)</label>
                        <textarea id="notes" name="notes" rows="3"></textarea>
                    </p>
                </fieldset>
                <p><button type="submit" class="btn btn--primary">Prześlij zgłoszenie</button></p>
            </form>
        </section>
    </main>
