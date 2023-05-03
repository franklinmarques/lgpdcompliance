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
        <div class="row align-items-center my-4">
            <div class="col-auto">
                <button id="new_map" onclick="addMap()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Mapa de ameaça
                </button>
            </div>
            <div class="col">
                <label class="control-label">Exibir: </label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_standard_description" type="checkbox" value="4">
                    <label class="form-check-label" for="search_standard_description">Ref. gestão de ameaça?</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_standard_mandatory_classification" type="checkbox" value="5">
                    <label class="form-check-label" for="search_standard_mandatory_classification">Aplicada gestão de ameaças?</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_legislative_norm" type="checkbox" value="6">
                    <label class="form-check-label" for="search_legislative_norm">Tipo de ameaça</label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_map" class="table table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th>Identificação da ameaça</th>
                    <th>Área</th>
                    <th>Responsável pelo risco</th>
                    <th>Severidade da ameaça</th>
                    <th>Ref. gestão de ameaças</th>
                    <th>Aplicada gestão de ameaças?</th>
                    <th>Tipo da ameaça</th>
                    <th class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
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
                        <label for="map_responsible_for_threat" class="form-label">Responsável pela ameaça</label>
                        <input id="map_responsible_for_threat" name="responsavel_ameaca" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="severity_degree" class="form-label">Severidade da ameaça</label>
                        <?= form_dropdown('grau_severidade', ['' => 'selecione...'] + $severityDegrees, '', 'id="severity_degree" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="threat_management_reference" class="form-label">Ref. gestão de ameaças</label>
                        <textarea id="threat_management_reference" name="referencia_gestao_ameacas"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input id="applied_threat_management" name="gestao_ameacas_aplicada" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="applied_threat_management" class="form-check-label">
                                Gestão de ameaça aplicada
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
                    <input type="hidden" name="id_ameaca">
                    <div class="col-12 mb-3">
                        <label for="threat_factor" class="form-label">Fator de ameaça <i class="text-danger">*</i></label>
                        <textarea id="threat_factor" name="fator_ameaca" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="controls" class="form-label">Controles</label>
                        <textarea id="controls" name="controles" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="threat_response" class="form-label">Resposta à ameaça</label>
                        <?= form_dropdown('resposta_ameaca', ['' => 'selecione...'] + $riskResponses, '', 'id="threat_response" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnDeleteManagement" onclick="deleteManagement()">
                    Limpar
                </button>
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
                    <input type="hidden" name="id_ameaca">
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
                <button type="button" class="btn btn-danger" id="btnDeleteTreatment" onclick="deleteTreatment()">Limpar
                </button>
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
    let threatId = '';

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
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        scrollX: true,
        lengthChange: false,
        ajax: {
            url: '<?= url_to('threats.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '25%',
                targets: [0, 1, 2, 4]
            },
            {
                visible: false,
                targets: [4, 5, 6]
            },
            {
                className: 'text-center',
                targets: [5]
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
        tableMap.column(this.value).visible(this.checked);
    });

    function addMap() {
        save_method = 'add';
        $('#form_map')[0].reset();
        $('#form_map').find('input, select, textarea').removeClass('is-invalid');
        $('#form_map').find('div.invalid-feedback').html('');
        $('#form_map.form-group').removeClass('has-error');
        $('#form_map .help-block').empty();
        $('#modal_map .modal-title').text('Adicionar mapa de ameaça');
        threatId = '';
        modalMap.show();
    }

    function editMap(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_map')[0].reset();
                $('#form_map').find('input, select, textarea').removeClass('is-invalid');
                $('#form_map').find('div.invalid-feedback').html('');
                $('#form_map.form-group').removeClass('has-error');
                $('#form_map .help-block').empty();
            },
            success: json => {
                threatId = json.id;
                $.each(json, (key, value) => {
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
            beforeSend: () => {
                save_method = 'update';
                $('#form_management')[0].reset();
                $('#form_management').find('input, select, textarea').removeClass('is-invalid');
                $('#form_management').find('div.invalid-feedback').html('');
                $('#form_management.form-group').removeClass('has-error');
                $('#form_management .help-block').empty();
            },
            success: json => {
                threatId = json.id_ameaca;
                $.each(json, (key, value) => {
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
            beforeSend: () => {
                save_method = 'update';
                $('#form_treatment')[0].reset();
                $('#form_treatment').find('input, select, textarea').removeClass('is-invalid');
                $('#form_treatment').find('div.invalid-feedback').html('');
                $('#form_treatment.form-group').removeClass('has-error');
                $('#form_treatment .help-block').empty();
            },
            success: json => {
                threatId = json.id_ameaca;
                $.each(json, (key, value) => {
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
            url = '<?= url_to('threats.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('threats.update', 0) ?>').replace('0', threatId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_map').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_map');
                $('#btnSaveMap').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalMap.hide();
                tableMap.draw();
            },
            error: event => {
                showErrors('#form_map', event);
            },
            complete: () => {
                $('#btnSaveMap').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveManagement() {
        $.ajax({
            url: '<?= url_to('threats.save_management') ?>',
            type: 'POST',
            data: $('#form_management').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_management');
                $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', true);
                $('#btnSaveManagement').text('Salvando...');
            },
            success: () => {
                modalManagement.hide();
            },
            error: event => {
                showErrors('#form_management', event);
            },
            complete: () => {
                $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', false);
                $('#btnSaveManagement').text('Salvar');
            }
        });
    }

    function saveTreatment() {
        $.ajax({
            url: '<?= url_to('threats.save_treatment') ?>',
            type: 'POST',
            data: $('#form_treatment').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_treatment');
                $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', true);
                $('#btnSaveTreatment').text('Salvando...');
            },
            success: () => {
                modalTreatment.hide();
            },
            error: event => {
                showErrors('#form_treatment', event);
            },
            complete: () => {
                $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', false);
                $('#btnSaveTreatment').text('Salvar');
            }
        });
    }

    function deleteMap(url, label) {
        confirmDeletion('Deseja remover o mapa de ameaça de ID "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableMap.draw();
                }
            });
        })
    }

    function deleteManagement() {
        confirmDeletion('Deseja remover a gestão de ameaça de ID "' + threatId + '"?', () => {
            $.ajax({
                url: ('<?= url_to('threats.delete_management', 0) ?>').replace('0', threatId),
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_management');
                    $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', true);
                    $('#btnDeleteManagement').text('Limpando...');
                },
                success: () => {
                    modalManagement.hide();
                },
                complete: () => {
                    $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', false);
                    $('#btnDeleteManagement').text('Limpar');
                }
            });
        })
    }

    function deleteTreatment() {
        confirmDeletion('Deseja remover o plano de tratamento de ameaça de ID "' + threatId + '"?', () => {
            $.ajax({
                url: ('<?= url_to('threats.delete_treatment', 0) ?>').replace('0', threatId),
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_treatment');
                    $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', true);
                    $('#btnDeleteTreatment').text('Limpando...');
                },
                success: () => {
                    modalTreatment.hide();
                },
                complete: () => {
                    $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', false);
                    $('#btnDeleteTreatment').text('Limpar');
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
