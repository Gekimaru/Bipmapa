<?php
require __DIR__ . '/components/head.html.php';
require __DIR__ . '/components/nav.html.php';
?>
    <main id="content">
        <h1>Błąd <?= $e($status) ?></h1>
        <p><?= $e($message) ?></p>
        <p><a href="/">Wróć na stronę główną</a></p>
    </main>
<?php require __DIR__ . '/components/footer.html.php'; ?>
