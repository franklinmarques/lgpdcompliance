<?php
/**
 * @var array $codes
 * @var array $identificationTypes
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Gestão de Vulnerabilidades</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Mapa de controle e tratamento de vulnerabilidades</h5>
        <ul class="nav nav-tabs nav-justified mt-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold active" id="map-tab" data-bs-toggle="tab" data-bs-target="#map-tab-pane"
                        type="button" role="tab" aria-controls="map-tab-pane" aria-selected="true">
                    Mapa de vulnerabilidades
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="management-tab" data-bs-toggle="tab"
                        data-bs-target="#management-tab-pane" type="button" role="tab"
                        aria-controls="management-tab-pane" aria-selected="false">
                    Gestão das vulnerabilidades
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="treatment_plan-tab" data-bs-toggle="tab"
                        data-bs-target="#treatment_plan-tab-pane"
                        type="button" role="tab" aria-controls="treatment_plan-tab-pane" aria-selected="false">
                    Planos de tratamento a vulnerabilidades
                </button>
            </li>
        </ul>
        <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane show active" id="map-tab-pane" role="tabpanel" aria-labelledby="map-tab" tabindex="0">
                <div class="row align-items-end mt-4">
                    <div class="col-auto">
                        <button id="new_map" onclick="addMap()" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Mapa de vulnerabilidade
                        </button>
                    </div>
                    <div class="col-4">
                        <label for="search_id" class="form-label">Código da vulnerabilidade</label>
                        <?= form_dropdown('search_id', ['' => 'Todas'] + $codes, '', 'id="search_id" onchange="reloadTable()" class="form-select"'); ?>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table_map" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Título da vulnerabilidade</th>
                            <th>Ano de identificação</th>
                            <th>Data de identificação</th>
                            <th>Hora de identificação</th>
                            <th>ID da vulnerabilidade</th>
                            <th>Identificação interna ou externa</th>
                            <th>Origem da identificação</th>
                            <th>Classificação de severidade</th>
                            <th>Resposta ao risco</th>
                            <th>Plano de ação mapeado?</th>
                            <th class="text-center">Ações</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="tab-pane" id="management-tab-pane" role="tabpanel" aria-labelledby="management-tab"
                 tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_member" class="btn btn-primary" onclick="addManagement()"><i
                            class="fa fa-plus"></i> Gestão de vulnerabilidade
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_management" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Ano de identificação</th>
                            <th>Data de identificação</th>
                            <th>Hora de identificação</th>
                            <th>Responsável pela identificação</th>
                            <th>Descrição da falha ou vulnerabilidade</th>
                            <th>Correção técnica sugerida</th>
                            <th>Correção técnica aplicada</th>
                            <th>Responsável técnico pela correção</th>
                            <th>Data da correção aplicada</th>
                            <th class="text-center">Ações</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="tab-pane" id="treatment_plan-tab-pane" role="tabpanel" aria-labelledby="treatment_plan-tab"
                 tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_member" class="btn btn-primary" onclick="addTreatment()"><i
                            class="fa fa-plus"></i> Plano de tratamento de vulnerabilidade
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_treatment" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Ano de identificação</th>
                            <th>Data de identificação</th>
                            <th>Hora de identificação</th>
                            <th>Tipo de identificação</th>
                            <th>Origem da identificação</th>
                            <th>Classificação de severidade</th>
                            <th>Título da vulnerabilidade</th>
                            <th>Resposta ao risco</th>
                            <th>Plano de ação</th>
                            <th>Data da execução</th>
                            <th>Relatório do plano</th>
                            <th class="text-center">Ações</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_map" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar mapa de vulnerabilidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_map" class="row">
                    <div class="col-12 col-md-8 mb-3">
                        <label for="title_vulnerability" class="form-label">Título da vulnerabilidade <i
                                class="text-danger">*</i></label>
                        <input name="titulo" id="title_vulnerability" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="datetime_identification" class="form-label">Data/hora <i
                                class="text-danger">*</i></label>
                        <input id="datetime_identification" name="data_hora_identificacao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <label for="id" class="form-label">ID da vulnerabilidade</label>
                        <input name="id" id="id" class="form-control" value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="identification_type" class="form-label">Tipo de identificação</label>
                        <?= form_dropdown('tipo_identificacao', ['' => 'selecione...'] + $identificationTypes, '', 'id="identification_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="identification_origin" class="form-label">Origem da identificação</label>
                        <input name="origem_identificacao" id="identification_origin" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="severity_rating" class="form-label">Classificação de severidade</label>
                        <input name="classificacao_severidade" id="severity_rating" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="risk_response" class="form-label">Resposta ao risco</label>
                        <textarea name="resposta_ao_risco" id="risk_response" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input name="plano_acao_mapeado" class="form-check-input" type="checkbox" value="1"
                                   id="action_plan_mapped">
                            <label class="form-check-label" for="action_plan_mapped">
                                Plano de ação mapeado
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveMap" onclick="saveMap()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_management" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar gestão de vulnerabilidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_management" class="row">
                    <div class="col-12 col-md-3 mb-3">
                        <label for="year_of_identification" class="form-label">Ano da identificação <i
                                class="text-danger">*</i></label>
                        <input name="ano_identificacao" id="year_of_identification" class="form-control text-right"
                               value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="datetime_dealings" class="form-label">Data/hora tratativa <i
                                class="text-danger">*</i></label>
                        <input id="datetime_dealings" name="data_hora_tratativa" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="responsible_for_identification" class="form-label">Responsável pela
                            identificação</label>
                        <textarea id="responsible_for_identification" name="responssavel_identificacao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description_of_the_flaw_or_vulnerability" class="form-label">Descrição da falha ou
                            vulnerabilidade</label>
                        <textarea id="description_of_the_flaw_or_vulnerability" name="descricao_falha_vulnerabilidade"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="suggested_technical_fix" class="form-label">Correção técnica sugerida</label>
                        <textarea id="suggested_technical_fix" name="correcao_tecnica_sugerida"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="applied_technical_correction" class="form-label">Correção técnica aplicada</label>
                        <textarea id="applied_technical_correction" name="correcao_tecnica_aplicada"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <label for="responsible_for_correction" class="form-label">Responsável técnico pela
                            correção</label>
                        <input id="responsible_for_correction" name="responsavel_correcao" class="form-control"
                               value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="date_of_correction_applied" class="form-label">Data da correção apliacada</label>
                        <input id="date_of_correction_applied" name="data_correcao_aplicada" type="text"
                               class="form-control flatpickr_date text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveManagement" onclick="saveManagement()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_treatment" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar plano de tratamento de vulnerabilidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_treatment" class="row">
                    <div class="col-12 col-md-8 mb-3">
                        <label for="title_vulnerability" class="form-label">Título da vulnerabilidade <i
                                class="text-danger">*</i></label>
                        <input id="title_vulnerability" name="titulo_vulnerabilidade" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="plan_datetime_identification" class="form-label">Data/hora identificação<i
                                class="text-danger">*</i></label>
                        <input id="plan_datetime_identification" name="data_hora_identificacao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="identification_type" class="form-label">Tipo de identificação</label>
                        <?= form_dropdown('tipo_identificacao', ['' => 'selecione...'] + $identificationTypes, '', 'id="identification_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <label for="origin" class="form-label">Origem da identificação</label>
                        <input id="origin" name="origem" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <label for="severity_rating" class="form-label">Classificação de severidade</label>
                        <input name="classificacao_severidade" id="severity_rating" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="execution_date" class="form-label">Data de execução</label>
                        <input id="execution_date" name="data_execucao" type="text"
                               class="form-control flatpickr_date text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="risk_response" class="form-label">Resposta ao risco</label>
                        <textarea name="resposta_ao_risco" id="risk_response" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="action_plan" class="form-label">plano de ação</label>
                        <textarea id="action_plan" name="plano_acao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="vulnerability_plan_report" class="form-label">Relatório do plano de
                            vulnerabilidade</label>
                        <textarea id="vulnerability_plan_report" name="relatório_plano_vulnerabilidade"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveTreatment" onclick="saveTreatment()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let mapId = '';
    let managementId = '';
    let treatmentId = '';

    const calendars_datetime = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
        static: true,
    });

    const calendars_date = flatpickr('.flatpickr_date', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    Inputmask('9999').mask(document.getElementById('year_of_identification'));

    const modalMap = new bootstrap.Modal(document.getElementById('modal_map'));
    const modalManagement = new bootstrap.Modal(document.getElementById('modal_management'));
    const modalTreatment = new bootstrap.Modal(document.getElementById('modal_treatment'));

    const tableMap = new DataTable('#table_map', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        scrollX: true,
        ajax: {
            url: '<?= url_to('vulnerabilities.list_map') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [1, 5]
            },
            {
                width: '40%',
                targets: [2]
            },
            {
                className: 'text-center',
                targets: [1, 2, 3]
            },
            {
                className: 'text-right',
                targets: [4]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    const tableManagement = new DataTable('#table_management', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        scrollX: true,
        ajax: {
            url: '<?= url_to('vulnerabilities.list_management') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [1, 5]
            },
            {
                width: '40%',
                targets: [2]
            },
            {
                className: 'text-center',
                targets: [0, 1, 2, 8]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    const tableTreatment = new DataTable('#table_treatment', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        scrollX: true,
        ajax: {
            url: '<?= url_to('vulnerabilities.list_treatment') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [1, 5]
            },
            {
                width: '40%',
                targets: [2]
            },
            {
                className: 'text-center',
                targets: [0, 1, 2, 3, 9]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function reloadTable() {
        tableMap.draw();
        tableManagement.draw();
        tableTreatment.draw();
    }

    function addMap() {
        save_method = 'add';
        $('#form_map')[0].reset();
        $('#form_map').find('input, select, textarea').removeClass('is-invalid');
        $('#form_map').find('div.invalid-feedback').html('');
        $('#form_map.form-group').removeClass('has-error');
        $('#form_map .help-block').empty();
        $('#modal_map .modal-title').text('Adicionar mapa de vulnerabilidade');
        mapId = '';
        modalMap.show();
    }

    function addManagement() {
        save_method = 'add';
        $('#form_management')[0].reset();
        $('#form_management').find('input, select, textarea').removeClass('is-invalid');
        $('#form_management').find('div.invalid-feedback').html('');
        $('#form_management.form-group').removeClass('has-error');
        $('#form_management .help-block').empty();
        $('#modal_management .modal-title').text('Adicionar gestão de vulnerabilidade');
        managementId = '';
        modalManagement.show();
    }

    function addTreatment() {
        save_method = 'add';
        $('#form_treatment')[0].reset();
        $('#form_treatment').find('input, select, textarea').removeClass('is-invalid');
        $('#form_treatment').find('div.invalid-feedback').html('');
        $('#form_treatment.form-group').removeClass('has-error');
        $('#form_treatment .help-block').empty();
        $('#modal_treatment .modal-title').text('Adicionar plano de tratamento de vulnerabilidade');
        treatmentId = '';
        modalTreatment.show();
    }

    function editMap(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_map')[0].reset();
                $('#form_map').find('input, select, textarea').removeClass('is-invalid');
                $('#form_map').find('div.invalid-feedback').html('');
                $('#form_map.form-group').removeClass('has-error');
                $('#form_map .help-block').empty();
            },
            success: function (json) {
                mapId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_map [name="' + key + '"]').prop('id');
                        const calendar = calendars_datetime.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else if ($('#form_map [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_map [name="' + key + '"]').val(value);
                    } else {
                        $('#form_map [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_map .modal-title').text('Editar mapa de vulnerabilidade');
                modalMap.show();
            }
        });
    }

    function editManagement(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_management')[0].reset();
                $('#form_management').find('input, select, textarea').removeClass('is-invalid');
                $('#form_management').find('div.invalid-feedback').html('');
                $('#form_management.form-group').removeClass('has-error');
                $('#form_management .help-block').empty();
            },
            success: function (json) {
                managementId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_management [name="' + key + '"]').prop('id');
                        const calendar = calendars_datetime.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                        const date = calendars_date.find((e) => e.input.id === id);
                        if (date !== undefined) {
                            date.setDate(value.date);
                        }
                    } else if ($('#form_management [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_management [name="' + key + '"]').val(value);
                    } else {
                        $('#form_management [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_management .modal-title').text('Editar gestão de vulnerabilidade');
                modalManagement.show();
            }
        });
    }

    function editTreatment(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_treatment')[0].reset();
                $('#form_treatment').find('input, select, textarea').removeClass('is-invalid');
                $('#form_treatment').find('div.invalid-feedback').html('');
                $('#form_treatment.form-group').removeClass('has-error');
                $('#form_treatment .help-block').empty();
            },
            success: function (json) {
                treatmentId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_treatment [name="' + key + '"]').prop('id');
                        const calendar = calendars_datetime.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                        const date = calendars_date.find((e) => e.input.id === id);
                        if (date !== undefined) {
                            date.setDate(value.date);
                        }
                    } else {
                        $('#form_treatment [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_treatment .modal-title').text('Editar plano de tratamento de vulnerabilidade');
                modalTreatment.show();
            }
        });
    }

    function saveMap() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('vulnerabilities.create_map') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('vulnerabilities.update_map', 0) ?>').replace('0', mapId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_map').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_map');
                $('#btnSaveMap').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMap.hide();
                tableMap.draw();
            },
            error: function (event) {
                showErrors('#form_map', event);
            },
            complete: function () {
                $('#btnSaveMap').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveManagement() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('vulnerabilities.create_management') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('vulnerabilities.update_management', 0) ?>').replace('0', managementId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_management').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_management');
                $('#btnSaveManagement').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalManagement.hide();
                tableManagement.draw();
            },
            error: function (event) {
                showErrors('#form_management', event);
            },
            complete: function () {
                $('#btnSaveManagement').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveTreatment() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('vulnerabilities.create_treatment') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('vulnerabilities.update_treatment', 0) ?>').replace('0', treatmentId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_treatment').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_treatment');
                $('#btnSaveTreatment').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalTreatment.hide();
                tableTreatment.draw();
            },
            error: function (event) {
                showErrors('#form_treatment', event);
            },
            complete: function () {
                $('#btnSaveTreatment').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteMap(url, label) {
        confirmDeletion('Deseja remover o mapa de vulnerabilidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableMap.draw();
                }
            });
        })
    }

    function deleteManagement(url, label) {
        confirmDeletion('Deseja remover a gestão de vulnerabilidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableManagement.draw();
                }
            });
        })
    }

    function deleteTreatment(url, label) {
        confirmDeletion('Deseja remover o plano de tratamento de vulnerabilidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableTreatment.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
