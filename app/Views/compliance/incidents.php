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
        <span><i class="fa fa-briefcase"></i> Gestão de Incidentes</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gestão de incidentes</h5>
        <div class="row my-4">
            <div class="col-auto">
                <button id="new_incident" onclick="addIncident()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Novo incidente
                </button>
            </div>
            <div class="col">
                <label class="control-label">Exibir: </label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_year" type="checkbox" value="1">
                    <label class="form-check-label" for="search_year">Ano</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_datetime" type="checkbox" value="2">
                    <label class="form-check-label" for="search_datetime">Data/hora</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_origin" type="checkbox" value="3">
                    <label class="form-check-label" for="search_origin">Origem</label>
                </div>
            </div>
        </div>
        <table id="table_incident" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Descrição</th>
                <th>Ano</th>
                <th>Data/hora</th>
                <th>Origem</th>
                <th>Departamento responsável</th>
                <th>Departamento afetados</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_incident" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar incidente</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_incident" class="row">
                    <div class="col-12 mb-3">
                        <label for="incident_description" class="form-label">Descrição <i
                                class="text-danger">*</i></label>
                        <input id="incident_description" name="descricao" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="incident_year" class="form-label">Ano</label>
                        <input id="incident_year" name="ano" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="incident_datetime" class="form-label">Data/hora</label>
                        <input id="incident_datetime" name="data_hora" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="incident_origin" class="form-label">Origem</label>
                        <input id="incident_origin" name="origem" class="form-control" value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="responsible_department" class="form-label">Departamento responsável pelo
                            tratamento</label>
                        <input id="responsible_department" name="departamento_responsavel" class="form-control"
                               value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="afected_departments" class="form-label">Departamentos afetados</label>
                        <textarea id="afected_departments" name="departamentos_afetados"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveIncident" onclick="saveIncident()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_details" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar detalhes de incidente</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_details" class="row">
                    <input type="hidden" name="id_incidente">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="severity_description" class="form-label">Descrição de severidade <i
                                class="text-danger">*</i></label>
                        <input id="severity_description" name="descricao_severidade" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="description_of_impacts" class="form-label">Descrição de impactos <i
                                class="text-danger">*</i></label>
                        <input id="description_of_impacts" name="descricao_impactos" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="incident_qualification" class="form-label">Qualificação do incidente</label>
                        <input id="incident_qualification" name="qualificacao_incidente" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="incident_handling_datetime" class="form-label">Data/hora do tratamento do
                            incidente</label>
                        <input id="incident_handling_datetime" name="data_hora_tratamento" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="request_description" class="form-label">Descrição da solicitação</label>
                        <textarea id="request_description" name="descricao_solicitacao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="request_action_plan" class="form-label">Plano de ações da solicitação</label>
                        <textarea id="request_action_plan" name="plano_acoes_solicitacao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="actions_taken_for_the_action_plan" class="form-label">Ações realizadas para o plano
                            de ações</label>
                        <textarea id="actions_taken_for_the_action_plan" name="acoes_realizadas_para_plano_acoes"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="incident_status" class="form-label">Status do incidente</label>
                        <textarea id="incident_status" name="status_incidente" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnDeleteDetails" onclick="deleteDetails()">Limpar
                </button>
                <button type="button" class="btn btn-success" id="btnSaveDetails" onclick="saveDetails()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let incidentId = '';

    const calendars = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
        static: true,
    });

    Inputmask('9999').mask(document.getElementById('incident_year'));

    const modalincident = new bootstrap.Modal(document.getElementById('modal_incident'));
    const modalDetails = new bootstrap.Modal(document.getElementById('modal_details'));

    const tableIncident = new DataTable('#table_incident', {
        info: false,
        lengthChange: false,
        iDisplayLength: -1,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '<?= url_to('incidents.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '34%',
                targets: [0]
            },
            {
                width: '33%',
                targets: [3, 4, 5]
            },
            {
                className: 'text-center',
                targets: [1, 2]
            },
            {
                visible: false,
                targets: [1, 2, 3]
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
        tableIncident.column(this.value).visible(this.checked);
    });

    function addIncident() {
        save_method = 'add';
        $('#form_incident')[0].reset();
        $('#form_incident').find('input, select, textarea').removeClass('is-invalid');
        $('#form_incident').find('div.invalid-feedback').html('');
        $('#form_incident.form-group').removeClass('has-error');
        $('#form_incident .help-block').empty();
        $('#modal_incident .modal-title').text('Adicionar incidente');
        incidentId = '';
        modalincident.show();
    }

    function editIncident(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_incident')[0].reset();
                $('#form_incident').find('input, select, textarea').removeClass('is-invalid');
                $('#form_incident').find('div.invalid-feedback').html('');
                $('#form_incident.form-group').removeClass('has-error');
                $('#form_incident .help-block').empty();
            },
            success: json => {
                incidentId = json.id;
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_incident [name="' + key + '"]').prop('id');
                        const calendar = calendars.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else {
                        $('#form_incident [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_incident .modal-title').text('Editar incidentee');
                modalincident.show();
            }
        });
    }

    function editDetails(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_details')[0].reset();
                $('#form_details [name="id_incidente"]').val('');
                $('#form_details').find('input, select, textarea').removeClass('is-invalid');
                $('#form_details').find('div.invalid-feedback').html('');
                $('#form_details.form-group').removeClass('has-error');
                $('#form_details .help-block').empty();
            },
            success: json => {
                incidentId = json.id_incidente;
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_details [name="' + key + '"]').prop('id');
                        const calendar = calendars.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else {
                        $('#form_details [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_details .modal-title').text('Editar detalhes do incidente');
                modalDetails.show();
            }
        });
    }

    function saveIncident() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('incidents.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('incidents.update', 0) ?>').replace('0', incidentId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_incident').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_incident');
                $('#btnSaveIncident').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalincident.hide();
                tableIncident.draw();
            },
            error: event => { showErrors('#form_incident', event) },
            complete: () => { $('#btnSaveIncident').text('Salvar').attr('disabled', false) }
        });
    }

    function saveDetails() {
        $.ajax({
            url: ('<?= url_to('incidents.save_details') ?>'),
            type: 'POST',
            data: $('#form_details').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_details');
                $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', true);
                $('#btnSaveDetails').text('Salvando...');
            },
            success: () => { modalDetails.hide() },
            error: event => { showErrors('#form_details', event) },
            complete: () => {
                $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', false);
                $('#btnSaveDetails').text('Salvar');
            }
        });
    }

    function deleteIncident(url, label) {
        confirmDeletion('Deseja remover o incidente "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableIncident.draw() }
            });
        })
    }

    function deleteDetails() {
        const url = ('<?= url_to('incidents.delete_details', 0) ?>').replace('0', incidentId);
        confirmDeletion('Deseja remover os detalhes do incidente "' + incidentId + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_details');
                    $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', true);
                    $('#btnDeleteDetails').text('Limpando...');
                },
                success: () => { modalDetails.hide() },
                complete: () => {
                    $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', false);
                    $('#btnDeleteDetails').text('Limpar');
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
