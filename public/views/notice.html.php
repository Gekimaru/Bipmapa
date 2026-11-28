    <main id="content" class="page page--prose">
        <nav class="breadcrumb" aria-label="Okruszki">
            <ol>
                <li><a href="/notices">Lista przetargów</a></li>
                <li><span aria-current="page"><?= $e($notice['bzpNumber']) ?></span></li>
            </ol>
        </nav>
        <article class="card stack">
            <header class="stack stack--sm">
                <p class="badge <?= $notice['status'] === 'active' ? 'badge--success' : 'badge--info' ?>"><?= $e($notice['type']) ?></p>
                <h1><?= $e($notice['title']) ?></h1>
                <p class="muted mono"><?= $e($notice['bzpNumber']) ?></p>
            </header>
            <dl class="facts">
                <div>
                    <dt>Zamawiający</dt>
                    <dd>
<?php if ($authority !== null): ?>
                        <a href="/authorities/<?= $e($authority['id']) ?>"><?= $e($authority['name']) ?></a>, <?= $e($authority['city']) ?>
<?php else: ?>
                        <?= $e($notice['authorityName']) ?>
<?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt>Rodzaj zamówienia</dt>
                    <dd><?= $e($notice['orderType']) ?></dd>
                </div>
                <div>
                    <dt>Kategoria CPV</dt>
                    <dd><?= $e($notice['cpv']) ?></dd>
                </div>
                <div>
                    <dt>Opublikowano</dt>
                    <dd><time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time></dd>
                </div>
<?php if ($notice['deadline'] !== ''): ?>
                <div>
                    <dt>Termin składania ofert</dt>
                    <dd><time datetime="<?= $e($notice['deadline']) ?>"><?= $e($notice['deadline']) ?></time></dd>
                </div>
<?php endif; ?>
            </dl>
            <section aria-labelledby="desc-heading">
                <h2 id="desc-heading">Opis</h2>
                <p><?= $e($notice['description']) ?></p>
            </section>
        </article>
    </main>
