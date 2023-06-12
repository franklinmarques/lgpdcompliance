<?php
/**
 * @var array $priorities
 * @var array $impacts
 * @var array $origins
 * @var array $statuses
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gestão dos Direitos dos Titulares</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-auto">
                <button id="new_right_holder" onclick="addRightHolder()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Solicitação de titular
                </button>
            </div>
            <div class="col-4">
                <label for="search_origin" class="form-label">Origens</label>
                <select id="search_origin" name="origem" class="form-select" onchange="tableRightHolder.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col-auto">
                <button id="print_right_holder" class="btn btn-primary">
                    <i class="fa fa-print"></i> Imprimir
                </button>
            </div>
        </div>
        <div class="row my-3">
            <div class="col-auto">
                <label class="control-label">Exibir: </label>
            </div>
            <div class="col">
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_impact" type="checkbox" value="5">
                    <label class="form-check-label" for="search_impact">Impacto da solicitação</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_holder_identification" type="checkbox"
                           value="7">
                    <label class="form-check-label" for="search_holder_identification">Identificação do titular</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_request_authenticity" type="checkbox"
                           value="8">
                    <label class="form-check-label" for="search_request_authenticity">Autenticidade da
                        solicitação</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_datetime_treatment" type="checkbox" value="9">
                    <label class="form-check-label" for="search_datetime_treatment">Data e hora do tratamento</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_action_plan_of_request" type="checkbox"
                           value="10">
                    <label class="form-check-label" for="search_action_plan_of_request">Plano de ação da
                        solicitação</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_ction_after_action_plan" type="checkbox"
                           value="11">
                    <label class="form-check-label" for="search_ction_after_action_plan">Ação após plano de
                        ações</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_description" type="checkbox" value="12">
                    <label class="form-check-label" for="search_description">Descrição da solicitação</label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_right_holder" class="table table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th scope="row">#</th>
                    <th scope="col">Origem da solicitação</th>
                    <th scope="col" nowrap>Data/hora da<br>solicitação</th>
                    <th scope="col">Tipo da solicitação</th>
                    <th scope="col">Status da solicitação</th>
                    <th scope="col" nowrap>Severidade<br>da solicitação</th>
                    <th scope="col" nowrap>Impacto da<br>solicitação</th>
                    <th scope="col">Ocorreu vazamento de dados?</th>
                    <th scope="col">Identificação do titular</th>
                    <th scope="col">Autenticidade da solicitação</th>
                    <th scope="col" nowrap>Data/hora de<br>tratamento</th>
                    <th scope="col" nowrap>Plano de ação<br>da solicitação</th>
                    <th scope="col" nowrap>Ação após<br>plano de ações</th>
                    <th scope="col" nowrap>Descrição da<br>solicitação</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_right_holder" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Cadastrar solicitação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_right_holder" class="row">
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="origin" class="form-label">Origem da solicitação <i
                                    class="text-danger">*</i></label>
                        <?= form_dropdown('origem', $origins, '', 'id="origin" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="datetime" class="form-label">Data/hora da solicitação</label>
                        <input id="datetime" name="data_hora" type="text" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="severity" class="form-label">Prioridade</label>
                        <?= form_dropdown('severidade', $priorities, '', 'id="severity" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="datetime_treatment" class="form-label">Data/hora do tratamento</label>
                        <input id="datetime_treatment" name="data_hora_tratamento" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="impact" class="form-label">Impacto da solicitação</label>
                        <?= form_dropdown('impacto', $impacts, '', 'id="impact" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="type_id" class="form-label">Tipo da solicitação</label>
                        <select id="type_id" name="id_tipo" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm mb-3">
                        <label for="data_subject" class="form-label">Identificação do titular</label>
                        <input id="data_subject" name="titular_dados" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="request_status" class="form-label">Status da solicitação</label>
                        <?= form_dropdown('status_solicitacao', $statuses, '', 'id="request_status" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3 align-self-end">
                        <div class="form-check">
                            <input id="data_leak_occurred" name="ocorreu_vazamento_dados" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="data_leak_occurred" class="form-check-label">
                                Ocorreu vazamento de dados?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="authenticity_validation" class="form-label">Validação de autenticidade</label>
                        <textarea id="authenticity_validation" name="validacao_autenticidade"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="request_description" class="form-label">Descrição da solicitação</label>
                        <textarea id="request_description" name="descricao_solicitacao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="action_plan_for_the_request" class="form-label">Plano de ações para a
                            solicitação</label>
                        <textarea id="action_plan_for_the_request" name="plano_acoes_solicitacao"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="actions_taken_after_the_plan_actions" class="form-label">Ações realizadas após o
                            plano de ações</label>
                        <textarea id="actions_taken_after_the_plan_actions" name="plano_acoes_realizacoes"
                                  class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveRightHolder" onclick="saveRightHolder()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let rightHolderId = '';

    const calendars = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
        static: true,
    });

    const modalRightHolder = new bootstrap.Modal(document.getElementById('modal_right_holder'));

    const tableRightHolder = new DataTable('#table_right_holder', {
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
            url: '<?= url_to('right_holders.list') ?>',
            type: 'POST',
            data: d => {
                d.origin = $('#search_origin').val();
                return d;
            },
            dataSrc: json => {
                $('#search_origin').html($(json.origins).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '30%',
                targets: [3, 5]
            },
            {
                width: '40%',
                targets: [2]
            },
            {
                visible: false,
                targets: [6, 8, 9, 10, 11, 12, 13]
            },
            {
                className: 'text-end',
                targets: [0],
            },
            {
                className: 'text-center',
                targets: [1, 2, 4, 5, 6, 7, 10],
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
        tableRightHolder.column(this.value).visible(this.checked);
    });

    function addRightHolder() {
        $.ajax({
            url: '<?= url_to('right_holders.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_right_holder')[0].reset();
                clearErrors('#form_right_holder');
                $('#form_right_holder.form-group').removeClass('has-error');
                $('#form_right_holder .help-block').empty();
            },
            success: json => {
                rightHolderId = '';
                $('#type_id').html($(json.types).html());
                $('#modal_right_holder .modal-title').text('Nova solicitação de titular');
                modalRightHolder.show();
            }
        });
    }

    function editRightHolder(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_right_holder')[0].reset();
                clearErrors('#form_right_holder');
                $('#form_right_holder.form-group').removeClass('has-error');
                $('#form_right_holder .help-block').empty();
            },
            success: json => {
                rightHolderId = json.id;
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        const id = $('#form_right_holder [name="' + key + '"]').prop('id');
                        const calendar = calendars.find((e) => e.input.id === id);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else if ($('#form_right_holder [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_right_holder [name="' + key + '"]').val(value);
                    } else {
                        $('#form_right_holder [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#type_id').html($(json.types).html());
                $('#modal_right_holder .modal-title').text('Edição de solicitação de titular');
                modalRightHolder.show();
            }
        });
    }

    function saveRightHolder() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('right_holders.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('right_holders.update', 0) ?>').replace('0', rightHolderId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_right_holder').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_right_holder');
                $('#btnSaveRightHolder').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalRightHolder.hide();
                tableRightHolder.draw();
            },
            error: event => {
                showErrors('#form_right_holder', event)
            },
            complete: () => {
                $('#btnSaveRightHolder').text('Salvar').attr('disabled', false)
            }
        });
    }

    function deleteRightHolder(url, label) {
        confirmDeletion('Deseja remover a solicitação "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableRightHolder.draw()
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
