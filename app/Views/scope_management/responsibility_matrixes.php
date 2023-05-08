<?php
/**
 * @var array $classifications
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Matriz de Responsabilidades</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Matriz de Responsabilidades</h5>
        <div class="row align-items-end">
            <div class="col-auto my-3" id="standard_add_button">
                <button id="new_standard" class="btn btn-primary" onclick="addResponsibilityMatrix()"><i
                        class="fa fa-plus"></i> Novo item
                </button>
            </div>
            <div class="col mb-3">
                <label for="search_standard" class="form-label">Política (lei/norma)</label>
                <select id="search_standard" name="nome" class="form-select" onchange="tableResponsibilityMatrix.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col mb-3">
                <label for="search_activity" class="form-label">Atividade</label>
                <select id="search_activity" name="nome" class="form-select" onchange="tableResponsibilityMatrix.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col mb-3">
                <label for="search_commitee" class="form-label">Comitê</label>
                <select id="search_commitee" name="nome" class="form-select" onchange="tableResponsibilityMatrix.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>
        <div class="row-col mb-2">
            <label class="control-label">Exibir: </label>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="toggle_vis_classification" type="checkbox" value="3">
                <label class="form-check-label" for="toggle_vis_classification">Classificação</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="toggle_vis_commitee" type="checkbox" value="4">
                <label class="form-check-label" for="toggle_vis_commitee">Comitê</label>
            </div>
            <label class="control-label">RACIS: </label>
            <div class="form-check form-check-inline" title="Responsável">
                <input class="form-check-input toggle-vis" id="toggle_vis_responsible" type="checkbox" value="5">
                <label class="form-check-label" for="toggle_vis_responsible">R</label>
            </div>
            <div class="form-check form-check-inline" title="Aprovador/autoridade">
                <input class="form-check-input toggle-vis" id="toggle_vis_approved_authority" type="checkbox" value="6">
                <label class="form-check-label" for="toggle_vis_approved_authority">A</label>
            </div>
            <div class="form-check form-check-inline" title="Consultado">
                <input class="form-check-input toggle-vis" id="toggle_vis_consulted" type="checkbox" value="7">
                <label class="form-check-label" for="toggle_vis_consulted">C</label>
            </div>
            <div class="form-check form-check-inline" title="Informado">
                <input class="form-check-input toggle-vis" id="toggle_vis_informed" type="checkbox" value="8">
                <label class="form-check-label" for="toggle_vis_informed">I</label>
            </div>
            <div class="form-check form-check-inline" title="Suporte">
                <input class="form-check-input toggle-vis" id="toggle_vis_support" type="checkbox" value="9">
                <label class="form-check-label" for="toggle_vis_support">S</label>
            </div>
        </div>
        <table id="table_responsibility_matrix" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Área</th>
                <th>Política (lei/norma)</th>
                <th>Atividade</th>
                <th>Classificação</th>
                <th>Comitê responsável</th>
                <th>R</th>
                <th>A</th>
                <th>C</th>
                <th>I</th>
                <th>S</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_responsibility_matrix" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar nova atividade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_responsibility_matrix" class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label for="group_id" class="form-label">Filtrar por grupo</label>
                        <select id="group_id" name="id_grupo" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="unit_id" class="form-label">Filtrar por unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="department_id" class="form-label">Filtrar por departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="area_id" class="form-label">Filtrar por área</label>
                        <select id="area_id" name="id_area" class="form-select" onchange="getStructures()">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select id="sector_id" name="id_setor" class="form-select">
                            <option value="">Selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="standard_id" class="form-label">Política (lei/norma)</label>
                        <select id="standard_id" name="id_norma" class="form-select">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md mb-3">
                        <label for="activity" class="form-label">Atividade</label>
                        <textarea id="activity" name="atividade" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="classification" class="form-label">Classificação</label>
                        <?= form_dropdown('classificacao', $classifications, '', 'id="classification" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <label for="commitee_id" class="form-label">Comitê responsável</label>
                        <select id="commitee_id" name="id_comite" class="form-select">
                            <option value="">Todos</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveResponsibilityMatrix" onclick="saveResponsibilityMatrix()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_assignments" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Gerenciar atribuições</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_assignments" class="row">
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="responsible-tab" data-bs-toggle="tab" data-bs-target="#responsible-tab-pane" type="button" role="tab" aria-controls="responsible-tab-pane" aria-selected="true">Responsável</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="approved_authority-tab" data-bs-toggle="tab" data-bs-target="#approved_authority-tab-pane" type="button" role="tab" aria-controls="papproved_authority-tab-pane" aria-selected="false">Aprovador/autoridade</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="consulted-tab" data-bs-toggle="tab" data-bs-target="#consulted-tab-pane" type="button" role="tab" aria-controls="consulted-tab-pane" aria-selected="false">Consultado</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="informed-tab" data-bs-toggle="tab" data-bs-target="#informed-tab-pane" type="button" role="tab" aria-controls="informed-tab-pane" aria-selected="false">Informado</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="support-tab" data-bs-toggle="tab" data-bs-target="#support-tab-pane" type="button" role="tab" aria-controls="support-tab-pane" aria-selected="false">Suporte</button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="responsible-tab-pane" role="tabpanel" aria-labelledby="responsible-tab" tabindex="0">
                        <select id="user_responsible" name="responsavel[]" multiple class="form-control demo2"></select>
                    </div>
                    <div class="tab-pane fade" id="approved_authority-tab-pane" role="tabpanel" aria-labelledby="approved_authority-tab" tabindex="0">
                        <select id="user_approved_authority" name="aprovador_autoridade[]" multiple class="form-control demo2"></select>
                    </div>
                    <div class="tab-pane fade" id="consulted-tab-pane" role="tabpanel" aria-labelledby="consulted-tab" tabindex="0">
                        <select id="user_consulted" name="consultado[]" multiple class="form-control demo2"></select>
                    </div>
                    <div class="tab-pane fade" id="informed-tab-pane" role="tabpanel" aria-labelledby="informed-tab" tabindex="0">
                        <select id="user_informed" name="informado[]" multiple class="form-control demo2"></select>
                    </div>
                    <div class="tab-pane fade" id="support-tab-pane" role="tabpanel" aria-labelledby="support-tab" tabindex="0">
                        <select id="user_support" name="suporte[]" multiple class="form-control demo2"></select>
                    </div>
                </div>





                    <!--<div class="row-col mb-3">
                        <div class="form-check form-check-inline" title="Responsável">
                            <input for="responsible" class="form-check-input" type="checkbox" value="1">
                            <label id="responsible" class="form-check-label" name="responsavel">Responsável</label>
                        </div>
                        <div class="form-check form-check-inline" title="Responsável">
                            <input for="approved_authority" class="form-check-input" type="checkbox" value="1">
                            <label id="approved_authority" class="form-check-label" name="aprovador_autoridade">Aprovador/autoridade</label>
                        </div>
                        <div class="form-check form-check-inline" title="Responsável">
                            <input for="consulted" class="form-check-input" type="checkbox" value="1">
                            <label id="consulted" class="form-check-label" name="consultado">Consultado</label>
                        </div>
                        <div class="form-check form-check-inline" title="Responsável">
                            <input for="informed" class="form-check-input" type="checkbox" value="1">
                            <label id="informed" class="form-check-label" name="informado">Informado</label>
                        </div>
                        <div class="form-check form-check-inline" title="Responsável">
                            <input for="support" class="form-check-input" type="checkbox" value="1">
                            <label id="support" class="form-check-label" name="suporte">Suporte</label>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <select id="user_id" name="id_usuario[]" multiple class="form-control demo2"></select>
                        <div class="invalid-feedback"></div>
                    </div>-->
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnDeleteAssignments" onclick="deleteAssignments()">Limpar
                </button>
                <button type="button" class="btn btn-success" id="btnSaveAssignments" onclick="saveAssignments()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let responsibilityMatrixId = '';
    let assignmentId = '';

    const modalResponsibilityMatrix = new bootstrap.Modal(document.getElementById('modal_responsibility_matrix'));
    const modalAssignments = new bootstrap.Modal(document.getElementById('modal_assignments'));

    const demo1 = $('.demo2').bootstrapDualListbox({
            filterPlaceHolder: 'Filtrar',
            moveOnSelect: false,
            preserveSelectionOnMove: 'moved',
            nonSelectedListLabel: 'Colaboradores disponíveis',
            selectedListLabel: 'Colaboradores alocados',
            helperSelectNamePostfix: false,
            selectorMinimalHeight: 172,
            infoText: false
        });

    const tableResponsibilityMatrix = new DataTable('#table_responsibility_matrix', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('responsibility_matrixes.list') ?>',
            type: 'POST',
            data: d => {
               d.standard_id = $('#search_standard').val();
               d.activity = $('#search_activity').val();
               d.commitee_id = $('#search_commitee').val();
               return d;
            },
            dataSrc: json => {
                $('#search_standard').html($(json.standards).html());
                $('#search_activity').html($(json.activities).html());
                $('#search_commitee').html($(json.commitees).html());
                return json.data;
            }
        },
        rowsGroup: [4, 0, 1, 2, 3, 6, 4, 5],
        columnDefs: [
            {
                width: '16%',
                targets: [2]
            },
            {
                width: '14%',
                targets: [0, 3, 4 , 5, 6, 7]
            },
            {
                visible: false,
                targets: [3, 4, 5, 6, 7, 8, 9]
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
        tableResponsibilityMatrix.column(this.value).visible(this.checked);
    });

    function addResponsibilityMatrix() {
        $.ajax({
            url: '<?= url_to('responsibility_matrixes.new', 0) ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_responsibility_matrix')[0].reset();
                $('#form_responsibility_matrix').find('input, select, textarea').removeClass('is-invalid');
                $('#form_responsibility_matrix').find('div.invalid-feedback').html('');
                $('#form_responsibility_matrix.form-group').removeClass('has-error');
                $('#form_responsibility_matrix .help-block').empty();
            },
            success: json => {
                $('#group_id').html($(json.groups).html());
                $('#standard_id').html($(json.standards).html());
                $('#commitee_id').html($(json.commitees).html());
                responsibilityMatrixId = '';
                $('#modal_responsibility_matrix .modal-title').text('Adicionar nova atividade');
                modalResponsibilityMatrix.show();
            }
        });
    }

    function editResponsibilityMatrix(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_responsibility_matrix')[0].reset();
                $('#form_responsibility_matrix').find('input, select, textarea').removeClass('is-invalid');
                $('#form_responsibility_matrix').find('div.invalid-feedback').html('');
                $('#form_responsibility_matrix.form-group').removeClass('has-error');
                $('#form_responsibility_matrix .help-block').empty();
            },
            success: json => {
                responsibilityMatrixId = json.id;
                $.each(json, (key, value) => {
                    $('#form_responsibility_matrix [name="' + key + '"]').val(value);
                });
                $('#group_id').html($(json.groups).html());
                $('#unit_id').html($(json.units).html());
                $('#department_id').html($(json.departments).html());
                $('#area_id').html($(json.areas).html());
                $('#sector_id').html($(json.sectors).html());
                $('#standard_id').html($(json.standards).html());
                $('#commitee_id').html($(json.commitees).html());
                $('#modal_responsibility_matrix .modal-title').text('Editar atividade');
                modalResponsibilityMatrix.show();
            }
        });
    }

    function getStructures() {
        $.ajax({
            url: '<?= url_to('responsibility_matrixes.get_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                id_grupo: $('#group_id').val(),
                id_unidade: $('#unit_id').val(),
                id_departamento: $('#department_id').val(),
                id_area: $('#area_id').val(),
                id_setor: $('#sector_id').val(),
            },
            beforeSend: () => { $('#group_id, #unit_id, #department_id, #area_id, #sector_id').prop('disabled', true) },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_responsibility_matrix select[name="' + key + '"]').html($(value).html());
                });
            },
            complete: () => { $('#group_id, #unit_id, #department_id, #area_id, #sector_id').prop('disabled', false) }
        });
    }

    function setAssignments(id) {
        $.ajax({
            url: ('<?= url_to('responsibility_matrixes.set_assignments', 0) ?>').replace('0', id),
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_assignments')[0].reset();
                $('#form_assignments [name="id"]').val('');
                $('#form_assignments').find('input, select, textarea').removeClass('is-invalid');
                $('#form_assignments').find('div.invalid-feedback').html('');
                $('#form_assignments.form-group').removeClass('has-error');
                $('#form_assignments .help-block').empty();
                $('#modal_assignments .combo_nivel1').hide();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#' + key).html($(value).html());
                });
                demo1.bootstrapDualListbox('refresh', true);
                modalAssignments.show();
                responsibilityMatrixId = id;
            }
        });
    }

    function saveResponsibilityMatrix() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('responsibility_matrixes.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('responsibility_matrixes.update', 0) ?>').replace('0', responsibilityMatrixId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_responsibility_matrix').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#form_responsibility_matrix').find('input, select, textarea').removeClass('is-invalid');
                $('#form_responsibility_matrix').find('div.invalid-feedback').html('');
                $('#btnSaveResponsibilityMatrix').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalResponsibilityMatrix.hide();
                tableResponsibilityMatrix.draw();
            },
            error: event => {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_responsibility_matrix').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_responsibility_matrix').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: () => { $('#btnSaveResponsibilityMatrix').text('Salvar').attr('disabled', false) }
        });
    }

    function saveAssignments() {
        $.ajax({
            url: ('<?= url_to('responsibility_matrixes.save_assignments', 0) ?>').replace('0', responsibilityMatrixId),
            type: 'POST',
            data: $('#form_assignments').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#form_assignments').find('input, select, textarea').removeClass('is-invalid');
                $('#form_assignments').find('div.invalid-feedback').html('');
                $('#btnSaveAssignments').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalAssignments.hide();
                tableResponsibilityMatrix.draw();
            },
            error: event => {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_assignments').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_assignments').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: () => { $('#btnSaveAssignments').text('Salvar').attr('disabled', false) }
        });
    }


    function deleteResponsibilityMatrix(url, label) {
        confirmDeletion('Deseja remover o item "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableResponsibilityMatrix.draw() }
            });
        })
    }

    function deleteAssignments() {
        confirmDeletion('Deseja limpar as atribuições ao item "' + responsibilityMatrixId + '"?', () => {
            $.ajax({
                url: ('<?= url_to('responsibility_matrixes.delete_assignments', 0) ?>').replace('0', responsibilityMatrixId),
                type: 'DELETE',
                dataType: 'json',
                beforeSend: () => {
                    clearErrors('#form_assignments');
                    $('#btnSaveAssignment, #btnDeleteAssignment').attr('disabled', true);
                    $('#btnDeleteAssignment').text('Limpando...');
                },
                success: () => { modalAssignments.hide() },
                complete: () => {
                    $('#btnSaveAssignment, #btnDeleteAssignment').attr('disabled', false);
                    $('#btnDeleteAssignment').text('Limpar');
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
