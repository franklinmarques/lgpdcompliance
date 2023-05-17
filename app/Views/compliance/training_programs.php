<?php
/**
 * @var array $types
 * @var array $classifications
 * @var array $statuses
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Programas de Sensibilização e Capacitação</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Sensibilizações e capacitação</h5>
        <div class="row align-items-end my-4">
            <div class="col-auto">
                <button id="new_incident" onclick="addProgram()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Novo programa
                </button>
            </div>
            <div class="col-4">
                <label for="search_program" class="form-label">Selecionar programa</label>
                <select id="search_program" name="programa" class="form-select" onchange="tableProgram.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_program" class="table table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th>Título do programa</th>
                    <th>Tipo do programa</th>
                    <th nowrap>Responsável<br>pelo programa</th>
                    <th>Data de execução</th>
                    <th>Classificação do programa</th>
                    <th>Documentos de apoio</th>
                    <th nowrap>Abrangência<br>do programa</th>
                    <th>Programa realizado?</th>
                    <th class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_program" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar programa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_program" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="title" class="form-label">Título <i class="text-danger">*</i></label>
                        <input id="title" name="titulo" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="type" class="form-label">Tipo</label>
                        <?= form_dropdown('tipo', ['' => 'selecione...'] + $types, '', 'id="type" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="execution_date" class="form-label">Data de execução <i class="text-danger">*</i></label>
                        <input id="execution_date" name="data_execucao" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="responsible_name" class="form-label">Responsável pelo programa <i class="text-danger">*</i></label>
                        <textarea id="responsible_name" name="nome_responsavel" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="supporting_documents" class="form-label">Documentos de apoio</label>
                        <textarea id="supporting_documents" name="documentos_apoio" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="program_scope" class="form-label">Abrangência do programa</label>
                        <textarea id="program_scope" name="abrangencia_programa" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="classification" class="form-label">Classificação</label>
                        <?= form_dropdown('classificacao', ['' => 'selecione...'] + $classifications, '', 'id="classification" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto">
                        <label for="program_performed" class="form-label">Programa realizado?</label>
                        <?= form_dropdown('programa_realizado', ['' => 'selecione...'] + $statuses, '', 'id="program_performed" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveProgram" onclick="saveProgram()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_participants" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar requerimento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_participants" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="requirement_name" class="form-label">Grupo</label>
                        <select id="group_id" name="id_grupo" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="unit_id" class="form-label">Unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="getStructures()">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="department_id" class="form-label">Departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="area_id" class="form-label">Área</label>
                        <select id="area_id" name="id_area" class="form-select" onchange="getStructures()">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select id="sector_id" name="id_setor" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <select id="user_id" name="id_usuario[]" multiple class="form-control demo2"></select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveParticipant" onclick="saveParticipants()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let programId = '';
    let participantId = '';

    const modalProgram = new bootstrap.Modal(document.getElementById('modal_program'));
    const modalParticipant = new bootstrap.Modal(document.getElementById('modal_participants'));

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    const demo1 = $('.demo2').bootstrapDualListbox({
            filterPlaceHolder: 'Filtrar',
            moveOnSelect: false,
            preserveSelectionOnMove: 'moved',
            nonSelectedListLabel: 'Colaboradores disponíveis',
            selectedListLabel: 'Colaboradores alocados',
            helperSelectNamePostfix: false,
            selectorMinimalHeight: 152,
            infoText: false
        });

    const tableProgram = new DataTable('#table_program', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: true,
        ajax: {
            url: '<?= url_to('training_programs.list') ?>',
            type: 'POST',
            data: d => {
               d.program_id = $('#search_program').val();
               return d;
            },
            dataSrc: json => {
                $('#search_program').html($(json.programs).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '40%',
                targets: [2]
            },
            {
                width: '30%',
                targets: [0, 3, 4 , 5, 6, 7]
            },
            {
                className: 'text-center',
                targets: [1, 3, 7]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    $('input.toggle-vis').on('click', function () {
        tableProgram.column(this.value).visible(this.checked);
    });

    function addProgram() {
        save_method = 'add';
        programId = '';
        $('#form_program')[0].reset();
        clearErrors('#form_program');
        $('#form_program.form-group').removeClass('has-error');
        $('#form_program .help-block').empty();
        $('#modal_program .modal-title').text('Adicionar novo programa');
        modalProgram.show();
    }

    function editProgram(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_program')[0].reset();
                clearErrors('#form_program');
                $('#form_program.form-group').removeClass('has-error');
                $('#form_program .help-block').empty();
            },
            success: json => {
                programId = json.id;
                $.each(json, (key, value) => {
                    $('#form_program [name="' + key + '"]').val(value);
                });
                $('#modal_program .modal-title').text('Editar programa');
                modalProgram.show();
            }
        });
    }

    function setParticipants(id) {
        $.ajax({
            url: ('<?= url_to('training_programs.set_participants', 0) ?>').replace('0', id),
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_participants')[0].reset();
                $('#form_participants [name="id"]').val('');
                clearErrors('#form_participants');
                $('#form_participants.form-group').removeClass('has-error');
                $('#form_participants .help-block').empty();
                $('#modal_participants .combo_nivel1').hide();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#' + key).html($(value).html());
                });
                demo1.bootstrapDualListbox('refresh', true);
                modalParticipant.show();
                programId = id;
            }
        });
    }

    function getStructures() {
        $.ajax({
            url: '<?= url_to('training_programs.get_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                id: programId,
                group_id: $('#group_id').val(),
                unit_id: $('#unit_id').val(),
                department_id: $('#department_id').val(),
                area_id: $('#area_id').val(),
                sector_id: $('#sector_id').val(),
                user_id: $('#user_id').val(),
            },
            beforeSend: () => { $('#group_id, #unit_id, #department_id, #area_id, #sector_id').prop('disabled', true) },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_participants #' + key + '').html($(value).html());
                });
                demo1.bootstrapDualListbox('refresh', true);
            },
            complete: () => { $('#group_id, #unit_id, #department_id, #area_id, #sector_id').prop('disabled', false) }
        });
    }

    function saveProgram() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('training_programs.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('training_programs.update', 0) ?>').replace('0', programId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_program').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_program');
                $('#btnSaveProgram').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalProgram.hide();
                tableProgram.draw();
            },
            error: event => { showErrors('#form_program', event) },
            complete: () => { $('#btnSaveProgram').text('Salvar').attr('disabled', false) }
        });
    }

    function saveParticipants() {
        $.ajax({
            url: ('<?= url_to('training_programs.save_participants', 0) ?>').replace('0', programId),
            type: 'POST',
            data: $('#form_participants').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_participants');
                $('#btnSaveParticipants').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalParticipant.hide();
                tableProgram.draw();
            },
            error: event => { showErrors('#form_participants', event) },
            complete: () => { $('#btnSaveParticipants').text('Salvar').attr('disabled', false) }
        });
    }


    function deleteProgram(url, label) {
        confirmDeletion('Deseja remover o programa "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableProgram.draw() }
            });
        })
    }

</script>
<?= $this->endSection() ?>