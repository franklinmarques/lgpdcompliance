<?php
/**
 * @var array $departments
 * @var array $standards
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-briefcase"></i> Estrutura Normativa</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Estrutura Normativa</h5>
        <div class="row align-items-end">
            <div class="col-auto my-3" id="standard_add_button">
                <button id="new_standard" class="btn btn-primary" onclick="addStandard()"><i
                        class="fa fa-plus"></i> Nova norma
                </button>
            </div>
            <div class="col-4 mb-3">
                <label for="search_standard_name" class="form-label">Selecionar norma</label>
                <select id="search_standard_name" name="nome" class="form-select" onchange="tableStandard.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
        </div>
        <div class="row-col">
            <label class="control-label">Exibir: </label>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_description" type="checkbox" value="1">
                <label class="form-check-label" for="search_standard_description">Descritivo da norma</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_mandatory_classification" type="checkbox" value="2">
                <label class="form-check-label" for="search_standard_mandatory_classification">Classificação</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_legislative_norm" type="checkbox" value="3">
                <label class="form-check-label" for="search_legislative_norm">Norma legislativa</label>
            </div>
        </div>
        <table id="table_standards" class="table table-bordered table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th colspan="5" class="text-center">Norma</th>
                <th colspan="2" class="text-center">Requisito</th>
            <tr class="mt-3">
                <th>Nome</th>
                <th>Descritivo</th>
                <th>Classificação obrigatória?</th>
                <th>Norma legislativa?</th>
                <th class="text-center">Ações</th>
                <th>Nome</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_standard" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar norma</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_standard" class="row">
                    <div class="col-12 mb-3">
                        <label for="standard_name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input name="nome" id="standard_name" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="standard_description" class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" id="standard_description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_id" class="form-label">Departamento responsável <i
                                class="text-danger">*</i></label>
                        <?= form_dropdown('id_departamento_responsavel', ['' => 'selecione...'] + $departments, '', 'id="department_id" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input name="classificacao_obrigatoria" class="form-check-input" type="checkbox" value="1"
                                   id="standard_mandatory_classification">
                            <label class="form-check-label" for="standard_mandatory_classification">
                                Classificação obrigatória?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="norma_legislativa" class="form-check-input" type="checkbox" value="1"
                                   id="legislative_norm">
                            <label class="form-check-label" for="legislative_norm">
                                Norma legislativa?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveStandard" onclick="saveStandard()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_requirement" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar requerimento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_requirement" class="row">
                    <div class="col-12 mb-3">
                        <label for="requirement_name" class="form-label">Nome da norma <i class="text-danger">*</i></label>
                        <input name="nome" id="requirement_name" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="number" class="form-label">Código da norma <i class="text-danger">*</i></label>
                        <input name="numero" id="number" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="standard_id" class="form-label">Tipo de norma <i class="text-danger">*</i></label>
                        <?= form_dropdown('id_norma', ['' => 'selecione...'] + $standards, '', 'id="standard_id" class="form-select"'); ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="requirement_details" class="form-label">Detalhes</label>
                        <textarea name="detalhes" class="form-control" id="requirement_details"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <div class="form-check">
                            <input name="classificacao_obrigatoria" class="form-check-input" type="checkbox" value="1"
                                   id="requirement_mandatory_classification">
                            <label class="form-check-label" for="requirement_mandatory_classification">
                                Classificação obrigatória
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="controle_aplicavel" class="form-check-input" type="checkbox" value="1"
                                   id="applicable_control">
                            <label class="form-check-label" for="applicable_control">
                                Classificação controle aplicável
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input name="registro_aplicavel" class="form-check-input" type="checkbox" value="1"
                                   id="applicable_registration">
                            <label class="form-check-label" for="applicable_registration">
                                Classificação registro aplicável
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveRequirement" onclick="saveRequirement()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let standardId = '';
    let requirementId = '';

    const modalStandard = new bootstrap.Modal(document.getElementById('modal_standard'));
    const modalRequirement = new bootstrap.Modal(document.getElementById('modal_requirement'));

    const tableStandard = new DataTable('#table_standards', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('normative_structure.list_standards') ?>',
            type: 'POST',
            data: {
               standard_id: $('#search_standard_name').val()
            },
            dataSrc: json => {
                $('#search_standard_name').html($(json.standards).html());
                return json.data;
            }
        },
        rowsGroup: [4, 0, 1, 2, 3, 6, 4, 5],
        columnDefs: [
            {
                width: '30%',
                targets: [0, 5]
            },
            {
                width: '40%',
                targets: [1]
            },
            {
                visible: false,
                targets: [1, 2, 3]
            },
            {
                mRender: data => {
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
                targets: [-1, -3],
                orderable: false,
                searchable: false
            }
        ]
    });

    $('input.toggle-vis').on('click', function () {
        tableStandard.column(this.value).visible(this.checked);
    });

    function addStandard() {
        save_method = 'add';
        $('#form_standard')[0].reset();
        $('#form_standard').find('input, select, textarea').removeClass('is-invalid');
        $('#form_standard').find('div.invalid-feedback').html('');
        $('#form_standard.form-group').removeClass('has-error');
        $('#form_standard .help-block').empty();
        $('#modal_standard .modal-title').text('Adicionar nova norma');
        standardId = '';
        modalStandard.show();
    }

    function addRequirement(standardId) {
        $.ajax({
            url: '<?= url_to('normative_structure.new_requirement') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                standard_id: standardId
            },
            beforeSend: () => {
                save_method = 'add';
                $('#form_requirement')[0].reset();
                $('#form_requirement [name="id"]').val('');
                $('#form_requirement').find('input, select, textarea').removeClass('is-invalid');
                $('#form_requirement').find('div.invalid-feedback').html('');
                $('#form_requirement.form-group').removeClass('has-error');
                $('#form_requirement .help-block').empty();
                $('#modal_requirement .combo_nivel1').hide();
                $('#modal_requirement .modal-title').text('Adicionar novo requisito');
            },
            success: json => {
                $('#standard_id').html($(json.standards).html());
                requirementId = '';
                modalRequirement.show();
            }
        });
    }

    function editStandard(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_standard')[0].reset();
                $('#form_standard').find('input, select, textarea').removeClass('is-invalid');
                $('#form_standard').find('div.invalid-feedback').html('');
                $('#form_standard.form-group').removeClass('has-error');
                $('#form_standard .help-block').empty();
            },
            success: json => {
                standardId = json.id;
                $.each(json, (key, value) => {
                    if ($('#form_standard [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_standard [name="' + key + '"]').val(value);
                    } else {
                        $('#form_standard [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#standard_id').html($(json.standards).html());
                $('#modal_standard .modal-title').text('Editar norma');
                modalStandard.show();
            }
        });
    }

    function editRequirement(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_requirement')[0].reset();
                $('#form_requirement').find('input, select, textarea').removeClass('is-invalid');
                $('#form_requirement').find('div.invalid-feedback').html('');
                $('#form_requirement.form-group').removeClass('has-error');
                $('#form_requirement .help-block').empty();
            },
            success: json => {
                requirementId = json.id;
                $.each(json, (key, value) => {
                    if ($('#form_requirement [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_requirement [name="' + key + '"]').val(value);
                    } else {
                        $('#form_requirement [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_requirement .modal-title').text('Editar requisito');
                modalRequirement.show();
            }
        });
    }

    function saveStandard() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('normative_structure.create_standard') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('normative_structure.update_standard', 0) ?>').replace('0', standardId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_standard').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#form_standard').find('input, select, textarea').removeClass('is-invalid');
                $('#form_standard').find('div.invalid-feedback').html('');
                $('#btnSaveStandard').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalStandard.hide();
                tableStandard.draw();
            },
            error: event => {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_standard').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_standard').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: () => {
                $('#btnSaveStandard').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveRequirement() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('normative_structure.create_requirement') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('normative_structure.update_requirement', 0) ?>').replace('0', requirementId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_requirement').serialize(),
            dataType: 'json',
            beforeSend: () => {
                $('#form_requirement').find('input, select, textarea').removeClass('is-invalid');
                $('#form_requirement').find('div.invalid-feedback').html('');
                $('#btnSaveRequirement').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalRequirement.hide();
                tableStandard.draw();
            },
            error: event => {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_requirement').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_requirement').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: () => {
                $('#btnSaveRequirement').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteStandard(url, label) {
        confirmDeletion('Deseja remover a norma "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableStandard.draw();
                }
            });
        })
    }

    function deleteRequirement(url, label) {
        confirmDeletion('Deseja remover o requisito "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableStandard.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
