<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $offices
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Estrutura Funcional</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gerenciar cargos e funções</h5>
        <form id="busca" class="row align-items-end g-3 mt-3 mb-4">
            <div class="col">
                <label for="department" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('groups', $groups, '', 'id="groups" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="units" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('units', $units, '', 'id="units" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('departments', $departments, '', 'id="departments" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('areas', $areas, '', 'id="areas" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="clearFilters()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <nav>
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="nav_office-tab" data-bs-toggle="tab"
                            data-bs-target="#nav_office"
                            type="button" role="tab" aria-controls="nav_office" aria-selected="true">Cargos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nav_function-tab" data-bs-toggle="tab" data-bs-target="#nav_function"
                            type="button" role="tab" aria-controls="nav_function" aria-selected="false">Funções
                    </button>
                </li>
            </ul>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
                 tabindex="0">
                <div class="row-cols-auto mt-4 mb-3">
                    <button id="new_office" class="btn btn-primary" onclick="addOffice()"><i
                            class="fa fa-plus"></i> Novo cargo
                    </button>
                </div>
                <table id="table_office" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Cargo</th>
                        <th class="text-center">Ações</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="nav_function" role="tabpanel" aria-labelledby="nav_function-tab" tabindex="0">
                <div class="row align-items-end">
                    <div class="col-4 my-3">
                        <label for="office_search" class="form-label">Filtrar por cargo</label>
                        <?= form_dropdown('office_id', ['' => 'Todos'] + $offices, '', 'id="office_search" class="form-select" onchange="tableFunction.draw()"') ?>
                    </div>
                    <div class="col-auto my-3">
                        <button id="new_function" class="btn btn-primary" onclick="addFunction()"><i
                                class="fa fa-plus"></i> Nova função
                        </button>
                    </div>
                </div>
                <table id="table_function" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Cargo</th>
                        <th>Função</th>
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
<div class="modal fade" id="modal_office" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar cargo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_office" class="row">
                    <div class="col-12 mb-3">
                        <label for="office_name" class="form-label">Nome do cargo</label>
                        <input type="text" class="form-control" name="nome" id="office_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="family_cbo" class="form-label">Família CBO</label>
                        <input type="text" class="form-control text-end" name="familia_cbo" id="family_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveOffice" onclick="saveOffice()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_function" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar função</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_function" class="row">
                    <input type="hidden" name="id">
                    <div class="col-12 mb-3">
                        <label for="function_office" class="form-label">Cargo</label>
                        <?= form_dropdown('id_cargo', ['' => 'selecione...'] + $offices, '', 'id="function_office" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="function_name" class="form-label">Nome da função</label>
                        <input type="text" class="form-control" name="nome" id="function_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="occupation_cbo" class="form-label">Ocupação CBO</label>
                        <input type="text" class="form-control text-end" name="ocupacao_cbo" id="occupation_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveFunction" onclick="saveFunction()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let officeId = '';
    let functionId = '';

    Inputmask('999999').mask(document.getElementById('family_cbo'));
    Inputmask('99').mask(document.getElementById('occupation_cbo'));

    const modalOffice = new bootstrap.Modal(document.getElementById('modal_office'));
    const modalFunction = new bootstrap.Modal(document.getElementById('modal_function'));

    const tableOffice = new DataTable('#table_office', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('functional_structure.list_offices') ?>',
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

    const tableFunction = new DataTable('#table_function', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('functional_structure.list_functions') ?>',
            type: 'POST',
            data: function (d) {
                d.office_id = $('#office_search').val();
                return d;
            }
        },
        columnDefs: [
            {
                width: '50%',
                targets: [0, 1]
            },
            {
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhuma função encontrada</span>';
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


    function updateFilters(event) {
        if (event.id === 'areas') {
            areaId = $('#busca [name="areas"]').val();
            reloadTable();
            return false;
        }
        $.ajax({
            url: '<?= url_to('functional_structure.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#busca').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $('#busca [name="units"]').html($(json.units).html());
                $('#busca [name="departments"]').html($(json.departments).html());
                $('#busca [name="areas"]').html($(json.areas).html());
                reloadTable();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }


    function reloadTable() {
        tableOffice.draw();
        tableFunction.draw();
    }


    function addOffice() {
        save_method = 'add';
        $('#form_office')[0].reset();
        $('#form_office [name="id"]').val('');
        $('#form_office').find('input, select, textarea').removeClass('is-invalid');
        $('#form_office').find('div.invalid-feedback').html('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalOffice.show();
        $('#modal_office .modal-title').text('Adicionar novo cargo');
        $('#modal_office .combo_nivel1').hide();
    }


    function addFunction() {
        $.ajax({
            url: '<?= url_to('functional_structure.new_function') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                office_id: officeId
            },
            beforeSend: function () {
                save_method = 'add';
                $('#form_function')[0].reset();
                $('#form_function [name="id"]').val('');
                $('#function_office').val(officeId);
                $('#form_function').find('input, select, textarea').removeClass('is-invalid');
                $('#form_function').find('div.invalid-feedback').html('');
                $('#form_function.form-group').removeClass('has-error');
                $('#form_function .help-block').empty();
                $('#modal_function .combo_nivel1').hide();
                $('#modal_function .modal-title').text('Adicionar nova função');
            },
            success: function (json) {
                $('#function_office').html($(json.groups).html());
                modalFunction.show();
            }
        });
    }


    function editOffice(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_office')[0].reset();
                $('#form_office').find('input, select, textarea').removeClass('is-invalid');
                $('#form_office').find('div.invalid-feedback').html('');
                $('#form_office.form-group').removeClass('has-error');
                $('#form_office .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_office [name="' + key + '"]').val(value);
                });
                officeId = json.id;
                $('#modal_office .modal-title').text('Editar cargo');
                modalOffice.show();
            }
        });
    }


    function editFunction(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_function')[0].reset();
                $('#form_function').find('input, select, textarea').removeClass('is-invalid');
                $('#form_function').find('div.invalid-feedback').html('');
                $('#form_function.form-group').removeClass('has-error');
                $('#form_function .help-block').empty();
            },
            success: function (json) {
                $('#function_office').html($(json.groups).html());
                $.each(json, function (key, value) {
                    $('#form_function [name="' + key + '"]').val(value);
                });
                $('#modal_function .modal-title').text('Editar função');
                functionId = json.id;
                modalFunction.show();
            }
        });
    }


    function saveOffice() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('functional_structure.create_office') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('functional_structure.update_office', 0) ?>').replace('0', officeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_office').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_office').find('input, select, textarea').removeClass('is-invalid');
                $('#form_office').find('div.invalid-feedback').html('');
                $('#btnSaveOffice').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalOffice.hide();
                updateFilters();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_office').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_office').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveOffice').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveFunction() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('functional_structure.create_function') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('functional_structure.update_function', 0) ?>').replace('0', functionId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_function').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_function').find('input, select, textarea').removeClass('is-invalid');
                $('#form_function').find('div.invalid-feedback').html('');
                $('#btnSaveFunction').text('Salvando...').attr('disabled', true);
            },
            success: function (json) {
                modalFunction.hide();
                tableFunction.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_function').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_function').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveFunction').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteOffice(url, label) {
        confirmDeletion('Deseja remover o cargo "' + label + '"?', () => {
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


    function deleteFunction(url, label) {
        confirmDeletion('Deseja remover a função "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableOffice.draw();
                }
            });
        })
    }


    function nextFunction(id) {
        officeId = id;
        functionId = '';
        reloadTable();
        bootstrap.Tab.getInstance(document.getElementById('nav_function-tab')).show();
    }

</script>
<?= $this->endSection() ?>
