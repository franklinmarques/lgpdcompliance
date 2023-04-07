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
        <h5 class="card-title text-center">Mapeamento de dados</h5>
        <div class="row justify-content-end mt-4 mb-3">
            <div class="col-auto">
                <!--<button id="edit_data_mapping" class="btn btn-primary" onclick="editDataMapping()" disabled><i
                        class="fa fa-edit"></i>
                    Editar dados
                </button>-->
                <button id="save_data_mapping" class="btn btn-success" onclick="saveDataMapping()" disabled><i
                        class="fa fa-save"></i>
                    Salvar dados
                </button>
                <button id="delete_data_mapping" class="btn btn-danger" onclick="deleteDataMapping()" disabled><i
                        class="fa fa-delete-left"></i> Limpar dados
                </button>
            </div>
        </div>
        <form id="data_mapping_search" class="row align-items-end mt-3 mb-4">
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
                <?= form_dropdown('process', $processes, '', 'id="process" onchange="editDataMapping()" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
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
                            type="button" role="tab" aria-controls="legal_base-tab-pane" aria-selected="false">Base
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
                            type="button" role="tab" aria-controls="general-tab-pane" aria-selected="false">Geral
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
                            <label for="personal_data_holders" class="form-label">Titulares dos dados pessoais</label>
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
                                <input name="necessario_ripd_dpia" class="form-check-input" type="checkbox" value="1"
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
                <div class="tab-pane" id="storage-tab-pane" role="tabpanel" aria-labelledby="storage-tab" tabindex="0">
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
                            <textarea name="sistema_armazenamento" id="legal_base" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <label for="legal_justification" class="form-label">Local de tratamento</label>
                            <textarea name="local_tratamento" id="legal_justification" class="form-control"></textarea>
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
                            <textarea name="padroes_protecao" id="legal_justification" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-auto align-self-center">
                            <div class="form-check">
                                <input name="compartilhamento_dados" class="form-check-input" type="checkbox" value="1"
                                       id="data_sharing">
                                <label class="form-check-label" for="data_sharing">
                                    Compartilhamento de dados
                                </label>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="risk_analysis-tab-pane" role="tabpanel" aria-labelledby="risk_analysis-tab"
                     tabindex="0">
                    <div class="row mb-3">
                        <div class="col">
                            <label for="goal" class="form-label">Resultado da análise de risco</label>
                            <textarea name="resultado_analise_risco" id="goal" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <label for="legal_justification" class="form-label">Tempo de retenção dos dados</label>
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
                            <label for="legal_base" class="form-label">Recursos para mitigar/eliminar o risco de acesso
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
                <div class="tab-pane" id="general-tab-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
                    <div class="row mb-3">
                        <div class="col">
                            <label for="goal" class="form-label">Justificativa para retenção</label>
                            <textarea name="justificativa_retencao" id="goal" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col">
                            <label for="legal_base" class="form-label">Grau de classificação da confidencialidade do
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
                                <input name="dados_rastreaveis_via_sistema" class="form-check-input" type="checkbox"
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
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

    function updateFilters() {
        const data = $('#data_mapping_search').serialize();
        $.ajax({
            url: '<?= url_to('processual_structure.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: data,
            beforeSend: function () {
                $('#data_mapping_search .form-select, #clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#data_mapping_search [name="' + key + '"]').html($(value).html());
                });
            },
            complete: function () {
                $('#data_mapping_search .form-select, #clearFilter').prop('disabled', false);
            }
        });
    }

    function editDataMapping() {
        $.ajax({
            url: '<?= url_to('processual_structure.data_mapping_edit') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                process_id: $('#process').val()
            },
            beforeSend: function () {
                $('#form_data_mapping')[0].reset();
                $('#form_data_mapping').find('input, select, textarea').removeClass('is-invalid');
                $('#form_data_mapping').find('div.invalid-feedback').html('');
                $('#form_data_mapping.form-group').removeClass('has-error');
                $('#form_data_mapping .help-block').empty();
                // $('#edit_data_mapping').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Carregando dados...').attr('disabled', true);
                // $('#save_data_mapping, #delete_data_mapping').prop('disabled', true);
                $('#save_data_mapping, #delete_data_mapping').prop('disabled', true);
            },
            success: function (json) {
                $('#form_data_mapping [name="id_processo"]').val($('#process').val());
                $.each(json, function (key, value) {
                    if ($('#form_data_mapping [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_data_mapping [name="' + key + '"]').val(value);
                    } else {
                        $('#form_data_mapping [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
            },
            complete: function () {
                // $('#edit_data_mapping').html('<i class="fa fa-edit"></i> Editar dados').attr('disabled', false);
                $('#save_data_mapping, #delete_data_mapping').prop('disabled', $('#process').val().length === 0);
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
                $('#alert').html('');
                $('#form_data_mapping').find('input, select, textarea').removeClass('is-invalid');
                $('#form_data_mapping').find('div.invalid-feedback').html('');
                $('#save_data_mapping').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando dados...').attr('disabled', true);
                $('#edit_data_mapping, #delete_data_mapping').prop('disabled', true);
            },
            success: function (json) {
                if (json.message !== null && json.message !== undefined) {
                    $('#alert').html('<div class="alert alert-success"><i class="fa fa-circle-check"></i> ' + json.message + '</div>').hide().slideDown('slow').delay(3000).slideUp('slow');
                }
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
                $('#edit_data_mapping, #delete_data_mapping').prop('disabled', false);
                $('#save_data_mapping').html('<i class="fa fa-save"></i> Salvar dados').attr('disabled', false);
            }
        });
    }


    function deleteDataMapping() {
        confirmDeletion('Deseja limpar o mapa de dados atual?', () => {
            const url = ('<?= url_to('processual_structure.data_mapping_delete', 0) ?>').replace('0', $('#process').val());
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                beforeSend: function () {
                    $('#alert').html('');
                    $('#edit_data_mapping, #save_data_mapping').prop('disabled', true);
                    $('#delete_data_mapping').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Limpando dados...').attr('disabled', true);
                },
                success: function (json) {
                    $('#form_data_mapping')[0].reset();
                    $('#form_data_mapping [name="id_processo"]').val($('#process').val());
                    $('#form_data_mapping').find('input, select, textarea').removeClass('is-invalid');
                    $('#form_data_mapping').find('div.invalid-feedback').html('');
                    if (json.message !== null && json.message !== undefined) {
                        $('#alert').html('<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' + json.message + '</div>').hide().slideDown('slow').delay(3000).slideUp('slow');
                    }
                },
                complete: function () {
                    $('#edit_data_mapping, #save_data_mapping').prop('disabled', false);
                    $('#delete_data_mapping').html('<i class="fa fa-delete-left"></i> Limpar dados').attr('disabled', true);
                },
            });
        })
    }

</script>
<?= $this->endSection() ?>
