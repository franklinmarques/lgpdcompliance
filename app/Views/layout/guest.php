<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tools for LGPD Compliance</title>
    <meta name="description" content="Tools for LGPD Compliance">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="<?= base_url('main.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('logo-lgpdcompliance.ico') ?>"/>
    <?= $this->renderSection('styles') ?>
</head>
<body class="login-page" style="background-image: url(<?= base_url('images/Compliance2.png') ?>)">
<div class="container">
    <?= $this->renderSection('content') ?>
</div>
<script type="text/javascript" src="<?= base_url('main.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>