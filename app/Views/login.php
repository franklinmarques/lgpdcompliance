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
            <h5> Entre na sua conta</h5>
        </div>
        <div class="card-body">
            <form id="form" method="post" data-aviso="alert" class="ajax-simple" action="<?= base_url('login') ?>"
                  autocomplete="off">
                <div class="input-group input-group-lg mb-3">
                    <span class="input-group-text" id="email-addon"><i class="fa fa-user"></i></span>
                    <input type="text" name="email" class="form-control" placeholder="E-mail" aria-label="E-mail"
                           aria-describedby="email-addon">
                </div>

                <div class="input-group input-group-lg mb-3">
                    <span class="input-group-text" id="password-addon"><i class="fa fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Senha"
                           aria-label="Senha" aria-describedby="password-addon" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <div class="controls">
                        <button type="submit" id="btnLogin" class="btn btn-default form-control">Entrar
                        </button>
                    </div>
                </div>
            </form>
            <!-- END Login Form -->
            <hr style="margin-top: 10px; margin-bottom: 10px;"/>
            <p class="clearfix">
                <a href="<?= base_url('forgot-password') ?>" style="color: var(--bs-default);">Esqueceu a senha?</a>
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $('#form').submit(function (e) {
        e.preventDefault();
        window.location.href = '<?= base_url('home') ?>';
    });
</script>
<?= $this->endSection() ?>
