<?php

/**
 * @var AuthEntityInterface $user
 * @var array $empresasStatus
 * @var array $tiposTelaInicial
 */

use App\Entities\AuthEntityInterface;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
    <div id="alert"></div>

    <section class="card border-default">
        <header class="card-header text-bg-default">
            <span><i class="fa fa-reorder"></i> Meu perfil</span>
        </header>
        <div class="card-body">
            <?= form_open('profile', ['data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload'], ['id' => $user->id]); ?>
            <?= csrf_field(); ?>
            <div class="mb-3 row">
                <label for="inputDate" class="col-sm-2 col-form-label d-flex justify-content-end">Data/hora</label>
                <div class="col-sm-3">
                    <input type="text" name="data_cadastro" class="form-control flatpickr"
                           value="<?= $user->data_cadastro ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputHeader"
                       class="col-sm-2 col-form-label d-flex justify-content-end">Cabeçalho</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputHeader" name="cabecalho"
                           value="<?= $user->cabecalho ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputName" class="col-sm-2 col-form-label d-flex justify-content-end">Nome</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputName" name="nome" value="<?= $user->nome ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputEmail" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>
                <div class="col-sm-10">
                    <input type="email" class="form-control" id="inputEmail" name="email" value="<?= $user->email ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="staticObs" class="col-sm-2 col-form-label d-flex justify-content-end">Obs.:</label>
                <div class="col-sm-10">
                    <input type="text" readonly class="form-control-plaintext" id="staticObs"
                           value="(Caso não queira alterar a senha, deixe os campos abaixo em branco)">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-2 col-form-label d-flex justify-content-end">Senha
                    antiga</label>
                <div class="col-sm-10">
                    <input type="password" name="senha" class="form-control" id="inputPassword">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputNewPassword" class="col-sm-2 col-form-label d-flex justify-content-end">Nova
                    senha</label>
                <div class="col-sm-10">
                    <input type="password" name="nova_senha" class="form-control" id="inputNewPassword">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPasswordConfirmation" class="col-sm-2 col-form-label d-flex justify-content-end">Confirmar
                    nova senha</label>
                <div class="col-sm-10">
                    <input type="password" name="confirmacao_nova_senha" class="form-control"
                           id="inputPasswordConfirmation">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputStatus" class="col-sm-2 col-form-label d-flex justify-content-end">Situação</label>
                <div class="col-sm-2">
                    <?= form_dropdown('status', $empresasStatus, $user->status, 'class="form-select" id="inputStatus" aria-label="Default select example"') ?>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-sm-6">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch"
                               id="flexSwitchCheckDefault" <?= $user->status ? 'checked' : '' ?>>
                        <label class="form-check-label" for="flexSwitchCheckDefault">Visualizar
                            Pílulas de Conhecimento na tela inicial </label>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputInitialMedia" class="col-sm-2 col-form-label d-flex justify-content-end">Fundo da
                    tela inicial</label>
                <div class="col-sm-3">
                    <?= form_dropdown('tipo_tela_inicial', $tiposTelaInicial, $user->tipo_tela_inicial, 'class="form-select" id="inputInitialMedia" aria-label="Default select example"') ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-3 offset-2">
                    <button name="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPasswordConfirmation"
                       class="col-sm-2 col-form-label d-flex justify-content-end">Teste</label>
                <div class="col-sm-10">
                    <textarea name="content" id="editor" class="form-control"></textarea>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <table id="table" class="table">
                    <thead>
                    <tr>
                        <td>Id</td>
                        <td>Nome</td>
                        <td>Descrição</td>
                    </tr>
                    </thead>
                </table>
            </div>
            <?= form_close(); ?>
        </div>
    </section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        ClassicEditor
            .create(document.getElementById('editor'), {
                // language: 'pt-br'
            })
            .catch(error => {
                console.error(error);
            });

        $('.flatpickr').flatpickr({
            format: 'Y-m-d H:i',
            altFormat: 'd/m/Y H:i',
            altInput: true,
            enableTime: true,
        });
        let table = $('#table').DataTable();
    </script>
<?= $this->endSection() ?>