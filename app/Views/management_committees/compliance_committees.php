<?php
/**
 * @var array $departments
 * @var array $standards
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-users"></i> Comitês de Compliance</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Comitês de Compliance</h5>
        <ul class="nav nav-tabs nav-justified mt-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold active" id="meetings-tab" data-bs-toggle="tab"
                        data-bs-target="#meetings-tab-pane" type="button" role="tab"
                        aria-controls="meetings-tab-pane" aria-selected="true">
                    Reuniões do comitê
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="reports-tab" data-bs-toggle="tab"
                        data-bs-target="#reports-tab-pane"
                        type="button" role="tab" aria-controls="reports-tab-pane" aria-selected="false">
                    Relatórios do comitê
                </button>
            </li>
        </ul>
        <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane show active" id="meetings-tab-pane" role="tabpanel"
                 aria-labelledby="meetings-tab" tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_meeting" class="btn btn-primary" onclick="addMeeting()"><i
                            class="fa fa-plus"></i> Nova norma
                    </button>
                </div>
                <table id="table_meetings" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Norma</th>
                        <th>Descritivo</th>
                        <th>Classificação</th>
                        <th>Norma legislativa</th>
                        <th>Departamento responsável</th>
                        <th class="text-center">Ações</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="reports-tab-pane" role="tabpanel" aria-labelledby="legal_base-tab"
                 tabindex="0">
                <div class="row row-cols-lg-auto g-3 align-items-center">
                    <label for="search_meeting_id" class="col-12 form-label">Norma <i class="text-danger">*</i></label>
                    <div class="col-12">
                        <?= form_dropdown('standard_id', ['' => 'Todos'] + $standards, '', 'id="search_meeting_id" onchange="tableReport.draw()" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12">
                        <button id="new_report" class="btn btn-primary" onclick="addReport()"><i
                                class="fa fa-plus"></i>
                            Novo requisito
                        </button>
                    </div>
                </div>
                <table id="table_reports" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Norma</th>
                        <th>Requisito</th>
                        <th>N&ordm; Requisito</th>
                        <th>Classificação</th>
                        <th>Controle aplicável?</th>
                        <th>Registro aplicável?</th>
                        <th>Detalhes</th>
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
<div class="modal fade" id="modal_meeting" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar norma</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_meeting" class="row">
                    <div class="col-12 mb-3">
                        <label for="standard_name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input name="nome" id="standard_name" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="standard_description" class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" id="standard_description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_id" class="form-label">Departamento responsável <i
                                class="text-danger">*</i></label>
                        <?= form_dropdown('id_departamento_responsavel', ['' => 'selecione...'] + $departments, '', 'id="department_id" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input name="classificacao_obrigatoria" class="form-check-input" type="checkbox" value="1"
                                   id="standard_mandatory_classification">
                            <label class="form-check-label" for="standard_mandatory_classification">
                                Classificação obrigatória
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="norma_legislativa" class="form-check-input" type="checkbox" value="1"
                                   id="legislative_norm">
                            <label class="form-check-label" for="legislative_norm">
                                Norma legislativa
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveMeeting" onclick="saveMeeting()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_report" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar requerimento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_report" class="row">
                    <div class="col-12 mb-3">
                        <label for="requirement_name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input name="nome" id="requirement_name" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="number" class="form-label">Número <i class="text-danger">*</i></label>
                        <input name="numero" id="number" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="standard_id" class="form-label">Norma <i class="text-danger">*</i></label>
                        <?= form_dropdown('id_norma', ['' => 'selecione...'] + $standards, '', 'id="standard_id" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="requirement_details" class="form-label">Detalhes</label>
                        <textarea name="detalhes" class="form-control" id="requirement_details"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <div class="form-check">
                            <input name="classificacao_obrigatoria" class="form-check-input" type="checkbox" value="1"
                                   id="requirement_mandatory_classification">
                            <label class="form-check-label" for="requirement_mandatory_classification">
                                Classificação obrigatória
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="controle_aplicavel" class="form-check-input" type="checkbox" value="1"
                                   id="applicable_control">
                            <label class="form-check-label" for="applicable_control">
                                Classificação controle aplicável
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="registro_aplicavel" class="form-check-input" type="checkbox" value="1"
                                   id="applicable_registration">
                            <label class="form-check-label" for="applicable_registration">
                                Classificação registro aplicável
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveReport" onclick="saveReport()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let standardId = '';
    let requirementId = '';

    const modalMeeting = new bootstrap.Modal(document.getElementById('modal_meeting'));
    const modalReport = new bootstrap.Modal(document.getElementById('modal_report'));

    const tableMeeting = new DataTable('#table_meetings', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('compliance_committees.list_meetings') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [0, 4]
            },
            {
                width: '40%',
                targets: [1]
            },
            {
                mRender: function (data) {
                    if (data === '1') {
                        data = '<i class="fa fa-check fw-bolder text-success"></i>';
                    } else if (data === '0') {
                        data = '<span class="fa fa-times fw-bolder text-danger"></span>';
                    }
                    return data;
                },
                className: 'text-center',
                targets: [2, 3]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    const tableReport = new DataTable('#table_reports', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('compliance_committees.list_reports') ?>',
            type: 'POST',
            data: function (d) {
                d.standard_id = $('#search_meeting_id').val();
                return d;
            }
        },
        columnDefs: [
            {
                width: '30%',
                targets: [0, 1]
            },
            {
                width: '40%',
                targets: [6]
            },
            {
                mRender: function (data) {
                    if (data === '1') {
                        data = '<i class="fa fa-check fw-bolder text-success"></i>';
                    } else if (data === '0') {
                        data = '<span class="fa fa-times fw-bolder text-danger"></span>';
                    }
                    return data;
                },
                className: 'text-center',
                targets: [3, 4, 5]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addMeeting() {
        save_method = 'add';
        $('#form_meeting')[0].reset();
        $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
        $('#form_meeting').find('div.invalid-feedback').html('');
        $('#form_meeting.form-group').removeClass('has-error');
        $('#form_meeting .help-block').empty();
        $('#modal_meeting .modal-title').text('Adicionar nova norma');
        standardId = '';
        modalMeeting.show();
    }

    function addReport() {
        save_method = 'add';
        $('#form_report')[0].reset();
        $('#form_report').find('input, select, textarea').removeClass('is-invalid');
        $('#form_report').find('div.invalid-feedback').html('');
        $('#form_report [name="id_norma"]').val($('#search_meeting_id').val());
        $('#form_report.form-group').removeClass('has-error');
        $('#form_report .help-block').empty();
        $('#modal_report .modal-title').text('Adicionar novo requisito');
        requirementId = '';
        modalReport.show();
    }

    function editMeeting(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_meeting')[0].reset();
                $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
                $('#form_meeting').find('div.invalid-feedback').html('');
                $('#form_meeting.form-group').removeClass('has-error');
                $('#form_meeting .help-block').empty();
            },
            success: function (json) {
                standardId = json.id;
                $.each(json, function (key, value) {
                    if ($('#form_meeting [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_meeting [name="' + key + '"]').val(value);
                    } else {
                        $('#form_meeting [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_meeting .modal-title').text('Editar norma');
                modalMeeting.show();
            }
        });
    }

    function editReport(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_report')[0].reset();
                $('#form_report').find('input, select, textarea').removeClass('is-invalid');
                $('#form_report').find('div.invalid-feedback').html('');
                $('#form_report.form-group').removeClass('has-error');
                $('#form_report .help-block').empty();
            },
            success: function (json) {
                requirementId = json.id;
                $.each(json, function (key, value) {
                    if ($('#form_report [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_report [name="' + key + '"]').val(value);
                    } else {
                        $('#form_report [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_report .modal-title').text('Editar requisito');
                modalReport.show();
            }
        });
    }

    function saveMeeting() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('compliance_committees.create_meeting') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('compliance_committees.update_meeting', 0) ?>').replace('0', standardId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_meeting').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
                $('#form_meeting').find('div.invalid-feedback').html('');
                $('#btnSaveMeeting').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMeeting.hide();
                tableMeeting.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_meeting').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_meeting').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveMeeting').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveReport() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('compliance_committees.create_report') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('compliance_committees.update_report', 0) ?>').replace('0', requirementId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_report').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_report').find('input, select, textarea').removeClass('is-invalid');
                $('#form_report').find('div.invalid-feedback').html('');
                $('#btnSaveReport').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalReport.hide();
                tableReport.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_report').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_report').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveReport').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteMeeting(url, label) {
        confirmDeletion('Deseja remover a norma "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableMeeting.draw();
                }
            });
        })
    }

    function deleteReport(url, label) {
        confirmDeletion('Deseja remover o requisito "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableReport.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
