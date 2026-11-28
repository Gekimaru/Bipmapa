<!DOCTYPE html>
<html lang="pl">
<?= $component('head', ['pageTitle' => $pageTitle]) ?>
<body>
    <a href="#content">Przejdź do treści</a>
    <?= $component('nav', ['active' => $active]) ?>
    <?= $content ?>
    <?= $component('footer') ?>
</body>
</html>
