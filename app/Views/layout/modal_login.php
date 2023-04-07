<div class="modal" id="modal_login" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sua sessão expirou</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="login/buu" method="post" autocomplete="new-password">
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label for="inputEmail" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control" id="inputEmail" name="email" value="">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="inputPassword" class="col-sm-2 col-form-label d-flex justify-content-end">Senha</label>
                        <div class="col-sm-10">
                            <input type="password" name="password" class="form-control" id="inputPassword">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="<?= url_to('logout') ?>" class="btn btn-secondary">Desconectar</a>
                    <button type="button" class="btn btn-success" onclick="bootbox.alert('Buu')">Teste</button>
                    <button class="btn btn-success">Restaurar sessão e prosseguir</button>
                </div>
            </form>
        </div>
    </div>
</div>
