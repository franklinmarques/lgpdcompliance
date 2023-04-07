<?= $this->extend('layout/guest') ?>

<?= $this->section('content') ?>

<div style="width: 100%; max-width: 400px; margin: 0 auto;">
    <div style="text-align: center">
        <img src="<?= base_url('images/cs.png') ?>"
             style="width: auto; max-height: 100px; margin-bottom: 3%;">
        <h4 style="color: var(--bs-default); text-shadow: 1px 1px 1px rgba(255,255,255,0.5);">
            <strong>CYBER SECURITY</strong></h4>
    </div>
</div>

<div class="login-wrapper">
    <div id="alert" style="margin: 10px auto;"></div>

    <div class="card border-default">
        <div class="card-header text-bg-default">
            <h5> Recupere sua senha</h5>
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('forgot-password') ?>" autocomplete="off">
                <div class="input-group input-group-lg mb-3">
                    <span class="input-group-text" id="email-addon"><i class="fa fa-envelope"></i></span>
                    <input type="text" name="email" class="form-control" placeholder="E-mail" aria-label="E-mail"
                           aria-describedby="email-addon">
                </div>

                <div class="form-group">
                    <div class="controls">
                        <button type="submit" id="btnLogin" class="btn btn-default form-control">Recuperar</button>
                    </div>
                </div>
            </form>
            <!-- END Login Form -->
            <hr style="margin-top: 10px; margin-bottom: 10px;"/>
            <p class="clearfix">
                <a href="<?= base_url('login') ?>" style="color: var(--bs-default);"><i
                        class="fa fa-arrow-left"></i> Entrar
                    no portal</a>
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
