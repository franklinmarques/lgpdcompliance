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
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Estrutura Normativa/Legal</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-auto my-3" id="standard_add_button">
                <button id="new_standard" class="btn btn-primary" onclick="addStandard()"><i
                            class="fa fa-plus"></i> Norma/lei
                </button>
            </div>
            <div class="col-4 mb-3">
                <label for="search_standard_name" class="form-label fw-bold">Selecionar norma/lei</label>
                <select id="search_standard_name" name="nome" class="form-select" onchange="tableStandard.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col-auto my-3" id="standard_add_button">
                <button id="print_standard" class="btn btn-primary" onclick="addStandard()"><i
                            class="fa fa-print"></i> Imprimir
                </button>
            </div>
        </div>
        <div class="row-col mb-3">
            <label class="control-label">Exibir: </label>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_description" type="checkbox" value="1">
                <label class="form-check-label" for="search_standard_description">Descritivo da norma/lei</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_mandatory_classification" type="checkbox"
                       value="2">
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
                <th colspan="5" class="text-center">Norma/lei</th>
                <th colspan="2" class="text-center">Requisito da norma/lei</th>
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
                        <input id="standard_name" name="nome" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="standard_description" class="form-label">Descrição</label>
                        <textarea id="standard_description" name="descricao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_id" class="form-label">Departamento responsável <i
                                    class="text-danger">*</i></label>
                        <select id="department_id" name="id_departamento_responsavel" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col">
                        <div class="form-check">
                            <input id="standard_mandatory_classification" name="classificacao_obrigatoria"
                                   class="form-check-input" type="checkbox" value="1">
                            <label for="standard_mandatory_classification" class="form-check-label">
                                Classificação obrigatória?
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input id="legislative_norm" name="norma_legislativa" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="legislative_norm" class="form-check-label">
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
                        <label for="requirement_name" class="form-label">Requisito <i class="text-danger">*</i></label>
                        <input id="requirement_name" name="nome" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="requirement_standard_id" class="form-label">Norma/lei <i
                                    class="text-danger">*</i></label>
                        <select id="requirement_standard_id" name="id_norma" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="number" class="form-label">Código do requisito <i class="text-danger">*</i></label>
                        <input id="number" name="numero" class="form-control" value="">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="requirement_details" class="form-label">Detalhes do requisito</label>
                        <textarea id="requirement_details" name="detalhes" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row-col mb-3">
                        <div class="form-check">
                            <input id="requirement_mandatory_classification" name="classificacao_obrigatoria"
                                   class="form-check-input" type="checkbox" value="1">
                            <label for="requirement_mandatory_classification" class="form-check-label">
                                Classificação obrigatória
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input id="applicable_control" name="controle_aplicavel" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="applicable_control" class="form-check-label">
                                Classificação controle aplicável
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-check">
                            <input id="applicable_registration" name="registro_aplicavel" class="form-check-input"
                                   type="checkbox" value="1">
                            <label for="applicable_registration" class="form-check-label">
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
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('normative_legal_structure.list') ?>',
            type: 'POST',
            data: d => {
                d.standard_id = $('#search_standard_name').val();
                return d;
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
                width: '1%',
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
        $.ajax({
            url: '<?= url_to('normative_legal_structure.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_standard')[0].reset();
                clearErrors('#form_standard');
                $('#form_standard.form-group').removeClass('has-error');
                $('#form_standard .help-block').empty();
            },
            success: json => {
                standardId = '';
                $('#department_id').html($(json.id_departamento_responsavel).html());
                $('#modal_standard .modal-title').text('Nova norma/lei');
                modalStandard.show();
            }
        });
    }

    function addRequirement(id) {
        $.ajax({
            url: ('<?= url_to('normative_legal_structure.new_requirement', 0) ?>').replace('0', id),
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_requirement')[0].reset();
                $('#form_requirement [name="id"]').val('');
                clearErrors('#form_requirement');
                $('#form_requirement.form-group').removeClass('has-error');
                $('#form_requirement .help-block').empty();
                $('#modal_requirement .combo_nivel1').hide();
                $('#modal_requirement .modal-title').text('Novo requisito');
            },
            success: json => {
                $('#requirement_standard_id').html($(json.id_norma).html());
                standardId = id;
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
                clearErrors('#form_standard');
                $('#form_standard.form-group').removeClass('has-error');
                $('#form_standard .help-block').empty();
            },
            success: json => {
                standardId = json.id;
                $.each(json, (key, value) => {
                    if (key === 'dropdowns') {
                        $.each(value, (field, dropdown) => {
                            $('#form_standard [name="' + field + '"]').html($(dropdown).html());
                        });
                    } else if ($('#form_standard [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_standard [name="' + key + '"]').val(value);
                    } else {
                        $('#form_standard [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#standard_id').html($(json.standards).html());
                $('#modal_standard .modal-title').text('Edição de norma/lei');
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
                clearErrors('#form_requirement');
                $('#form_requirement.form-group').removeClass('has-error');
                $('#form_requirement .help-block').empty();
            },
            success: json => {
                requirementId = json.id;
                $.each(json, (key, value) => {
                    if (key === 'dropdowns') {
                        $.each(value, (field, dropdown) => {
                            $('#form_requirement [name="' + field + '"]').html($(dropdown).html());
                        });
                    } else if ($('#form_requirement [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_requirement [name="' + key + '"]').val(value);
                    } else {
                        $('#form_requirement [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $('#modal_requirement .modal-title').text('Edição de requisito');
                modalRequirement.show();
            }
        });
    }

    function saveStandard() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('normative_legal_structure.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('normative_legal_structure.update', 0) ?>').replace('0', standardId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_standard').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_standard');
                $('#btnSaveStandard').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalStandard.hide();
                tableStandard.draw();
            },
            error: event => {
                showErrors('#form_standard', event);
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
            url = ('<?= url_to('normative_legal_structure.create_requirement', 0) ?>').replace('0', standardId);
            type = 'POST';
        } else {
            url = ('<?= url_to('normative_legal_structure.update_requirement', 0) ?>').replace('0', requirementId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_requirement').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_requirement');
                $('#btnSaveRequirement').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalRequirement.hide();
                tableStandard.draw();
            },
            error: event => {
                showErrors('#form_requirement', event);
            },
            complete: () => {
                $('#btnSaveRequirement').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteStandard(url, label) {
        confirmDeletion('Deseja remover a norma/lei "' + label + '"?', () => {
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
