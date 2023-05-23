<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Auditorias Solicitadas à Organização</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end my-4">
            <div class="col-auto">
                <button id="new_audit" onclick="addAudit()" class="btn btn-primary">
                    Nova auditoria
                </button>
            </div>
            <div class="col-4">
                <label for="search_client" class="form-label">Filtrar cliente</label>
                <select id="search_client" class="form-select" onchange="tableAudit.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>
        <div class="row my-4">
            <div class="col-auto">
                <label class="control-label">Exibir: </label>
            </div>
            <div class="col">
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="toggle_vis_respondent_privacy" type="checkbox"
                           value="7">
                    <label class="form-check-label" for="toggle_vis_respondent_privacy">Respondente privacidade</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="toggle_vis_respondent_security" type="checkbox"
                           value="8">
                    <label class="form-check-label" for="toggle_vis_respondent_security">Respondente segurança</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="toggle_vis_other_respondent_areas" type="checkbox"
                           value="9">
                    <label class="form-check-label" for="toggle_vis_other_respondent_areas">Respondente outras
                        áreas</label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_audit" class="table table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th>Cliente</th>
                    <th>Data de requisição</th>
                    <th>Data de resposta</th>
                    <th>Identificação da auditoria</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Respondente privacidade</th>
                    <th>Respondente segurança</th>
                    <th>Respondente outras áreas</th>
                    <th class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_audit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar auditoria</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_audit" class="row">
                    <div class="col-12 col-sm-9 mb-3">
                        <label for="client" class="form-label">Cliente <i class="text-danger">*</i></label>
                        <input id="client" name="cliente" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="request_date" class="form-label">Data de requisição <i
                                    class="text-danger">*</i></label>
                        <input id="request_date" name="data_requisicao" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-9 mb-3">
                        <label for="audit_identification" class="form-label">Identificação da auditoria <i
                                    class="text-danger">*</i></label>
                        <input id="audit_identification" name="identificacao_auditoria" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="response_date" class="form-label">Data de resposta <i
                                    class="text-danger">*</i></label>
                        <input id="response_date" name="data_resposta" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <h5>Dados do requisitante</h5>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input id="name" name="nome" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="phone" class="form-label">Telefone <i class="text-danger">*</i></label>
                        <input id="phone" name="telefone" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="email" class="form-label">E-mail <i class="text-danger">*</i></label>
                        <input id="email" name="email" class="form-control" value="" type="email">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="respondent_privacy" class="form-label">Respondente privacidade</label>
                        <input id="respondent_privacy" name="privacidade_respondente" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="respondent_security" class="form-label">Respondente seguranca</label>
                        <input id="respondent_security" name="seguranca_respondente" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="other_respondent_areas" class="form-label">Respondente outras áreas</label>
                        <input id="other_respondent_areas" name="outras_areas_respondente" class="form-control"
                               value="">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveAudit" onclick="saveAudit()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_details" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar requerimento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_details" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="platform_url" class="form-label">URL da plataforma</label>
                        <input id="platform_url" name="url_plataforma" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="platform_username" class="form-label">Usuário da plataforma</label>
                        <input id="platform_username" name="usuario_plataforma" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="platform_password" class="form-label">Senha da plataforma</label>
                        <input id="platform_password" name="url_plataforma" class="form-control" type="password">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="response_document" class="form-label">Documento resposta (arquivo .pdf)</label>
                        <input id="response_document" name="documento_resposta" class="form-control" type="file"
                               accept=".pdf" value="ofosdo">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="focal_point" class="form-label">Ponto focal</label>
                        <textarea id="focal_point" name="ponto_focal" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="opinion_file" class="form-label">Parecer (arquivo)</label>
                        <textarea id="opinion_file" name="parecer_arquivo" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <label for="feedback_date" class="form-label">Data do feedback</label>
                        <input id="feedback_date" name="data_feedback" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mt-5">
                        <div class="form-check">
                            <input id="response_via_platform" name="resposta_via_plataforma" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="response_via_platform" class="form-check-label">
                                Resposta via plataforma?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDetail" onclick="saveDetails()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let auditId = '';

    const modalAudit = new bootstrap.Modal(document.getElementById('modal_audit'));
    const modalDetails = new bootstrap.Modal(document.getElementById('modal_details'));

    const calendars = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    const tableAudit = new DataTable('#table_audit', {
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: true,
        ajax: {
            url: '<?= url_to('received_audits.list') ?>',
            type: 'POST',
            data: d => {
                d.client = $('#search_client').val();
                return d;
            },
            dataSrc: json => {
                $('#search_client').html($(json.clients).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '40%',
                targets: [2]
            },
            {
                width: '30%',
                targets: [0, 3, 4, 5, 6, 7]
            },
            {
                visible: false,
                targets: [7, 8, 9]
            },
            {
                className: 'text-center',
                targets: [1, 2]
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
        tableAudit.column(this.value).visible(this.checked);
    });

    function addAudit() {
        save_method = 'add';
        auditId = '';
        $('#form_audit')[0].reset();
        clearErrors('#form_audit');
        $('#form_audit.form-group').removeClass('has-error');
        $('#form_audit .help-block').empty();
        $('#modal_audit .modal-title').text('Adicionar nova auditoria');
        modalAudit.show();
    }

    function editAudit(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_audit')[0].reset();
                clearErrors('#form_audit');
                $('#form_audit.form-group').removeClass('has-error');
                $('#form_audit .help-block').empty();
            },
            success: json => {
                auditId = json.id;
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        const calendar = calendars.find((e) => e.input.name === key);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else {
                        $('#form_audit [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_audit .modal-title').text('Editar auditoria');
                modalAudit.show();
            }
        });
    }

    function editDetails(id) {
        $.ajax({
            url: ('<?= url_to('received_audits.edit_details', 0) ?>').replace('0', id),
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_details')[0].reset();
                $('#form_details [name="id"]').val('');
                clearErrors('#form_details');
                $('#form_details.form-group').removeClass('has-error');
                $('#form_details .help-block').empty();
                $('#modal_details .combo_nivel1').hide();
            },
            success: json => {
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        const calendar = calendars.find((e) => e.input.name === key);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else if ($('#form_details [name="' + key + '"]').is(':checkbox') !== false) {
                        $('#form_details [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    } else if ($('#form_details [name="' + key + '"]').is(':file') === false) {
                        $('#form_details [name="' + key + '"]').val(value);
                    }
                });
                modalDetails.show();
                auditId = id;
            }
        });
    }

    function saveAudit() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('received_audits.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('received_audits.update', 0) ?>').replace('0', auditId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_audit').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_audit');
                $('#btnSaveAudit').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalAudit.hide();
                tableAudit.draw();
            },
            error: event => {
                showErrors('#form_audit', event);
            },
            complete: () => {
                $('#btnSaveAudit').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveDetails() {
        $.ajax({
            url: ('<?= url_to('received_audits.update_details', 0) ?>').replace('0', auditId),
            type: 'POST',
            data: new FormData($('#form_details')[0]),
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: () => {
                clearErrors('#form_details');
                $('#btnSaveDetails').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalDetails.hide();
                tableAudit.draw();
            },
            error: event => {
                showErrors('#form_details', event);
            },
            complete: () => {
                $('#btnSaveDetails').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteAudit(url, label) {
        confirmDeletion('Deseja remover a auditoria "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableAudit.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
