<?php
/**
 * @var array $groups
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Estrutura Empresarial</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gerenciar grupos empresariais</h5>
        <nav>
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="nav_group-tab" data-bs-toggle="tab" data-bs-target="#nav_group"
                            type="button" role="tab" aria-controls="nav_group" aria-selected="true">Grupos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nav_unit-tab" data-bs-toggle="tab" data-bs-target="#nav_unit"
                            type="button" role="tab" aria-controls="nav_unit" aria-selected="false">Unidades
                    </button>
                </li>
            </ul>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane show active" id="nav_group" role="tabpanel" aria-labelledby="nav_group-tab"
                 tabindex="0">
                <div class="row-cols-auto mt-4 mb-3">
                    <button id="new_group" class="btn btn-primary" onclick="addGroup()"><i
                            class="fa fa-plus"></i> Novo grupo
                    </button>
                </div>
                <table id="table_group" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Grupo</th>
                        <th class="text-center">Ações</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="nav_unit" role="tabpanel" aria-labelledby="nav_unit-tab" tabindex="0">
                <div class="row align-items-end">
                    <div class="col-4 my-3">
                        <label for="group_search" class="form-label">Filtrar por grupo</label>
                        <?= form_dropdown('group_id', ['' => 'Todos'] + $groups, '', 'id="group_search" class="form-select" onchange="tableUnit.draw()"') ?>
                    </div>
                    <div class="col-auto my-3">
                        <button id="new_unit" class="btn btn-primary" onclick="addUnit()"><i
                                class="fa fa-plus"></i> Nova unidade
                        </button>
                    </div>
                </div>
                <table id="table_unit" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Grupo</th>
                        <th>Unidade</th>
                        <th>Responsável</th>
                        <th class="text-center">Ações</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_group" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar grupo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_group" class="row">
                    <div class="col mb-3">
                        <label for="group_name" class="form-label">Nome do grupo</label>
                        <input type="text" class="form-control" name="nome" id="group_name">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveGroup" onclick="saveGroup()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_unit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar unidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_unit" class="row">
                    <input type="hidden" name="id">
                    <div class="col-12 mb-3">
                        <label for="unit_group" class="form-label">Grupo</label>
                        <?= form_dropdown('id_grupo', ['' => 'selecione...'] + $groups, '', 'id="unit_group" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="unit_name" class="form-label">Nome da unidade</label>
                        <input type="text" class="form-control" name="nome" id="unit_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="unit_responsible" class="form-label">Responsável</label>
                        <input type="text" class="form-control" name="responsavel" id="unit_responsible">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveUnit" onclick="saveUnit()">Salvar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let groupId = '';
    let unitId = '';

    const modalGroup = new bootstrap.Modal(document.getElementById('modal_group'));
    const modalUnit = new bootstrap.Modal(document.getElementById('modal_unit'));

    const tableGroup = new DataTable('#table_group', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('business_group.list_groups') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '100%',
                targets: [0]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    const tableUnit = new DataTable('#table_unit', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('business_group.list_units') ?>',
            type: 'POST',
            data: function (d) {
                d.id_group = $('#group_search').val();
                return d;
            }
        },
        columnDefs: [
            {
                width: '33%',
                targets: [0, 1]
            },
            {
                width: '34%',
                targets: [2]
            },
            {
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhuma unidade encontrada</span>';
                    }
                    return data;
                },
                targets: [1]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });


    function updateFilters() {
        const id = $('#group_search').val();
        $.ajax({
            url: '<?= url_to('business_group.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: {id: id},
            success: function (json) {
                $('#group_search').html($(json.groups).html());
                groupId = $('#group_search').val();
                reloadTable();
            }
        });
    }


    function reloadTable() {
        tableGroup.draw();
        tableUnit.draw();
    }


    function addGroup() {
        save_method = 'add';
        $('#form_group')[0].reset();
        $('#form_group [name="id"]').val('');
        $('#form_group').find('input, select, textarea').removeClass('is-invalid');
        $('#form_group').find('div.invalid-feedback').html('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalGroup.show();
        $('#modal_group .modal-title').text('Adicionar novo grupo');
        $('#modal_group .combo_nivel1').hide();
    }


    function addUnit() {
        $.ajax({
            url: '<?= url_to('business_group.new_unit') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                group_id: groupId
            },
            beforeSend: function () {
                save_method = 'add';
                $('#form_unit')[0].reset();
                $('#form_unit [name="id"]').val('');
                $('#unit_group').val(groupId);
                $('#form_unit').find('input, select, textarea').removeClass('is-invalid');
                $('#form_unit').find('div.invalid-feedback').html('');
                $('#form_unit.form-group').removeClass('has-error');
                $('#form_unit .help-block').empty();
                $('#modal_unit .combo_nivel1').hide();
                $('#modal_unit .modal-title').text('Adicionar nova unidade');
            },
            success: function (json) {
                $('#unit_group').html($(json.groups).html());
                modalUnit.show();
            }
        });
    }


    function editGroup(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_group')[0].reset();
                $('#form_group').find('input, select, textarea').removeClass('is-invalid');
                $('#form_group').find('div.invalid-feedback').html('');
                $('#form_group.form-group').removeClass('has-error');
                $('#form_group .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_group [name="' + key + '"]').val(value);
                });
                groupId = json.id;
                $('#modal_group .modal-title').text('Editar grupo');
                modalGroup.show();
            }
        });
    }


    function editUnit(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_unit')[0].reset();
                $('#form_unit').find('input, select, textarea').removeClass('is-invalid');
                $('#form_unit').find('div.invalid-feedback').html('');
                $('#form_unit.form-group').removeClass('has-error');
                $('#form_unit .help-block').empty();
            },
            success: function (json) {
                $('#unit_group').html($(json.groups).html());
                $.each(json, function (key, value) {
                    $('#form_unit [name="' + key + '"]').val(value);
                });
                $('#modal_unit .modal-title').text('Editar unidade');
                unitId = json.id;
                modalUnit.show();
            }
        });
    }


    function saveGroup() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('business_group.create_group') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('business_group.update_group', 0) ?>').replace('0', groupId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_group').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_group').find('input, select, textarea').removeClass('is-invalid');
                $('#form_group').find('div.invalid-feedback').html('');
                $('#btnSaveGroup').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalGroup.hide();
                updateFilters();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_group').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_group').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveGroup').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveUnit() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('business_group.create_unit') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('business_group.update_unit', 0) ?>').replace('0', unitId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_unit').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_unit').find('input, select, textarea').removeClass('is-invalid');
                $('#form_unit').find('div.invalid-feedback').html('');
                $('#btnSaveUnit').text('Salvando...').attr('disabled', true);
            },
            success: function (json) {
                modalUnit.hide();
                tableUnit.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_unit').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_unit').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveUnit').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteGroup(url, label) {
        confirmDeletion('Deseja remover o grupo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    updateFilters();
                }
            });
        })
    }


    function deleteUnit(url, label) {
        confirmDeletion('Deseja remover a unidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableGroup.draw();
                }
            });
        })
    }


    function nextUnit(id) {
        groupId = id;
        unitId = '';
        sectorId = '';
        reloadTable();
        bootstrap.Tab.getInstance(document.getElementById('nav_unit-tab')).show();
    }

</script>
<?= $this->endSection() ?>
