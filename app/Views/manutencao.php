<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-wrench"></i> Página em manutenção</span>
    </header>
    <div class="card-body">
        <div class="row justify-content-md-center align-items-center">
            <div class="col-md-4">
                <img src="<?= base_url('images/manutencao.jpg'); ?>" class="img-responsive"></div>
            <div class="col-md-5">
                <h1 class="mb-5">Módulo não habilitado!</h1>
                <p style="font-size: 1.4rem; margin-bottom: 4rem;">
                    Este módulo se encontra desabilitado.<br/>
                    Para maiores informações sobre o mesmo, utilize o
                    <a role="button" href="#" data-bs-toggle="modal" data-bs-target="#fale_conosco">
                        Fale Conosco
                    </a>
                    ou envie uma mensagem para
                    <a href="mailto:<?= env('app.mail.contact') ?>">contato@rhsuite.com.br</a>
                </p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
