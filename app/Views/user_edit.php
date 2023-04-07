<?php
/**
 * @var User $user
 * @var array $bondTypes
 * @var array $levelAccess
 * @var array $status
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 */

use App\Entities\User;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default">
        <span><i class="fa fa-user-plus"></i> Edição de usuário: <?= $user->nome ?></span>
    </header>
    <div class="card-body">
        <div id="alert"></div>
        <?= form_open(url_to('users.update', $user->id), ['id' => 'form', 'data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload'], ['_method' => 'PUT']); ?>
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
                    <input type="text" id="name" name="nome" class="form-control" value="<?= $user->nome ?>">
                    <div class="invalid-feedback"></div>
                </div>
                <label for="email" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>
                <div class="col-sm-4">
                    <input type="email" id="email" name="email" class="form-control" value="<?= $user->email ?>">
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
                    <?= form_dropdown('tipo_vinculo', $bondTypes, $user->tipo_vinculo, 'id="bond_type" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="level_access" class="col-sm-2 col-form-label d-flex justify-content-end">Nível de
                    acesso</label>
                <div class="col-sm-4">
                    <?= form_dropdown('nivel_acesso', $levelAccess, $user->nivel_acesso, 'id="level_access" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="status" class="col-sm-2 col-form-label d-flex justify-content-end">Status</label>
                <div class="col-sm-4">
                    <?= form_dropdown('status', $status, $user->status, 'id="status" class="form-select"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="group_id" class="col-sm-2 col-form-label d-flex justify-content-end">Grupo</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_grupo', $groups, $user->id_grupo, 'id="group_id" onchange="updateStructures()" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="unit_id" class="col-sm-2 col-form-label d-flex justify-content-end">Unidade</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_unidade', $units, $user->id_unidade, 'id="unit_id" onchange="updateStructures()" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="department_id"
                       class="col-sm-2 col-form-label d-flex justify-content-end">Departamento</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_depto', $departments, $user->id_depto, 'id="department_id" onchange="updateStructures()" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="area_id" class="col-sm-2 col-form-label d-flex justify-content-end">Área</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_area', $areas, $user->id_area, 'id="area_id" onchange="updateStructures()" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
                <label for="sector_id" class="col-sm-2 col-form-label d-flex justify-content-end">Setor</label>
                <div class="col-sm-4">
                    <?= form_dropdown('id_setor', $sectors, $user->id_setor, 'id="sector_id" class="form-select structure"'); ?>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="home_page" class="col-sm-2 col-form-label d-flex justify-content-end">Página inicial</label>
                <div class="col-sm-10">
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="home_page-addon"><?= base_url() ?>/</span>
                        <input type="text" id="home_page" name="pagina_inicial" class="form-control"
                               aria-describedby="home_page-addon" value="<?= $user->pagina_inicial ?>">
                    </div>
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="observation" class="col-sm-2 col-form-label d-flex justify-content-end">Obervações
                    gerais</label>
                <div class="col-sm-10">
                    <textarea id="observation" name="observacoes_historico"
                              class="form-control"><?= $user->observacoes_historico ?></textarea>
                    <div class="invalid-feedback"></div>
                </div>
            </div>

        </fieldset>
        <hr>
        <fieldset>
            <legend>Sistema de gerenciamento de acesso à funcionalidades da Plataforma</legend>
            <ul class="tree" role="tree">
                <li aria-level="1" role="tree-item" class="treeview-category" tabindex="-1">
                    <input type="checkbox" class="mx-1 form-check-input">One
                </li>
                <li aria-level="1" role="tree-item" class="treeview-category" tabindex="-1">
                    <input type="checkbox" class="mx-1 form-check-input">Two
                </li>
                <li aria-level="1" role="tree-item" tabindex="-1">
                    <a style="margin-left: -1rem;" class="treeview-category" data-mdb-toggle="collapse"
                       data-mdb-target="#level-748180" role="button" tabindex="-1" aria-expanded="true">
                        <span aria-label="toggle">
                            <i class="fas fa-angle-right mx-1" style="transform: rotate(90deg);"></i>
                        </span>
                        <input type="checkbox" class="mx-1 form-check-input">Three
                    </a>
                    <ul class="tree collapse show" id="level-748180" role="group" style="">
                        <li aria-level="2" role="tree-item" class="treeview-category" tabindex="-1"><input
                                type="checkbox" class="mx-1 form-check-input" autocompleted="">Second-one
                        </li>
                        <li aria-level="2" role="tree-item" class="treeview-category" tabindex="-1"><input
                                type="checkbox" class="mx-1 form-check-input">Second-two
                        </li>
                        <li aria-level="2" role="tree-item" tabindex="-1">
                            <a style="margin-left: -1rem;" class="treeview-category" data-mdb-toggle="collapse"
                               data-mdb-target="#level-770097" role="button" tabindex="-1" aria-expanded="true"><span
                                    aria-label="toggle"><i class="fas fa-angle-right mx-1"
                                                           style="transform: rotate(90deg);"></i></span><input
                                    type="checkbox" class="mx-1 form-check-input">Second-three</a>
                            <ul id="level-770097" role="group" class="tree collapse show" style="">
                                <li aria-level="3" role="tree-item" tabindex="-1">
                                    <a style="margin-left: -1rem;" class="treeview-category active"
                                       data-mdb-toggle="collapse" data-mdb-target="#level-46197" role="button"
                                       tabindex="-1" aria-expanded="true"><span aria-label="toggle"><i
                                                class="fas fa-angle-right mx-1"
                                                style="transform: rotate(90deg);"></i></span><input type="checkbox"
                                                                                                    class="mx-1 form-check-input">Third-one</a>
                                    <ul id="level-46197" role="group" class="tree collapse show" style="">
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-one
                                        </li>
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-two
                                        </li>
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-three
                                        </li>
                                    </ul>
                                </li>
                                <li aria-level="3" role="tree-item" class="treeview-category" tabindex="-1"><input
                                        type="checkbox" class="mx-1 form-check-input">Third-two
                                </li>
                                <li aria-level="3" role="tree-item" tabindex="-1">
                                    <a style="margin-left: -1rem;" class="treeview-category" data-mdb-toggle="collapse"
                                       data-mdb-target="#level-38501" role="button" tabindex="-1"
                                       aria-expanded="true"><span aria-label="toggle"><i class="fas fa-angle-right mx-1"
                                                                                         style="transform: rotate(90deg);"></i></span><input
                                            type="checkbox" class="mx-1 form-check-input">Third-three</a>
                                    <ul id="level-38501" role="group" class="tree collapse show" style="">
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-one
                                        </li>
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-two
                                        </li>
                                        <li aria-level="4" role="tree-item" class="treeview-category" tabindex="-1">
                                            <input type="checkbox" class="mx-1 form-check-input">Fourth-three
                                        </li>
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
    const tree = document.querySelectorAll('.tree');
    tree.forEach(triggerEl => {
        triggerEl.addEventListener('change', el => {
            el.target.checked = true;
            // console.log(el.target)
            // el.target.parentElement.querySelector(".tree").prop('checked', true);
            // this.childNodes.forEach()
        })
    })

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
