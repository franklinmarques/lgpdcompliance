<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Gestão dos Direitos dos Titulares</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Direitos dos Titulares</h5>
        <div class="row align-items-end my-4">
            <div class="col-auto">
                <button id="new_right_holder" onclick="addRightHolder()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Nova solicitação de titular
                </button>
            </div>
            <div class="col-4">
                <label for="search_origin" class="form-label">Origens</label>
                <select id="search_origin" name="origem" class="form-select" onchange="tableRightHolder.draw()">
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
                    <input class="form-check-input toggle-vis" id="search_year_identification" type="checkbox" value="8">
                    <label class="form-check-label" for="search_year_identification">Autenticidade da solicitação</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_date_identification" type="checkbox" value="9">
                    <label class="form-check-label" for="search_date_identification">Data e hora do tratamento</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_hour_identification" type="checkbox" value="10">
                    <label class="form-check-label" for="search_hour_identification">Plano de ação da solicitação</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_type_identification" type="checkbox" value="11">
                    <label class="form-check-label" for="search_type_identification">Ação após plano de ações</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_origin_identification" type="checkbox" value="12">
                    <label class="form-check-label" for="search_origin_identification">Descrição da solicitação</label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_right_holder" class="table table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th>Origem da solicitação</th>
                    <th>Status da solicitação</th>
                    <th nowrap>Data/hora da<br>solicitação</th>
                    <th>Tipo da solicitação</th>
                    <th nowrap>Severidade<br>da solicitação</th>
                    <th nowrap>Impacto da<br>solicitação</th>
                    <th>Ocorreu vazamento de dados?</th>
                    <th>Identificação do titular</th>
                    <th>Autenticidade da solicitação</th>
                    <th nowrap>Data/hora de<br>tratamento</th>
                    <th nowrap>Plano de ação<br>da solicitação</th>
                    <th nowrap>Ação após<br>plano de ações</th>
                    <th nowrap>Descrição da<br>solicitação</th>
                    <th class="text-center">Ações</th>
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
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="origin" class="form-label">Origem da solicitação <i class="text-danger">*</i></label>
                        <input id="origin" name="origem" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="datetime" class="form-label">Data/hora da solicitação</label>
                        <input id="datetime" name="data_hora" type="text" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="type" class="form-label">Tipo da solicitação</label>
                        <input id="type" name="tipo" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="severity" class="form-label">Severidade da solicitação</label>
                        <input id="severity" name="severidade" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="datetime_treatment" class="form-label">Data/hora do tratamento</label>
                        <input id="datetime_treatment" name="data_hora_tratamento" type="text" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="impact" class="form-label">Impacto da solicitação</label>
                        <input id="impact" name="impacto" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="data_subject" class="form-label">Identificação do titular</label>
                        <input id="data_subject" name="titular_dados" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="authenticity_validation" class="form-label">Validação de autenticidade</label>
                        <input id="authenticity_validation" name="validacao_autenticidade" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="request_status" class="form-label">Status da solicitação</label>
                        <input id="request_status" name="status_solicitacao" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="request_description" class="form-label">Descrição da solicitação</label>
                        <textarea id="request_description" name="descricao_solicitacao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="action_plan_for_the_request" class="form-label">Plano de ações para a solicitação</label>
                        <textarea id="action_plan_for_the_request" name="plano_acoes_solicitacao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-4 mb-3">
                        <label for="actions_taken_after_the_plan_actions" class="form-label">Ações realizadas após o plano de ações</label>
                        <textarea id="actions_taken_after_the_plan_actions" name="plano_acoes_realizacoes" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3 align-self-end">
                        <div class="form-check">
                            <input id="data_leak_occurred" name="ocorreu_vazamento_dados" class="form-check-input" type="checkbox" value="1">
                            <label for="data_leak_occurred" class="form-check-label">
                                Ocorreu vazamento de dados?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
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
                targets: [0, 4]
            },
            {
                width: '40%',
                targets: [1]
            },
            {
                visible: false,
                targets: [8, 9, 10, 11, 12]
            },
            {
                className: 'text-center',
                targets: [2, 6, 9]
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
            beforeSend: () => {
                save_method = 'update';
                $('#form_right_holder')[0].reset();
                $('#form_right_holder').find('input, select, textarea').removeClass('is-invalid');
                $('#form_right_holder').find('div.invalid-feedback').html('');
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
            beforeSend: () => {
                $('#form_right_holder').find('input, select, textarea').removeClass('is-invalid');
                $('#form_right_holder').find('div.invalid-feedback').html('');
                $('#btnSaveRightHolder').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalRightHolder.hide();
                tableRightHolder.draw();
            },
            error: event => {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_right_holder').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_right_holder').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: () => { $('#btnSaveRightHolder').text('Salvar').attr('disabled', false) }
        });
    }

    function deleteRightHolder(url, label) {
        confirmDeletion('Deseja remover a solicitação "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableRightHolder.draw() }
            });
        })
    }

</script>
<?= $this->endSection() ?>
