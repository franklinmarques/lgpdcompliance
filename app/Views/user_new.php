<?php
/**
 * @var array $groups
 * @var array $bondTypes
 * @var array $status
 * @var array $levelAccess
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<style>
    ul, #myUL {
        list-style-type: none;
    }

    #myUL {
        margin: 0;
        padding: 0;
    }

    .caret {
        cursor: pointer;
        -webkit-user-select: none; /* Safari 3.1+ */
        -moz-user-select: none; /* Firefox 2+ */
        -ms-user-select: none; /* IE 10+ */
        user-select: none;
    }

    .caret::before {
        content: "\2303";
        color: black;
        display: inline-block;
        margin-right: 6px;
        transform: rotate(90deg);
        transition: transform .35s ease
    }

    .caret-down::before {
        -ms-transform: rotate(180deg); /* IE 9 */
        -webkit-transform: rotate(180deg); /* Safari */
        transform: rotate(180deg);
        transition: transform .35s ease
    }

    .nested {
        display: none;
    }

    .active {
        display: block;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default">
        <span><i class="fa fa-user-plus"></i> Cadastro de usuário</span>
    </header>
    <div class="card-body">
        <div id="alert"></div>
        <?= form_open(url_to('users.create'), ['id' => 'form', 'data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload']); ?>
        <?= csrf_field(); ?>
        <div class="row justify-content-end">
            <div class="col-auto">
                <button name="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
            </div>
        </div>
        <fieldset>
            <legend>Dados do usuário</legend>
            <div class="mb-3 row">
                <label for="name" class="col-sm-2 col-form-label d-flex justify-content-end">Nome</label>
                <div class="col-sm-4">
                    <input type="text" id="name" name="nome" class="form-control" value="">
                    <div class="invalid-feedback"></div>
                </div>
                <label for="email" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>
                <div class="col-sm-4">
                    <input type="email" id="email" name="email" class="form-control" value="">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="senha" class="col-sm-2 col-form-label d-flex justify-content-end">Senha</label>
                <div class="col-sm-4">
                    <input type="password" id="senha" name="senha" class="form-control flatpickr"
                           value="">
                    <div class="invalid-feedback"></div>
                </div>
                <label for="password_confirmation" class="col-sm-2 col-form-label d-flex justify-content-end">Confirmar
                    senha</label>
                <div class="col-sm-4">
                    <input type="password" id="password_confirmation" name="confirmar_senha" class="form-control"
                           value="">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="bond_type" class="col-sm-2 col-form-label d-flex justify-content-end">Tipo de
                    vínculo</label>
                <div class="col-sm-4">
                    <?= form_dropdown('tipo_vinculo', $bondTypes, '', 'id="bond_type" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="level_access" class="col-sm-2 col-form-label d-flex justify-content-end">Nível de
                    acesso</label>
                <div class="col-sm-4">
                    <?= form_dropdown('nivel_acesso', $levelAccess, '', 'id="level_access" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="status" class="col-sm-2 col-form-label d-flex justify-content-end">Status</label>
                <div class="col-sm-4">
                    <?= form_dropdown('status', $status, '', 'id="status" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="group_id" class="col-sm-2 col-form-label d-flex justify-content-end">Grupo</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_grupo', $groups, '', 'id="group_id" onchange="updateStructures()" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="unit_id" class="col-sm-2 col-form-label d-flex justify-content-end">Unidade</label>
                <div class="col-sm-4">
                    <select name="id_unidade" id="unit_id" class="form-select structure" onchange="updateStructures();">
                        <option value="">selecione...</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="department_id"
                       class="col-sm-2 col-form-label d-flex justify-content-end">Departamento</label>
                <div class="col-sm-4">
                    <select name="id_depto" id="department_id" class="form-select structure"
                            onchange="updateStructures();">
                        <option value="">selecione...</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="area_id" class="col-sm-2 col-form-label d-flex justify-content-end">Área</label>
                <div class="col-sm-4">
                    <select name="id_area" id="area_id" class="form-select structure" onchange="updateStructures();">
                        <option value="">selecione...</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="sector_id" class="col-sm-2 col-form-label d-flex justify-content-end">Setor</label>
                <div class="col-sm-4">
                    <select name="id_setor" id="sector_id" class="form-select structure">
                        <option value="">selecione...</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="home_page" class="col-sm-2 col-form-label d-flex justify-content-end">Página inicial</label>
                <div class="col-sm-10">
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="home_page-addon"><?= base_url() ?>/</span>
                        <input type="text" id="home_page" name="pagina_inicial" class="form-control"
                               aria-describedby="home_page-addon">
                    </div>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="observation" class="col-sm-2 col-form-label d-flex justify-content-end">Obervações
                    gerais</label>
                <div class="col-sm-10">
                    <textarea id="observation" name="observacoes_historico" class="form-control"></textarea>
                    <div class="invalid-feedback"></div>
                </div>
            </div>

        </fieldset>
        <hr>
        <fieldset>
            <legend>Sistema de gerenciamento de acesso à funcionalidades da Plataforma</legend>
            <ul id="myUL">
                <li><span class="caret">Beverages</span>
                    <ul class="nested">
                        <li>Water</li>
                        <li>Coffee</li>
                        <li><span class="caret">Tea</span>
                            <ul class="nested">
                                <li>Black Tea</li>
                                <li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>

        </fieldset>
        <?= form_close(); ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const toggler = document.getElementsByClassName("caret");
    for (let i = 0; i < toggler.length; i++) {
        toggler[i].addEventListener("click", function () {
            this.parentElement.querySelector(".nested").classList.toggle("active");
            this.classList.toggle("caret-down");
        });
    }

    function updateStructures() {
        const data = $('#form .structure').serialize();
        $.ajax({
            url: '<?= url_to('users.update_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: data,
            beforeSend: function () {
                $('#form .structure').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form .structure[name="' + key + '"]').html($(value).html());
                });
            },
            complete: function () {
                $('#form .structure').prop('disabled', false);
            }
        });
    }
</script>
<?= $this->endSection() ?>
