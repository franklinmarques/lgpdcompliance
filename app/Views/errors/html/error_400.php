<?php

/**
 * @var string $message
 */

?>

<?php if (session('logado')): ?>

    <?= $this->extend('layout/default') ?>

    <?= $this->section('content') ?>
    <div style="text-align: center; margin-top: 4rem;">
        <h1>400 - Bad Request</h1>

        <p style="font-size: 1.4rem;">
            <?= nl2br(esc($message)) ?>
        </p>
    </div>
    <?= $this->endSection() ?>

<?php else: ?>

    <?= $this->extend('layout/guest') ?>

    <?= $this->section('content') ?>
    <div style="text-align: center; margin-top: 4rem;">
        <h1>404 - Not Found</h1>

        <p style="font-size: 1.4rem; margin-bottom: 4rem;">
            <?= nl2br(esc($message)) ?>
        </p>
        <a class="btn btn-default" href="<?= site_url('login') ?>">Acessar o portal</a>
    </div>
    <?= $this->endSection() ?>

<?php endif; ?>