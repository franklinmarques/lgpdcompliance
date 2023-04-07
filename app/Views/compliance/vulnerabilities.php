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
        <div class="row align-items-end mt-4">
            <div class="col-auto">
                <button id="new_map" onclick="addMap()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Cadastrar vulnerabilidade
                </button>
            </div>
            <div class="col-4">
                <label for="search_id" class="form-label">Código da vulnerabilidade</label>
                <?= form_dropdown('search_id', ['' => 'Todas'] + $codes, '', 'id="search_id" onchange="reloadTable()" class="form-select"'); ?>
            </div>
        </div>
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
                <div class="table-responsive">
                    <table id="table_map" class="table table-bordered table-sm mt-5 w-100">
                        <thead>
                        <tr class="mt-3">
                            <th>Ano de identificação</th>
                            <th>Data de identificação</th>
                            <th>Hora de identificação</th>
                            <th>ID da vulnerabilidade</th>
                            <th>Identificação interna ou externa</th>
                            <th>Origem da identificação</th>
                            <th>Classificação de severidade</th>
                            <th>Título da vulnerabilidade</th>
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
            </div>
            <div class="tab-pane" id="treatment_plan-tab-pane" role="tabpanel" aria-labelledby="treatment_plan-tab"
                 tabindex="0">
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_map" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar norma</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_map" class="row">
                    <div class="col-12 mb-3">
                        <label for="title_vulnerability" class="form-label">Título da vulnerabilidade</label>
                        <input name="titulo" id="title_vulnerability" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="datetime_identification" class="form-label">Data/hora <i
                                class="text-danger">*</i></label>
                        <input name="data_hora_identificacao" id="datetime_identification"
                               class="form-control flatpickr" value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="id" class="form-label">ID da vulnerabilidade</label>
                        <input name="id" id="id" class="form-control" value="" type="text">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="identification_type" class="form-label">Tipo de identificação</label>
                        <?= form_dropdown('tipo_identificacao', ['' => 'selecione...'] + $identificationTypes, '', 'id="identification_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="identification_origin" class="form-label">Origem da identificação</label>
                        <input name="origem_identificacao" id="identification_origin" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let mapId = '';

    $('.flatpickr').flatpickr({
        format: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
    });

    const modalMap = new bootstrap.Modal(document.getElementById('modal_map'));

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
                targets: [0, 4]
            },
            {
                width: '40%',
                targets: [1]
            },
            {
                mRender: function (data) {
                    if (data === '1') {
                        data = '<i class="fa fa-check fw-bolder text-success"></i>';
                    } else if (data === '0') {
                        data = '<span class="fa fa-times fw-bolder text-danger"></span>';
                    }
                    return data;
                },
                className: 'text-center',
                targets: [2, 3]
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
    }

    function addMap() {
        save_method = 'add';
        $('#form_map')[0].reset();
        $('#form_map').find('input, select, textarea').removeClass('is-invalid');
        $('#form_map').find('div.invalid-feedback').html('');
        $('#form_map.form-group').removeClass('has-error');
        $('#form_map .help-block').empty();
        $('#modal_map .modal-title').text('Adicionar nova vulnerabilidade');
        mapId = '';
        modalMap.show();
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
                $('#modal_map .modal-title').text('Editar vulnerabilidade');
                modalMap.show();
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
                $('#form_map').find('input, select, textarea').removeClass('is-invalid');
                $('#form_map').find('div.invalid-feedback').html('');
                $('#btnSaveMap').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMap.hide();
                tableMap.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_map').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_map').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveMap').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteMap(url, label) {
        confirmDeletion('Deseja remover a vulnerabilidade "' + label + '"?', () => {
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

</script>
<?= $this->endSection() ?>
