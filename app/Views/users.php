<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 */
?>


<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-user-plus"></i> Cadastro de usuários</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gerenciar usuários</h5>
        <form id="users_search" class="row align-items-end g-3 mt-3 mb-4">
            <div class="col">
                <label for="group" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('group', ['' => 'Todos'] + $groups, '', 'id="group" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="unit" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('unit', $units, '', 'id="unit" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('department', $departments, '', 'id="department" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('area', $areas, '', 'id="area" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="sector" class="form-label">Filtrar por setor</label>
                <?= form_dropdown('sector', $sectors, '', 'id="sector" onchange="tableUsers.draw()" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <table id="table_users" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Cód.</th>
                <th>Nome</th>
                <th>Status</th>
                <th>Nível de acesso</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_user" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar usuário</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_process" class="row">
                    <div class="col-12 mb-3">
                        <label for="unit_id" class="form-label">Unidade <i class="text-danger">*</i></label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_id" class="form-label">Departamento <i class="text-danger">*</i></label>
                        <select id="department_id" name="id_departamento" class="form-select"
                                onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="area_id" class="form-label">Áera <i class="text-danger">*</i></label>
                        <select id="area_id" name="id_area" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="sector_id" class="form-label">Setor <i class="text-danger">*</i></label>
                        <select id="sector_id" name="id_setor" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="user_name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="user_name">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveProcess" onclick="saveProcess()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let tableUsers = new DataTable('#table_users', {
        processing: true,
        serverSide: true,
        iDisplayLengt: 500,
        ajax: {
            url: '<?= url_to('users.list') ?>',
            type: 'POST',
            data: function (d) {
                Object.assign(d, $('#users_search').serializeArray().map(function (x) {
                    this[x.name] = x.value;
                    return this;
                }.bind({}))[0]);
                return d;
            }
        },
        columnDefs: [
            {
                width: '100%',
                targets: [1]
            },
            {
                className: 'text-center text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function updateFilters() {
        $.ajax({
            url: '<?= url_to('users.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#users_search').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#users_search [name="' + key + '"]').html($(value).html());
                });
                tableUsers.draw();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }

    function deleteUser(url, label, id) {
        confirmDeletion('Deseja remover "' + label + '" (Cód. #' + id + ') da lista de usuários?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableUsers.draw();
                }
            });
        })
    }
</script>
<?= $this->endSection() ?>
