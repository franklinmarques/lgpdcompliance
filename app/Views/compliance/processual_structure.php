<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 * @var array $processes
 * @var array $dataTypes
 * @var array $inputOutput
 * @var array $occurrences
 * @var array $impactDegrees
 * @var array $mitigationTechniques
 * @var array $typeActions
 * @var array $companyRoles
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Estrutura Processual</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Inventário de processos possuidores de tratamento de dados</h5>
        <form id="process_search" class="row align-items-end g-3 mt-3 mb-4">
            <div class="col">
                <label for="group" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('group', ['' => 'Todos'] + $groups, '', 'id="group" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="unit" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('unit', $units, '', 'id="unit" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('department', $departments, '', 'id="department" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('area', $areas, '', 'id="area" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="sector" class="form-label">Filtrar por setor</label>
                <?= form_dropdown('sector', $sectors, '', 'id="sector" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="sector" class="form-label">Filtrar por processo</label>
                <?= form_dropdown('process', $processes, '', 'id="process" onchange="tableProcess.draw()" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <div class="row-cols-auto mt-4 mb-3">
            <button id="new_process" class="btn btn-primary" onclick="addProcess()"><i class="fa fa-plus"></i> Novo
                processo
            </button>
        </div>
        <table id="table_process" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Processo</th>
                <th>Dados pessoais</th>
                <th>Dados sensíveis</th>
                <th>Mapeamento de dados</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_process" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar processo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row justify-content-end">
                    <div class="col-auto">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" id="btnSaveProcess" onclick="saveProcess()">Salvar
                        </button>
                    </div>
                </div>
                <form action="#" id="form_process" class="row">
                    <div class="col-12 mb-2">
                        <label for="group_id" class="form-label">Grupo <i class="text-danger">*</i></label>
                        <?= form_dropdown('id_grupo', ['' => 'selecione...'] + $groups, '', 'id="group_id" onchange="editStructures()" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="unit_id" class="form-label">Unidade <i class="text-danger">*</i></label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="department_id" class="form-label">Departamento <i class="text-danger">*</i></label>
                        <select id="department_id" name="id_departamento" class="form-select"
                                onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="area_id" class="form-label">Áera <i class="text-danger">*</i></label>
                        <select id="area_id" name="id_area" class="form-select" onchange="editStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="sector_id" class="form-label">Setor <i class="text-danger">*</i></label>
                        <select id="sector_id" name="id_setor" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-2">
                        <label for="process_name" class="form-label">Nome do processo <i
                                class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="process_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="form-check">
                            <input name="possui_dados_pessoais" class="form-check-input" type="checkbox" value="1"
                                   id="has_personal_data">
                            <label class="form-check-label" for="has_personal_data">
                                Possui dados pessoais?
                            </label>
                        </div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="form-check">
                            <input name="possui_dados_sensiveis" class="form-check-input" type="checkbox" value="1"
                                   id="has_sensitive_data">
                            <label class="form-check-label" for="has_sensitive_data">
                                Possui dados sensíveis?
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <!--<div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveProcess" onclick="saveProcess()">Salvar
                </button>
            </div>-->
        </div>
    </div>
</div>

<div class="modal fade" id="modal_data_mapping" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Mapeamento de dados</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_data_mapping">
                    <input type="hidden" name="id_processo" value="">
                    <ul class="nav nav-tabs nav-justified mt-5" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold active" id="identification-tab" data-bs-toggle="tab"
                                    data-bs-target="#identification-tab-pane" type="button" role="tab"
                                    aria-controls="identification-tab-pane" aria-selected="true">
                                Identificação
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="legal_base-tab" data-bs-toggle="tab"
                                    data-bs-target="#legal_base-tab-pane"
                                    type="button" role="tab" aria-controls="legal_base-tab-pane" aria-selected="false">
                                Base
                                Legal
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="storage-tab" data-bs-toggle="tab"
                                    data-bs-target="#storage-tab-pane"
                                    type="button" role="tab" aria-controls="storage-tab-pane" aria-selected="false">
                                Armazenamento
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="risk_analysis-tab" data-bs-toggle="tab"
                                    data-bs-target="#risk_analysis-tab-pane" type="button" role="tab"
                                    aria-controls="risk_analysis-tab-pane" aria-selected="false">Análise de Risco
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="general-tab" data-bs-toggle="tab"
                                    data-bs-target="#general-tab-pane"
                                    type="button" role="tab" aria-controls="general-tab-pane" aria-selected="false">
                                Geral
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content mt-4" id="myTabContent">
                        <div class="tab-pane show active" id="identification-tab-pane" role="tabpanel"
                             aria-labelledby="identification-tab" tabindex="0">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="process_owner" class="form-label">Responsável pelo processo</label>
                                    <textarea name="responsavel" id="process_owner" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="personal_data" class="form-label">Dados pessoais envolvidos</label>
                                    <textarea name="dados_pessoais_envolvidos" id="personal_data"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="description" class="form-label">Descrição do processo</label>
                                    <textarea name="descricao" id="description" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4">
                                    <label for="personal_data_holders" class="form-label">Titulares dos dados
                                        pessoais</label>
                                    <textarea name="titulares_dados_pessoais" id="personal_data_holders"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <label for="data_type" class="form-label">Tipo de dado</label>
                                    <?= form_dropdown('tipo_dado', $dataTypes, '', 'id="data_type" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="legal_base-tab-pane" role="tabpanel" aria-labelledby="legal_base-tab"
                             tabindex="0">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="goal" class="form-label">Finalidade</label>
                                    <textarea name="finalidade" id="goal" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_base" class="form-label">Base legal</label>
                                    <textarea name="base_legal" id="legal_base" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_justification" class="form-label">Justificativa legal</label>
                                    <textarea name="justificativa_legal" id="legal_justification"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <label for="personal_data_input_output" class="form-label">Dado pessoal é entrada ou
                                        saída</label>
                                    <?= form_dropdown('tipo_fluxo_dado', $inputOutput, '', 'id="personal_data_input_output" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto align-self-center">
                                    <div class="form-check">
                                        <input name="necessario_ripd_dpia" class="form-check-input" type="checkbox"
                                               value="1"
                                               id="ripd_dpia_required">
                                        <label class="form-check-label" for="ripd_dpia_required">
                                            Necessário RIPD/DPIA?
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-auto align-self-center">
                                    <div class="form-check">
                                        <input name="necessario_lia" class="form-check-input" type="checkbox" value="1"
                                               id="lia_required">
                                        <label class="form-check-label" for="lia_required">
                                            Necessário LIA?
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="storage-tab-pane" role="tabpanel" aria-labelledby="storage-tab"
                             tabindex="0">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="legal_justification" class="form-label">Departamentos envolvidos no
                                        processo</label>
                                    <textarea name="departamentos_envolvidos" id="legal_justification"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_base" class="form-label">Sistema de armazenamento</label>
                                    <textarea name="sistema_armazenamento" id="legal_base"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_justification" class="form-label">Local de tratamento</label>
                                    <textarea name="local_tratamento" id="legal_justification"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="goal" class="form-label">Documentos (físicos/digitais) envolvidos no
                                        processo</label>
                                    <textarea name="documentos_envolvidos" id="goal" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_justification" class="form-label">Padrões de proteção</label>
                                    <textarea name="padroes_protecao" id="legal_justification"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto align-self-center">
                                    <div class="form-check">
                                        <input name="compartilhamento_dados" class="form-check-input" type="checkbox"
                                               value="1"
                                               id="data_sharing">
                                        <label class="form-check-label" for="data_sharing">
                                            Compartilhamento de dados
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="risk_analysis-tab-pane" role="tabpanel"
                             aria-labelledby="risk_analysis-tab"
                             tabindex="0">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="goal" class="form-label">Resultado da análise de risco</label>
                                    <textarea name="resultado_analise_risco" id="goal" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_justification" class="form-label">Tempo de retenção dos
                                        dados</label>
                                    <textarea name="tempo_retencao_dados" id="legal_justification"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <label for="data_sharing" class="form-label">Probabilidade de ocorrência</label>
                                    <?= form_dropdown('probabilidade_ocorrencia', $occurrences, '', 'id="data_sharing" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <label for="legal_base" class="form-label">Recursos para mitigar/eliminar o risco de
                                        acesso
                                        indevido</label>
                                    <textarea name="recursos_mitigar_eliminar_risco_acesso" id="legal_base"
                                              class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <label for="data_sharing" class="form-label">Grau de impacto</label>
                                    <?= form_dropdown('grau_impacto', $impactDegrees, '', 'id="data_sharing" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <label for="data_sharing" class="form-label">Técnicas de mitigação</label>
                                    <?= form_dropdown('tecnicas_mitigacao', $mitigationTechniques, '', 'id="data_sharing" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="general-tab-pane" role="tabpanel" aria-labelledby="general-tab"
                             tabindex="0">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="goal" class="form-label">Justificativa para retenção</label>
                                    <textarea name="justificativa_retencao" id="goal" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col">
                                    <label for="legal_base" class="form-label">Grau de classificação da
                                        confidencialidade do
                                        dado</label>
                                    <textarea name="grau_classificacao" id="legal_base" class="form-control"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <label for="data_sharing" class="form-label">Dados possuem processo de consulta e/ou
                                        exclusão</label>
                                    <?= form_dropdown('tipo_processo', $typeActions, '', 'id="data_sharing" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <label for="data_sharing" class="form-label">Papel da empresa</label>
                                    <?= form_dropdown('papel_empresa', $companyRoles, '', 'id="data_sharing" class="form-select"') ?>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto align-self-center">
                                    <div class="form-check">
                                        <input name="dados_rastreaveis_via_sistema" class="form-check-input"
                                               type="checkbox"
                                               value="1" id="flexCheckDefault">
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Dados rastreáveis via sistema
                                        </label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnDeleteDataMapping" onclick="deleteDataMapping()">
                    Limpar
                    <button type="button" class="btn btn-success" id="btnSaveDataMapping" onclick="saveDataMapping()">
                        Salvar
                    </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let processId = '';

    const modalProcess = new bootstrap.Modal(document.getElementById('modal_process'));
    const modalDataMapping = new bootstrap.Modal(document.getElementById('modal_data_mapping'));

    const tableProcess = new DataTable('#table_process', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('processual_structure.list') ?>',
            data: function (d) {
                Object.assign(d, $('#process_search').serializeArray().map(function (x) {
                    this[x.name] = x.value;
                    return this;
                }.bind({}))[0]);
            },
            type: 'POST'
        },
        columnDefs: [
            {
                width: '100%',
                targets: [0]
            },
            {
                className: 'text-center',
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


    function updateFilters() {
        $.ajax({
            url: '<?= url_to('processual_structure.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#process_search').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#process_search [name="' + key + '"]').html($(value).html());
                });
                tableProcess.draw();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }


    function editStructures() {
        const form = $('#form_process').serialize();
        $.ajax({
            url: '<?= url_to('processual_structure.edit_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: form,
            beforeSend: function () {
                $('#form_process select').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_process [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_process select[name="' + key + '"]').html($(value).html());
                    } else {
                        $('#form_process [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
            },
            complete: function () {
                $('#form_process select').prop('disabled', false);
            }
        });
    }


    function addProcess() {
        $.ajax({
            url: '<?= url_to('processual_structure.new') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#process_search').serialize(),
            beforeSend: function () {
                save_method = 'add';
                $('#form_process')[0].reset();
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#form_process.form-group').removeClass('has-error');
                $('#form_process .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_process select[name="' + key + '"]').html($(value).html());
                });
                $('#modal_process .modal-title').text('Adicionar novo processo');
                modalProcess.show();
            }
        });
    }


    function editProcess(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_process')[0].reset();
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#form_process.form-group').removeClass('has-error');
                $('#form_process .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_process [name="' + key + '"]').val(value);
                });
                $.each(json.dropdowns, function (key, value) {
                    $('#form_process select[name="' + key + '"]').html($(value).html());
                });
                processId = json.id;
                $('#modal_process .modal-title').text('Editar processo');
                modalProcess.show();
            }
        });
    }

    function saveProcess() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('processual_structure.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('processual_structure.update', 0) ?>').replace('0', processId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_process').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_process').find('input, select, textarea').removeClass('is-invalid');
                $('#form_process').find('div.invalid-feedback').html('');
                $('#btnSaveProcess').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalProcess.hide();
                tableProcess.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_process').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_process').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveProcess').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteProcess(url, label) {
        confirmDeletion('Deseja remover o processo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableProcess.draw();
                }
            });
        })
    }


    function editDataMapping(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                $('#form_data_mapping')[0].reset();
                $('#form_data_mapping').find('input, select, textarea').removeClass('is-invalid');
                $('#form_data_mapping').find('div.invalid-feedback').html('');
                $('#form_data_mapping.form-group').removeClass('has-error');
                $('#form_data_mapping .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_data_mapping [name="' + key + '"]').val(value);
                });
                $.each(json.dropdowns, function (key, value) {
                    $('#form_process select[name="' + key + '"]').html($(value).html());
                });
                modalDataMapping.show();
            }
        });
    }


    function saveDataMapping() {
        $.ajax({
            url: '<?= url_to('processual_structure.data_mapping_save') ?>',
            type: 'POST',
            data: $('#form_data_mapping').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_data_mapping').find('input, select, textarea').removeClass('is-invalid');
                $('#form_data_mapping').find('div.invalid-feedback').html('');
                $('#btnSaveDataMapping, #btnDeleteDataMapping').attr('disabled', true);
                $('#btnSaveDataMapping').text('Salvando...');
            },
            success: function () {
                modalDataMapping.hide();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_data_mapping').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_data_mapping').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveDataMapping, #btnDeleteDataMapping').attr('disabled', false);
                $('#btnSaveDataMapping').text('Salvar');
            }
        });
    }

    function deleteDataMapping() {
        confirmDeletion('Deseja limpar o mapa de dados atual?', () => {
            const processId = $('#form_data_mapping [name="id_processo"]').val();
            const url = ('<?= url_to('processual_structure.data_mapping_delete', 0) ?>').replace('0', processId.length > 0 ? processId : 0);
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                beforeSend: function () {
                    $('#btnSaveDataMapping, #btnDeleteDataMapping').attr('disabled', true);
                    $('#btnDeleteDataMapping').text('Limpando...');
                },
                success: function () {
                    modalDataMapping.hide();
                },
                complete: function () {
                    $('#btnSaveDataMapping, #btnDeleteDataMapping').attr('disabled', false);
                    $('#btnDeleteDataMapping').text('Limpar');
                },
            });
        })
    }

</script>
<?= $this->endSection() ?>
