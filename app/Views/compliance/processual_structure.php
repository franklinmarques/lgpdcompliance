<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 * @var array $processes
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Estrutura Processual</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Inventário de processos possuidores de tratamento de dados</h5>
        <form id="process_search" class="row align-items-end g-3 mt-3 mb-4">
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
                <?= form_dropdown('sector', $sectors, '', 'id="sector" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="sector" class="form-label">Filtrar por processo</label>
                <?= form_dropdown('process', $processes, '', 'id="process" onchange="tableProcess.draw()" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <div class="row-cols-auto mt-4 mb-3">
            <button id="new_process" class="btn btn-primary" onclick="addProcess()"><i class="fa fa-plus"></i> Novo
                processo
            </button>
        </div>
        <table id="table_process" class="table table-bordered table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Processo</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_process" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar processo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row justify-content-end">
                    <div class="col-auto">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" id="btnSaveProcess" onclick="saveProcess()">Salvar
                        </button>
                    </div>
                </div>
                <form action="#" id="form_process" class="row">
                    <div class="col-12 mb-2">
                        <label for="group_id" class="form-label">Grupo <i class="text-danger">*</i></label>
                        <?= form_dropdown('id_grupo', ['' => 'selecione...'] + $groups, '', 'id="group_id" onchange="editStructures()" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="unit_id" class="form-label">Unidade <i class="text-danger">*</i></label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="department_id" class="form-label">Departamento <i class="text-danger">*</i></label>
                        <select id="department_id" name="id_departamento" class="form-select"
                                onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="area_id" class="form-label">Áera <i class="text-danger">*</i></label>
                        <select id="area_id" name="id_area" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="sector_id" class="form-label">Setor <i class="text-danger">*</i></label>
                        <select id="sector_id" name="id_setor" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="process_name" class="form-label">Nome do processo <i
                                class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="process_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="form-check">
                            <input name="possui_dados_pessoais" class="form-check-input" type="checkbox" value="1"
                                   id="has_personal_data">
                            <label class="form-check-label" for="has_personal_data">
                                Possui dados pessoais?
                            </label>
                        </div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="form-check">
                            <input name="possui_dados_sensiveis" class="form-check-input" type="checkbox" value="1"
                                   id="has_sensitive_data">
                            <label class="form-check-label" for="has_sensitive_data">
                                Possui dados sensíveis?
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <!--<div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveProcess" onclick="saveProcess()">Salvar
                </button>
            </div>-->
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let processId = '';

    const modalProcess = new bootstrap.Modal(document.getElementById('modal_process'));

    const tableProcess = new DataTable('#table_process', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('processual_structure.list') ?>',
            data: function (d) {
                Object.assign(d, $('#process_search').serializeArray().map(function (x) {
                    this[x.name] = x.value;
                    return this;
                }.bind({}))[0]);
            },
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


    function updateFilters() {
        $.ajax({
            url: '<?= url_to('processual_structure.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#process_search').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#process_search [name="' + key + '"]').html($(value).html());
                });
                tableProcess.draw();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }


    function editStructures() {
        const form = $('#form_process').serialize();
        $.ajax({
            url: '<?= url_to('processual_structure.edit_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: form,
            beforeSend: function () {
                $('#form_process select').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_process [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_process select[name="' + key + '"]').html($(value).html());
                    } else {
                        $('#form_process [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
            },
            complete: function () {
                $('#form_process select').prop('disabled', false);
            }
        });
    }


    function addProcess() {
        $.ajax({
            url: '<?= url_to('processual_structure.new') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#process_search').serialize(),
            beforeSend: function () {
                save_method = 'add';
                $('#form_process')[0].reset();
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#form_process.form-group').removeClass('has-error');
                $('#form_process .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_process select[name="' + key + '"]').html($(value).html());
                });
                $('#modal_process .modal-title').text('Adicionar novo processo');
                modalProcess.show();
            }
        });
    }


    function editProcess(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_process')[0].reset();
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#form_process.form-group').removeClass('has-error');
                $('#form_process .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_process [name="' + key + '"]').val(value);
                });
                $.each(json.dropdowns, function (key, value) {
                    $('#form_process select[name="' + key + '"]').html($(value).html());
                });
                processId = json.id;
                $('#modal_process .modal-title').text('Editar processo');
                modalProcess.show();
            }
        });
    }

    function saveProcess() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('processual_structure.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('processual_structure.update', 0) ?>').replace('0', processId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_process').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#btnSaveProcess').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalProcess.hide();
                tableProcess.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_process').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_process').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveProcess').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteProcess(url, label) {
        confirmDeletion('Deseja remover o processo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableProcess.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
