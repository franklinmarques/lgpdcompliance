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
        <div class="tab-content my-4" id="myTabContent">
            <div class="row align-items-end">
                <div class="col-auto">
                    <button id="new_map" onclick="addMap()" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Mapa de vulnerabilidade
                    </button>
                </div>
                <div class="col-4">
                    <label for="search_vulnerability_id" class="form-label">Selecionar vulnerabilidade</label>
                    <select id="search_vulnerability_id" name="vulnerability_id" class="form-select" onchange="tableMap.draw()">
                        <option value="">Todas</option>
                    </select>
                </div>
            </div>
            <div class="row my-4">
                <div class="col-auto">
                    <label class="control-label">Exibir: </label>
                </div>
                <div class="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_year_identification" type="checkbox" value="1">
                        <label class="form-check-label" for="search_year_identification">Ano da identificação</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_date_identification" type="checkbox" value="2">
                        <label class="form-check-label" for="search_date_identification">Data da identificação</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_hour_identification" type="checkbox" value="3">
                        <label class="form-check-label" for="search_hour_identification">Hora da identificação</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_type_identification" type="checkbox" value="4">
                        <label class="form-check-label" for="search_type_identification">Tipo da identificação</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_origin_identification" type="checkbox" value="6">
                        <label class="form-check-label" for="search_origin_identification">Origem da identificação</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input toggle-vis" id="search_severrity_classification" type="checkbox" value="7">
                        <label class="form-check-label" for="search_severrity_classification">Classificação de severidade</label>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table_map" class="table table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Título da vulnerabilidade</th>
                        <th>Ano de identificação</th>
                        <th>Data de identificação</th>
                        <th>Hora de identificação</th>
                        <th>ID da vulnerabilidade</th>
                        <th>Identificação<br>interna ou externa</th>
                        <th>Origem da identificação</th>
                        <th>Classificação de severidade</th>
                        <th>Resposta ao risco</th>
                        <th>Plano de ação mapeado?</th>
                        <th class="text-center">Ações junto à vulnerabilidade</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_map" tabindex="-1">
    <div class="modal-dialog modal-xl">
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
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar gestão de vulnerabilidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_management" class="row">
                    <input type="hidden" name="id_vulnerabilidade">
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
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="responsible_for_identification" class="form-label">Responsável pela
                            identificação</label>
                        <textarea id="responsible_for_identification" name="responsavel_identificacao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="description_of_the_flaw_or_vulnerability" class="form-label">Descrição da falha ou
                            vulnerabilidade</label>
                        <textarea id="description_of_the_flaw_or_vulnerability" name="descricao_falha_vulnerabilidade"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="suggested_technical_fix" class="form-label">Correção técnica sugerida</label>
                        <textarea id="suggested_technical_fix" name="correcao_tecnica_sugerida"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="applied_technical_correction" class="form-label">Correção técnica aplicada</label>
                        <textarea id="applied_technical_correction" name="correcao_tecnica_aplicada"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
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
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar plano de tratamento de vulnerabilidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_treatment" class="row">
                    <input type="hidden" name="id_vulnerabilidade">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="title_vulnerability" class="form-label">Título da vulnerabilidade <i
                                class="text-danger">*</i></label>
                        <input id="title_vulnerability" name="titulo_vulnerabilidade" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="plan_datetime_identification" class="form-label">Data/hora identificação<i
                                class="text-danger">*</i></label>
                        <input id="plan_datetime_identification" name="data_hora_identificacao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 col-md-auto mb-3">
                        <label for="identification_type" class="form-label">Tipo de identificação</label>
                        <?= form_dropdown('tipo_identificacao', ['' => 'selecione...'] + $identificationTypes, '', 'id="identification_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="origin" class="form-label">Origem da identificação</label>
                        <input id="origin" name="origem" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="severity_rating" class="form-label">Classificação de severidade</label>
                        <input name="classificacao_severidade" id="severity_rating" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="risk_response" class="form-label">Resposta ao risco</label>
                        <textarea name="resposta_ao_risco" id="risk_response" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="action_plan" class="form-label">plano de ação</label>
                        <textarea id="action_plan" name="plano_acao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="vulnerability_plan_report" class="form-label">Relatório do plano de
                            vulnerabilidade</label>
                        <textarea id="vulnerability_plan_report" name="relatório_plano_vulnerabilidade"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="execution_date" class="form-label">Data de execução</label>
                        <input id="execution_date" name="data_execucao" type="text"
                               class="form-control flatpickr_date text-center">
                        <div class="invalid-feedback"></div>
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
    let vulnerabilityId = '';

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
        info: false,
        lengthChange: false,
        iDisplayLength: -1,
        processing: true,
        serverSide: true,
        order: [],
        scrollX: true,
        ajax: {
            url: '<?= url_to('vulnerabilities.list') ?>',
            type: 'POST',
            data: d => {
                d.vulnerability_id = $('#search_vulnerability_id').val();
                return d;
            },
            dataSrc: json => {
                $('#search_vulnerability_id').html($(json.vulnerabilities).html());
                return json.data;
            }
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
                visible: false,
                targets: [1, 2, 3, 4, 6, 7]
            },
            {
                className: 'text-center',
                targets: [1, 2, 3, 5, 9]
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
        $('#modal_map .modal-title').text('Adicionar mapa de vulnerabilidade');
        vulnerabilityId = '';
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
                vulnerabilityId = json.id;
                $.each(json, (key, value) => {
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
            beforeSend: () => {
                save_method = 'update';
                $('#form_management')[0].reset();
                $('#form_management').find('input, select, textarea').removeClass('is-invalid');
                $('#form_management').find('div.invalid-feedback').html('');
                $('#form_management.form-group').removeClass('has-error');
                $('#form_management .help-block').empty();
            },
            success: json => {
                vulnerabilityId = json.id_vulnerabilidade;
                $.each(json, (key, value) => {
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
            beforeSend: () => {
                save_method = 'update';
                $('#form_treatment')[0].reset();
                $('#form_treatment').find('input, select, textarea').removeClass('is-invalid');
                $('#form_treatment').find('div.invalid-feedback').html('');
                $('#form_treatment.form-group').removeClass('has-error');
                $('#form_treatment .help-block').empty();
            },
            success: json => {
                vulnerabilityId = json.id_vulnerabilidade;
                $.each(json, (key, value) => {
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
            url = '<?= url_to('vulnerabilities.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('vulnerabilities.update', 0) ?>').replace('0', vulnerabilityId);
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
            error: event => { showErrors('#form_map', event) },
            complete: () => { $('#btnSaveMap').text('Salvar').attr('disabled', false) }
        });
    }

    function saveManagement() {
        $.ajax({
            url: '<?= url_to('vulnerabilities.save_management') ?>',
            type: 'POST',
            data: $('#form_management').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_management');
                $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', true);
                $('#btnSaveManagement').text('Salvando...');
            },
            success: () => { modalManagement.hide() },
            error: event => { showErrors('#form_management', event) },
            complete: () => {
                $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', false);
                $('#btnSaveManagement').text('Salvar');
            }
        });
    }

    function saveTreatment() {
        $.ajax({
            url: '<?= url_to('vulnerabilities.save_treatment') ?>',
            type: 'POST',
            data: $('#form_treatment').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_treatment');
                $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', true);
                $('#btnSaveTreatment').text('Salvando...');
            },
            success: () => { modalTreatment.hide() },
            error: event => { showErrors('#form_treatment', event) },
            complete: () => {
                $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', false);
                $('#btnSaveTreatment').text('Salvar');
            }
        });
    }

    function deleteMap(url, label) {
        confirmDeletion('Deseja remover o mapa de vulnerabilidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableMap.draw() }
            });
        })
    }

    function deleteManagement() {
        confirmDeletion('Deseja remover a gestão de vulnerabilidade "' + vulnerabilityId + '"?', () => {
            $.ajax({
                url: ('<?= url_to('vulnerabilities.delete_management', 0) ?>').replace('0', vulnerabilityId),
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_management');
                    $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', true);
                    $('#btnDeleteManagement').text('Limpando...');
                },
                success: () => { modalManagement.hide() },
                complete: () => {
                    $('#btnSaveManagement, #btnDeleteManagement').attr('disabled', false);
                    $('#btnDeleteManagement').text('Limpar');
                }
            });
        })
    }

    function deleteTreatment() {
        confirmDeletion('Deseja remover o plano de tratamento de vulnerabilidade "' + vulnerabilityId + '"?', () => {
            $.ajax({
                url: ('<?= url_to('vulnerabilities.delete_treatment', 0) ?>').replace('0', vulnerabilityId),
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_treatment');
                    $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', true);
                    $('#btnDeleteTreatment').text('Limpando...');
                },
                success: () => { modalTreatment.hide() },
                complete: () => {
                    $('#btnSaveTreatment, #btnDeleteTreatment').attr('disabled', false);
                    $('#btnDeleteTreatment').text('Limpar');
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
