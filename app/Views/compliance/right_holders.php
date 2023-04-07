<?php
/**
 * @var array $codes
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Gestão de Direitos - Titulares</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gestão de Direitos - Titulares</h5>
        <div class="row align-items-end mt-4">
            <div class="col-auto">
                <button id="new_right_holder" onclick="addRightHolder()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Cadastrar solicitação
                </button>
            </div>
            <div class="col-4">
                <label for="search_id" class="form-label">Código</label>
                <?= form_dropdown('search_id', ['' => 'Todos'] + $codes, '', 'id="search_id" onchange="reloadTables()" class="form-select"'); ?>
            </div>
        </div>
        <ul class="nav nav-tabs nav-justified mt-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold active" id="descriptions-tab" data-bs-toggle="tab"
                        data-bs-target="#descriptions-tab-pane" type="button" role="tab"
                        aria-controls="descriptions-tab-pane" aria-selected="true">
                    Descrição da solicitação
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="handlings-tab" data-bs-toggle="tab"
                        data-bs-target="#handlings-tab-pane"
                        type="button" role="tab" aria-controls="handlings-tab-pane" aria-selected="false">
                    Tratamento da solicitação
                </button>
            </li>
        </ul>
        <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane show active" id="descriptions-tab-pane" role="tabpanel"
                 aria-labelledby="descriptions-tab" tabindex="0">
                <table id="table_request_descriptions" class="table table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Código</th>
                        <th>Origem</th>
                        <th>Data/hora</th>
                        <th>Tipo</th>
                        <th>Severidade</th>
                        <th>Impacto</th>
                        <th>Vazamento de dados</th>
                        <th>Titular dos dados</th>
                        <th>Validação da autenticidade</th>
                        <th class="text-center">Ações</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="handlings-tab-pane" role="tabpanel" aria-labelledby="handlings-tab"
                 tabindex="0">
                <table id="table_request_handlings" class="table table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th>Data/hora do tratamento</th>
                        <th>Descrição da solicitação</th>
                        <th>Plano de ações para a solicitação</th>
                        <th>Ações realizadas após o plano de ações</th>
                        <th>Status da solicitação</th>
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
<div class="modal fade" id="modal_right_holder" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Cadastrar solicitação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_right_holder" class="row">
                    <div class="col-12 mb-3">
                        <label for="origin" class="form-label">Origem <i class="text-danger">*</i></label>
                        <input name="origem" id="origin" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="datetime" class="form-label">Data/hora</label>
                        <input name="data_hora" id="datetime" class="form-control flatpickr" value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="type" class="form-label">Tipo</label>
                        <input name="tipo" id="type" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="severity" class="form-label">Severidade</label>
                        <input name="severidade" id="severity" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="impact" class="form-label">Impacto</label>
                        <input name="impacto" id="impact" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_leak" class="form-label">Vazamento de dados</label>
                        <input name="vazamento_dados" id="data_leak" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="data_subject" class="form-label">Titular dos dados</label>
                        <input name="titular_dados" id="data_subject" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="datetime_treatment" class="form-label">Data/hora do tratamento</label>
                        <input name="data_hora_tratamento" id="datetime_treatment" class="form-control flatpickr"
                               value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="request_description" class="form-label">Descrição da solicitação</label>
                        <textarea name="descricao_solicitacao" class="form-control" id="request_description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="action_plan_for_the_request" class="form-label">Plano de ações para a
                            solicitação</label>
                        <textarea name="plano_acoes_solicitacao" class="form-control"
                                  id="action_plan_for_the_request"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="actions_taken_after_the_plan_actions" class="form-label">Ações realizadas após o
                            plano de ações</label>
                        <textarea name="plano_acoes_realizacoes" class="form-control"
                                  id="actions_taken_after_the_plan_actions"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="request_status" class="form-label">Status da solicitação</label>
                        <input name="status_solicitacao" id="request_status" class="form-control" value="">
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

    $('.flatpickr').flatpickr({
        format: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
    });

    const modalRightHolder = new bootstrap.Modal(document.getElementById('modal_right_holder'));

    const tableRequestDescription = new DataTable('#table_request_descriptions', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('right_holders.list_descriptions') ?>',
            type: 'POST',
            data: function (d) {
                d.id = $('#search_id').val();
                return d;
            }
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
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    const tableRequestHandling = new DataTable('#table_request_handlings', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('right_holders.list_handlings') ?>',
            type: 'POST',
            data: function (d) {
                d.id = $('#search_id').val();
                return d;
            }
        },
        columnDefs: [
            {
                width: '25%',
                targets: [1, 2, 3, 4]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function reloadTables() {
        tableRequestDescription.draw();
        tableRequestHandling.draw();
    }

    function addRightHolder() {
        save_method = 'add';
        $('#form_right_holder')[0].reset();
        $('#form_right_holder').find('input, select, textarea').removeClass('is-invalid');
        $('#form_right_holder').find('div.invalid-feedback').html('');
        $('#form_right_holder.form-group').removeClass('has-error');
        $('#form_right_holder .help-block').empty();
        $('#modal_right_holder .modal-title').text('Cadastrar solicitação');
        rightHolderId = '';
        modalRightHolder.show();
    }

    function editRightHolder(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_right_holder')[0].reset();
                $('#form_right_holder').find('input, select, textarea').removeClass('is-invalid');
                $('#form_right_holder').find('div.invalid-feedback').html('');
                $('#form_right_holder.form-group').removeClass('has-error');
                $('#form_right_holder .help-block').empty();
            },
            success: function (json) {
                rightHolderId = json.id;
                $.each(json, function (key, value) {
                    if ($('#form_right_holder [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_right_holder [name="' + key + '"]').val(value);
                    } else {
                        $('#form_right_holder [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_right_holder .modal-title').text('Editar solicitação');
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
            beforeSend: function () {
                $('#form_right_holder').find('input, select, textarea').removeClass('is-invalid');
                $('#form_right_holder').find('div.invalid-feedback').html('');
                $('#btnSaveRightHolder').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalRightHolder.hide();
                reloadTables();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_right_holder').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_right_holder').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveRightHolder').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteRightHolder(url, label) {
        confirmDeletion('Deseja remover a solicitação "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    reloadTables();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
