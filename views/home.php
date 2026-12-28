<?php include __DIR__ . "/components/layouts/head.php" ?>
<h1>Hola desde home <?= e(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Usuario') ?></h1>
<?php include __DIR__ . "/components/layouts/footer.php" ?>