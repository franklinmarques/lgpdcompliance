<?php
/**
 * @var array $priorityRatings
 * @var array $riskStatuses
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Gestão de Riscos</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gestão de riscos</h5>
        <div class="row my-4">
            <div class="col-auto">
                <button id="new_risk" onclick="addRisk()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Novo risco
                </button>
            </div>
        </div>
        <table id="table_risk" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>ID</th>
                <th>Título</th>
                <th>Ano</th>
                <th>Data</th>
                <th>Hora</th>
                <th>ID do risco</th>
                <th>ID da ameaça</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_risk" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar risco</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_risk" class="row">
                    <div class="col-12 mb-3">
                        <label for="risk_description" class="form-label">Título <i class="text-danger">*</i></label>
                        <input id="risk_description" name="titulo" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="risk_year" class="form-label">Ano</label>
                        <input id="risk_year" name="ano" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="risk_datetime" class="form-label">Data/hora</label>
                        <input id="risk_datetime" name="data_hora" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="risk_id" class="form-label">ID do risco</label>
                        <input id="risk_id" name="identidade_risco" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="threat_id" class="form-label">ID da ameaça</label>
                        <input id="threat_id" name="identidade_ameaca" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveRisk" onclick="saveRisk()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_details" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar detalhes de risco</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_details" class="row">
                    <input type="hidden" name="id_risco">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="responsable_department" class="form-label">Departamento responsável <i
                                class="text-danger">*</i></label>
                        <input id="responsable_department" name="departamento_responsavel" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="priority_ratings" class="form-label">Classificação de prioridade</label>
                        <?= form_dropdown('classificacao_prioridade', ['' => 'selecione...'] + $priorityRatings, '', 'id="priority_ratings" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="risk_status" class="form-label">Status do risco</label>
                        <?= form_dropdown('status_risco', ['' => 'selecione...'] + $riskStatuses, '', 'id="risk_status" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="risk_classification" class="form-label">Classificação do risco</label>
                        <textarea id="risk_classification" name="classificacao_risco" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="identification_origin" class="form-label">Origem da identificação</label>
                        <textarea id="identification_origin" name="origem_identificacao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="probability_of_risk_occurrence" class="form-label">Probabilidade de ocorrência do
                            risco</label>
                        <input id="probability_of_risk_occurrence" name="probabilidade_ocorrencia" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="imminent_risk_impact" class="form-label">Impacto caso do risco ocorra</label>
                        <input id="imminent_risk_impact" name="impacto_iminente_risco" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="risk_index" class="form-label">Índice de risco</label>
                        <input id="risk_index" name="indice_risco" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="action_pan" class="form-label">Plano de ação</label>
                        <textarea id="action_pan" name="plano_acao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mt-5">
                        <div class="form-check">
                            <input id="automated_action_plan" name="plano_acao_automatizado" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="automated_action_plan" class="form-check-label">
                                Plano de ação automatizado
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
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
    let riskId = '';

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
        static: true,
    });

    Inputmask('9999').mask(document.getElementById('risk_year'));

    const modalRisk = new bootstrap.Modal(document.getElementById('modal_risk'));
    const modalDetails = new bootstrap.Modal(document.getElementById('modal_details'));

    const tableRisk = new DataTable('#table_risk', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '<?= url_to('risks.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '34%',
                targets: [1]
            },
            {
                width: '33%',
                targets: [5, 6]
            },
            {
                className: 'text-right',
                targets: [0]
            },
            {
                className: 'text-center',
                targets: [2, 3, 4]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addRisk() {
        save_method = 'add';
        $('#form_risk')[0].reset();
        $('#form_risk').find('input, select, textarea').removeClass('is-invalid');
        $('#form_risk').find('div.invalid-feedback').html('');
        $('#form_risk.form-group').removeClass('has-error');
        $('#form_risk .help-block').empty();
        $('#modal_risk .modal-title').text('Adicionar risco');
        riskId = '';
        modalRisk.show();
    }

    function editRisk(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_risk')[0].reset();
                $('#form_risk').find('input, select, textarea').removeClass('is-invalid');
                $('#form_risk').find('div.invalid-feedback').html('');
                $('#form_risk.form-group').removeClass('has-error');
                $('#form_risk .help-block').empty();
            },
            success: function (json) {
                riskId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        calendar.setDate(value.date);
                    } else {
                        $('#form_risk [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_risk .modal-title').text('Editar riscoe');
                modalRisk.show();
            }
        });
    }

    function editDetails(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_details')[0].reset();
                $('#form_details [name="id_risco"]').val('');
                $('#form_details').find('input, select, textarea').removeClass('is-invalid');
                $('#form_details').find('div.invalid-feedback').html('');
                $('#form_details.form-group').removeClass('has-error');
                $('#form_details .help-block').empty();
            },
            success: function (json) {
                riskId = json.id_risco;
                $.each(json, function (key, value) {
                    if ($('#form_details [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_details [name="' + key + '"]').val(value);
                    } else {
                        $('#form_details [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_details .modal-title').text('Editar detalhes do risco');
                modalDetails.show();
            }
        });
    }

    function saveRisk() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('risks.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('risks.update', 0) ?>').replace('0', riskId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_risk').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_risk');
                $('#btnSaveRisk').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalRisk.hide();
                tableRisk.draw();
            },
            error: function (event) {
                showErrors('#form_risk', event);
            },
            complete: function () {
                $('#btnSaveRisk').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveDetails() {
        $.ajax({
            url: ('<?= url_to('risks.save_details') ?>'),
            type: 'POST',
            data: $('#form_details').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_details');
                $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', true);
                $('#btnSaveDetails').text('Salvando...');
            },
            success: function () {
                modalDetails.hide();
            },
            error: function (event) {
                showErrors('#form_details', event);
            },
            complete: function () {
                $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', false);
                $('#btnSaveDetails').text('Salvar');
            }
        });
    }

    function deleteRisk(url, label) {
        confirmDeletion('Deseja remover o risco "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableRisk.draw();
                }
            });
        })
    }

    function deleteDetails() {
        const url = ('<?= url_to('risks.delete_details', 0) ?>').replace('0', riskId);
        confirmDeletion('Deseja remover os detalhes do risco "' + riskId + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                beforeSend: function () {
                    clearErrors('#form_details');
                    $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', true);
                    $('#btnDeleteDetails').text('Limpando...');
                },
                success: function () {
                    modalDetails.hide();
                },
                complete: function () {
                    $('#btnSaveDetails, #btnDeleteDetails').attr('disabled', false);
                    $('#btnDeleteDetails').text('Limpar');
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
