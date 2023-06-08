<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="dark light">
    <title>Tools for LGPD Compliance | <?= service('menu')->getTitle() ?></title>
    <meta name="description" content="Tools for LGPD Compliance">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta(); ?>
    <link rel="stylesheet" href="<?= base_url('main.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('logo-lgpdcompliance.ico') ?>"/>
    <?= $this->renderSection('styles') ?>
    <script>
        let theme = sessionStorage.getItem('lgpdcompliance_theme');
        if (theme === null) {
            theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        }
        document.querySelector('html').setAttribute('data-bs-theme', theme);
    </script>
</head>
<body>
<section id="container-fluid">
    <?= $this->include('layout/navbar') ?>
    <?= $this->include('layout/sidebar') ?>
    <section id="main-content">
        <section class="wrapper">
            <div data-simplebar class="content-body">
                <?= $this->renderSection('content') ?>
            </div>
        </section>
    </section>
    <?= $this->include('layout/modal_login') ?>
    <?= $this->renderSection('modal') ?>
</section>
<div id="backdrop">
    <div class="text-center loading">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
</div>
<script src="<?= base_url('main.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>