<?php
/**
 * @var array $titles
 * @var array $severityDegrees
 * @var array $riskResponses
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Gestão de Ameaças</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Mapa de controle e tratamento de ameaças</h5>
        <ul class="nav nav-tabs nav-justified mt-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold active" id="map-tab" data-bs-toggle="tab" data-bs-target="#map-tab-pane"
                        type="button" role="tab" aria-controls="map-tab-pane" aria-selected="true">
                    Mapa de ameaças
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="management-tab" data-bs-toggle="tab"
                        data-bs-target="#management-tab-pane" type="button" role="tab"
                        aria-controls="management-tab-pane" aria-selected="false">
                    Gestão das ameaças
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="treatment_plan-tab" data-bs-toggle="tab"
                        data-bs-target="#treatment_plan-tab-pane"
                        type="button" role="tab" aria-controls="treatment_plan-tab-pane" aria-selected="false">
                    Planos de tratamento a ameaças
                </button>
            </li>
        </ul>
        <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane show active" id="map-tab-pane" role="tabpanel" aria-labelledby="map-tab" tabindex="0">
                <div class="row align-items-end mt-4">
                    <div class="col-auto">
                        <button id="new_map" onclick="addMap()" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Mapa de ameaça
                        </button>
                    </div>
                    <div class="col-4">
                        <label for="search_id" class="form-label">Título da ameaça</label>
                        <?= form_dropdown('search_id', ['' => 'Todas'] + $titles, '', 'id="search_id" onchange="reloadTable()" class="form-select"'); ?>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table_map" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>ID da ameaça</th>
                            <th>Identificação da ameaça</th>
                            <th>Área</th>
                            <th>Responsável pelo risco</th>
                            <th>Severidade da ameaça</th>
                            <th>Ref. gestão de riscos</th>
                            <th>Aplicada gestão de riscos?</th>
                            <th>Tipo da ameaça</th>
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
                            class="fa fa-plus"></i> Gestão de ameaça
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_management" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Fator de risco</th>
                            <th>Resposta ao risco</th>
                            <th>Controles</th>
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
                            class="fa fa-plus"></i> Plano de tratamento de ameaça
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="table_treatment" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Ações</th>
                            <th>Necessita de investimento?</th>
                            <th>Valor solicitado/orçado</th>
                            <th>Valor aprovado</th>
                            <th>Detalhamento dos investimentos necessários</th>
                            <th>Responsável pela ação</th>
                            <th>Prazo da ação</th>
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
                <h4 class="modal-title w-100">Adicionar mapa de ameaça</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_map" class="row">
                    <div class="col-12 mb-3">
                        <label for="map_name" class="form-label">Identificação <i class="text-danger">*</i></label>
                        <input id="map_name" name="nome" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="map_threat_type" class="form-label">Tipo de ameaça</label>
                        <input id="map_threat_type" name="tipo" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="map_area" class="form-label">Área</label>
                        <input id="map_area" name="area" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <label for="map_responsible_for_risk" class="form-label">Responsável pelo risco</label>
                        <input id="map_responsible_for_risk" name="responsavel_risco" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="severity_degree" class="form-label">Severidade da ameaça</label>
                        <?= form_dropdown('grau_severidade', ['' => 'selecione...'] + $severityDegrees, '', 'id="severity_degree" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="risk_management_reference" class="form-label">Ref. gestão de riscos</label>
                        <textarea id="risk_management_reference" name="referencia_gestao_riscos"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input id="applied_risk_management" name="gestao_riscos_aplicada" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="applied_risk_management" class="form-check-label">
                                Gestão de risco aplicada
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar gestão de ameaça</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_management" class="row">
                    <div class="col-12 mb-3">
                        <label for="risk_factor" class="form-label">Fator de risco <i class="text-danger">*</i></label>
                        <textarea id="risk_factor" name="fator_risco" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="controls" class="form-label">Controles</label>
                        <textarea id="controls" name="controles" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="risk_response" class="form-label">Resposta ao risco</label>
                        <?= form_dropdown('resposta_risco', ['' => 'selecione...'] + $riskResponses, '', 'id="risk_response" class="form-select"') ?>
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
                <h4 class="modal-title w-100">Adicionar plano de tratamento de ameaça</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_treatment" class="row">
                    <div class="col-12 mb-3">
                        <label for="treatment_actions" class="form-label">Ações</label>
                        <textarea id="treatment_actions" name="acoes" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="requested_value" class="form-label">Valor solicitado/orçado</label>
                        <div class="input-group">
                            <span class="input-group-text" id="requested_value_addon">R$</span>
                            <input id="requested_value" name="valor_solicitado" class="form-control currency"
                                   aria-describedby="requested_value_addon">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="approved_value" class="form-label">Valor aprovado</label>
                        <div class="input-group">
                            <span class="input-group-text" id="approved_value_addon">R$</span>
                            <input id="approved_value" name="valor_aprovado" class="form-control currency"
                                   aria-describedby="approved_value_addon">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="action_deadline_date" class="form-label">Data do prazo da ação</label>
                        <input id="action_deadline_date" name="data_prazo_acao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="detailing_investments_required" class="form-label">Detalhamento dos investimentos
                            necessários</label>
                        <textarea id="detailing_investments_required" name="detalhamento_investimentos_necessarios"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="treatment_responsible_for_action" class="form-label">Responsável pela ação</label>
                        <input id="treatment_responsible_for_action" name="responsavel_acao" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input id="need_investment" name="necessita_investimento" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="need_investment" class="form-check-label">
                                Necessita de investimento
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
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

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    Inputmask({
        mask: '999.999.999,99',
        numericInput: true,
        rightAlign: true,
        removeMaskOnSubmit: true,
    }).mask(document.getElementsByClassName('currency'));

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
            url: '<?= url_to('threats.list_map') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '25%',
                targets: [1, 2, 3, 5]
            },
            {
                className: 'text-center',
                targets: [6]
            },
            {
                className: 'text-right',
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
            url: '<?= url_to('threats.list_management') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '50%',
                targets: [0, 2]
            },
            {
                className: 'text-center',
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
            url: '<?= url_to('threats.list_treatment') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '30%',
                targets: [0, 5]
            },
            {
                className: 'text-right',
                targets: [2, 3]
            },
            {
                width: '40%',
                targets: [4]
            },
            {
                className: 'text-center',
                targets: [1, 6]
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
        $('#modal_map .modal-title').text('Adicionar mapa de ameaça');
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
        $('#modal_management .modal-title').text('Adicionar gestão de ameaça');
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
        $('#modal_treatment .modal-title').text('Adicionar plano de tratamento de ameaça');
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
                    if ($('#form_map [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_map [name="' + key + '"]').val(value);
                    } else {
                        $('#form_map [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_map .modal-title').text('Editar mapa de ameaça');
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
                    if ($('#form_management [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_management [name="' + key + '"]').val(value);
                    } else {
                        $('#form_management [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_management .modal-title').text('Editar gestão de ameaça');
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
                        calendar.setDate(new Date(value.date));
                    } else if ($('#form_treatment [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_treatment [name="' + key + '"]').val(value);
                    } else {
                        $('#form_treatment [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_treatment .modal-title').text('Editar plano de tratamento de ameaça');
                modalTreatment.show();
            }
        });
    }

    function saveMap() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('threats.create_map') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('threats.update_map', 0) ?>').replace('0', mapId);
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
            url = '<?= url_to('threats.create_management') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('threats.update_management', 0) ?>').replace('0', managementId);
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
            url = '<?= url_to('threats.create_treatment') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('threats.update_treatment', 0) ?>').replace('0', treatmentId);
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
        confirmDeletion('Deseja remover o mapa de ameaça "' + label + '"?', () => {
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
        confirmDeletion('Deseja remover a gestão de ameaça "' + label + '"?', () => {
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
        confirmDeletion('Deseja remover o plano de tratamento de ameaça "' + label + '"?', () => {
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
