<!DOCTYPE html>
<html lang="pl">
<?= $component('head', ['pageTitle' => $pageTitle]) ?>
<body>
    <a class="skip-link" href="#content">Przejdź do treści</a>
    <?= $component('nav', ['active' => $active]) ?>
    <?= $content ?>
    <?= $component('footer') ?>
</body>
</html>
