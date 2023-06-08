<?php
/**
 * @var array $types
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Programas de Sensibilização e Capacitação</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end my-3">
            <div class="col-auto">
                <button id="new_program" onclick="addProgram()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Programa
                </button>
            </div>
            <div class="col-4">
                <label for="search_sector_id" class="form-label">Selecionar departamento/área/setor</label>
                <select id="search_sector_id" name="id_setor" class="form-select" onchange="tableProgram.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-auto">
                <button id="print_program" class="btn btn-primary">
                    <i class="fa fa-print"></i> Imprimir
                </button>
            </div>
        </div>
        <table id="table_program" class="table table-sm mt-5 w-100">
            <thead>
            <tr>
                <th scope="col">Nome do programa</th>
                <th scope="col">Tipo</th>
                <th scope="col">Data de realização</th>
                <th scope="col">Objetivo</th>
                <th scope="col">Departamento/área/<br>setor particinante</th>
                <th scope="col" class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_program" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Novo programa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_program" class="row">
                    <input type="hidden" name="_method" value="">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="name" class="form-label">Nome do programa <i class="text-danger">*</i></label>
                        <input id="name" name="nome" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="type" class="form-label">Tipo <i class="text-danger">*</i></label>
                        <?= form_dropdown('tipo', $types, '', 'id="type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="completion_date" class="form-label">Data de realização</label>
                        <input id="completion_date" name="data_realizacao" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="goal" class="form-label">Objetivo</label>
                        <textarea id="goal" name="objetivo" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="unit_id" class="form-label">Unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select structure"
                                onchange="filterStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="department_id" class="form-label">Departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select structure"
                                onchange="filterStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="area_id" class="form-label">Área</label>
                        <select id="area_id" name="id_area" class="form-select structure" onchange="filterStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select id="sector_id" name="id_setor" class="form-select structure">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="program_file" class="form-label">Programa (arquivo .pdf)</label>
                        <input id="program_file" name="arquivo_programa" type="file" accept="application/pdf"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="participants_file" class="form-label">Participantes (arquivo .pdf) Lista de
                            presenca)</label>
                        <input id="participants_file" name="arquivo_participantes" type="file" accept="application/pdf"
                               class="form-control">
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

<div class="modal fade" id="modal_program_file" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Conteudo Programático do Treinamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_program_file" class="row">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_participants_file" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Lista de Participantes do Programa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_participants_file" class="row">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let programId = '';

    const modalProgram = new bootstrap.Modal(document.getElementById('modal_program'));
    const modalProgramFile = new bootstrap.Modal(document.getElementById('modal_program_file'));
    const modalParticipantsFile = new bootstrap.Modal(document.getElementById('modal_participants_file'));

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    const tableProgram = new DataTable('#table_program', {
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('training_programs.list') ?>',
            type: 'POST',
            data: d => {
                d.sector_id = $('#search_sector_id').val();
                return d;
            },
            dataSrc: json => {
                $('#search_sector_id').html($(json.sectors).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '33%',
                targets: [0, 1, 3]
            },
            {
                className: 'text-center',
                targets: [1, 2]
            },
            {
                className: 'text-center text-nowrap',
                width: '1%',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addProgram() {
        $.ajax({
            url: '<?= url_to('training_programs.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_program')[0].reset();
                clearErrors('#form_program');
                $('#form_program.form-group').removeClass('has-error');
                $('#form_program .help-block').empty();
            },
            success: json => {
                programId = '';
                $('#unit_id').html($(json.id_unidade).html());
                $('#modal_program .modal-title').text('Novo programa');
                modalProgram.show();
            }
        });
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
                    if (key === 'dropdowns') {
                        $.each(value, (field, dropdown) => {
                            $('#form_program [name="' + field + '"]').html($(dropdown).html());
                        });
                    } else if (value !== null && typeof value === 'object') {
                        calendar.setDate(new Date(value.date));
                    } else {
                        $('#form_program [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_program .modal-title').text('Edição de programa');
                modalProgram.show();
            }
        });
    }

    function filterStructures() {
        $.ajax({
            url: '<?= url_to('training_programs.filter_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                unit_id: $('#unit_id').val(),
                department_id: $('#department_id').val(),
                area_id: $('#area_id').val(),
                sector_id: $('#sector_id').val()
            },
            beforeSend: () => {
                $('#unit_id, #department_id, #area_id, #sector_id').prop('disabled', true);
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_program [name="' + key + '"]').html($(value).html());
                });
            },
            complete: () => {
                $('#unit_id, #department_id, #area_id, #sector_id').prop('disabled', false);
            }
        });
    }

    function showProgramFile(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                $('#form_program_file')[0].reset();
            },
            success: json => {
                $('#form_program_file').html(json.pdf);
                modalProgramFile.show();
            }
        });
    }

    function showParticipantsFile(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                $('#form_participants_file')[0].reset();
            },
            success: json => {
                $('#form_participants_file').html(json.pdf);
                modalParticipantsFile.show();
            }
        });
    }

    function saveProgram() {
        let url;
        if (save_method === 'add') {
            url = '<?= url_to('training_programs.create') ?>'
            $('#form_program [name="_method"]').val('POST');
        } else {
            url = ('<?= url_to('training_programs.update', 0) ?>').replace('0', programId);
            $('#form_program [name="_method"]').val('PUT');
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: new FormData($('#form_program')[0]),
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: () => {
                clearErrors('#form_program');
                $('#btnSaveProgram').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalProgram.hide();
                tableProgram.draw();
            },
            error: event => {
                showErrors('#form_program', event);
            },
            complete: () => {
                $('#btnSaveProgram').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteProgram(url, label) {
        confirmDeletion('Deseja remover o programa "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableProgram.draw();
                }
            });
        })
    }
</script>
<?= $this->endSection() ?>
