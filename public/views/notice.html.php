<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <nav aria-label="Okruszki">
            <a href="/notices">Lista przetargów</a>
        </nav>
        <article>
            <h1><?= $e($notice['title']) ?></h1>
            <p><?= $e($notice['type']) ?> &middot; <?= $e($notice['bzpNumber']) ?></p>
            <dl>
                <dt>Zamawiający</dt>
                <dd>
<?php if ($authority !== null): ?>
                    <a href="/authorities/<?= $e($authority['id']) ?>"><?= $e($authority['name']) ?></a>, <?= $e($authority['city']) ?>
<?php else: ?>
                    <?= $e($notice['authorityName']) ?>
<?php endif; ?>
                </dd>
                <dt>Rodzaj zamówienia</dt>
                <dd><?= $e($notice['orderType']) ?></dd>
                <dt>Kategoria CPV</dt>
                <dd><?= $e($notice['cpv']) ?></dd>
                <dt>Opublikowano</dt>
                <dd><time datetime="<?= $e($notice['publishedAt']) ?>"><?= $e($notice['publishedAt']) ?></time></dd>
<?php if ($notice['deadline'] !== ''): ?>
                <dt>Termin składania ofert</dt>
                <dd><time datetime="<?= $e($notice['deadline']) ?>"><?= $e($notice['deadline']) ?></time></dd>
<?php endif; ?>
            </dl>
            <section aria-labelledby="desc-heading">
                <h2 id="desc-heading">Opis</h2>
                <p><?= $e($notice['description']) ?></p>
            </section>
        </article>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
