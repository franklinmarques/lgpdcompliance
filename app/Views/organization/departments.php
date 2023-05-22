<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Estrutura de Unidades e Departamental</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end mb-5">
            <div class="col-auto">
                <button id="new_map" onclick="addUnit()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Unidade
                </button>
            </div>
            <div class="col-4">
                <label for="search_unit_id" class="form-label">Selecionar unidade</label>
                <select id="search_unit_id" name="unit_id" class="form-select" onchange="tableUnit.draw()">
                    <option value="">Todas</option>
                </select>
            </div>
            <div class="col-4">
                <label for="search_department_id" class="form-label">Selecionar departamento</label>
                <select id="search_department_id" name="department_id" class="form-select" onchange="tableUnit.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>
        <div class="row-col">
            <label class="control-label">Exibir: </label>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_description" type="checkbox" value="4">
                <label class="form-check-label" for="search_standard_description">Ref. gestão de ameaça?</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_standard_mandatory_classification" type="checkbox"
                       value="5">
                <label class="form-check-label" for="search_standard_mandatory_classification">Aplicada gestão de
                    ameaças?</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input toggle-vis" id="search_legislative_norm" type="checkbox" value="6">
                <label class="form-check-label" for="search_legislative_norm">Tipo de ameaça</label>
            </div>
        </div>
        <table id="table_unit" class="table table-bordered table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th colspan="2" class="text-center">Unidade</th>
                <th colspan="2" class="text-center">Departamento</th>
                <th colspan="2" class="text-center">Área</th>
                <th colspan="2" class="text-center">Setor</th>
            </tr>
            <tr class="mt-3">
                <th>Nome</th>
                <th>Ações</th>
                <th>Nome</th>
                <th>Ações</th>
                <th>Nome</th>
                <th>Ações</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_unit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Nova unidade</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_unit" class="row">
                    <div class="col mb-3">
                        <label for="unit_name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input id="unit_name" name="nome" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="unit_responsible_compliance" class="form-label">Responsável compliance</label>
                        <input id="unit_responsible_compliance" name="responsavel_compliance" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="unit_responsible_security" class="form-label">Responsável segurança</label>
                        <input id="unit_responsible_security" name="responsavel_seguranca" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveUnit" onclick="saveUnit()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_department" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Novo departamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_department" class="row">
                    <input type="hidden" name="id_unidade">
                    <div class="row">
                        <label for="department_unit_name" class="col-auto col-form-label">Unidade:</label>
                        <div class="col g-0">
                            <input id="department_unit_name" name="nome_unidade" readonly
                                   class="form-control-plaintext">
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="col mb-3">
                        <label for="department_name" class="form-label">Nome do departamento <i
                                    class="text-danger">*</i></label>
                        <input id="department_name" name="nome" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_responsible_compliance" class="form-label">Responsável compliance</label>
                        <input id="department_responsible_compliance" name="responsavel_compliance" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_responsible_security" class="form-label">Responsável segurança</label>
                        <input id="department_responsible_security" name="responsavel_seguranca" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDepartment" onclick="saveDepartment()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_area" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar área</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_area" class="row">
                    <input type="hidden" name="id_departamento">
                    <div class="row">
                        <label for="area_unit_name" class="col-auto col-form-label">Unidade:</label>
                        <div class="col g-0">
                            <input id="area_unit_name" name="nome_unidade" readonly class="form-control-plaintext">
                        </div>
                    </div>
                    <div class="row">
                        <label for="area_department_name" class="col-auto col-form-label">Departamento:</label>
                        <div class="col g-0">
                            <input id="area_department_name" name="nome_departamento" readonly
                                   class="form-control-plaintext">
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="col mb-3">
                        <label for="area_name" class="form-label">Nome da área <i class="text-danger">*</i></label>
                        <input id="area_name" name="nome" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="area_responsible_compliance" class="form-label">Responsável compliance</label>
                        <input id="area_responsible_compliance" name="responsavel_compliance" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="area_responsible_security" class="form-label">Responsável segurança</label>
                        <input id="area_responsible_security" name="responsavel_seguranca" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveArea" onclick="saveArea()">Salvar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_sector" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar setor</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_sector" class="row">
                    <input type="hidden" name="id_area">
                    <div class="row">
                        <label for="sector_unit_name" class="col-auto col-form-label">Unidade:</label>
                        <div class="col g-0">
                            <input id="sector_unit_name" name="nome_unidade" readonly class="form-control-plaintext">
                        </div>
                    </div>
                    <div class="row">
                        <label for="sector_department_name" class="col-auto col-form-label">Departamento:</label>
                        <div class="col g-0">
                            <input id="sector_department_name" name="nome_departamento" readonly
                                   class="form-control-plaintext">
                        </div>
                    </div>
                    <div class="row">
                        <label for="sector_area_name" class="col-auto col-form-label">Área:</label>
                        <div class="col g-0">
                            <input id="sector_area_name" name="nome_area" readonly class="form-control-plaintext">
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="col mb-3">
                        <label for="sector_name" class="form-label">Nome do setor <i class="text-danger">*</i></label>
                        <input id="sector_name" name="nome" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="sector_responsible_compliance" class="form-label">Responsável compliance</label>
                        <input id="sector_responsible_compliance" name="responsavel_compliance" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="sector_responsible_security" class="form-label">Responsável segurança</label>
                        <input id="sector_responsible_security" name="responsavel_seguranca" type="text"
                               class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveSector" onclick="saveSector()">Salvar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let unitId = '';
    let departmentId = '';
    let areaId = '';
    let sectorId = '';

    const modalUnit = new bootstrap.Modal(document.getElementById('modal_unit'));
    const modalDepartment = new bootstrap.Modal(document.getElementById('modal_department'));
    const modalArea = new bootstrap.Modal(document.getElementById('modal_area'));
    const modalSector = new bootstrap.Modal(document.getElementById('modal_sector'));

    const tableUnit = new DataTable('#table_unit', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        rowsGroup: [1, 0, 3, 2, 5, 4, 7, 6],
        ajax: {
            url: '<?= url_to('organization_departments.list') ?>',
            type: 'POST',
            data: d => {
                d.unit_id = $('#search_unit_id').val();
                d.department_id = $('#search_department_id').val();
                return d;
            },
            dataSrc: json => {
                $('#search_unit_id').html($(json.units).html());
                $('#search_department_id').html($(json.departments).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '25%',
                targets: [0, 2, 4, 6]
            },
            {
                className: 'text-nowrap',
                targets: [-1, -3, -5, -7],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addUnit() {
        save_method = 'add';
        $('#form_unit')[0].reset();
        clearErrors('#form_unit');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalUnit.show();
        $('#modal_unit .modal-title').text('Nova unidade');
        $('#modal_unit .combo_nivel1').hide();
    }

    function addDepartment(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_department')[0].reset();
                $('#form_department [name="id"]').val('');
                clearErrors('#form_department');
                $('#form_department .form-group').removeClass('has-error');
                $('#form_department .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_department [name="' + key + '"]').val(value);
                });
                unitId = json.id_unidade;
                $('#modal_department .modal-title').text('Novo departamento');
                modalDepartment.show();
            }
        });
    }

    function addArea(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_area')[0].reset();
                $('#form_area [name="id"]').val('');
                clearErrors('#form_area');
                $('#form_area .form-group').removeClass('has-error');
                $('#form_area .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_area [name="' + key + '"]').val(value);
                });
                departmentId = json.id_departamento;
                $('#modal_area .modal-title').text('Nova área');
                modalArea.show();
            }
        });
    }

    function addSector(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_sector')[0].reset();
                $('#form_sector [name="id"]').val('');
                clearErrors('#form_sector');
                $('#form_sector .form-group').removeClass('has-error');
                $('#form_sector .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_sector [name="' + key + '"]').val(value);
                });
                areaId = json.id_area;
                $('#modal_sector .modal-title').text('Novo setor');
                modalSector.show();
            }
        });
    }

    function editUnit(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_unit')[0].reset();
                clearErrors('#form_unit');
                $('#form_unit.form-group').removeClass('has-error');
                $('#form_unit .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_unit [name="' + key + '"]').val(value);
                });
                unitId = json.id;
                $('#modal_unit .modal-title').text('Edição de unidade');
                modalUnit.show();
            }
        });
    }

    function editDepartment(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_department')[0].reset();
                clearErrors('#form_department');
                $('#form_department.form-group').removeClass('has-error');
                $('#form_department .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_department [name="' + key + '"]').val(value);
                });
                departmentId = json.id;
                $('#modal_department .modal-title').text('Edição de departamento');
                modalDepartment.show();
            }
        });
    }

    function editArea(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_area')[0].reset();
                clearErrors('#form_area');
                $('#form_area.form-group').removeClass('has-error');
                $('#form_area .help-block').empty();
            },
            success: json => {
                $('#area_department').html($(json.departments).html());
                $.each(json, (key, value) => {
                    $('#form_area [name="' + key + '"]').val(value);
                });
                $('#modal_area .modal-title').text('Edição de área');
                areaId = json.id;
                modalArea.show();
            }
        });
    }

    function editSector(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_sector')[0].reset();
                clearErrors('#form_sector');
                $('#form_sector.form-group').removeClass('has-error');
                $('#form_sector .help-block').empty();
            },
            success: json => {
                $('#sector_department').html($(json.departments).html());
                $('#sector_area').html($(json.areas).html());
                $.each(json, (key, value) => {
                    $('#form_sector [name="' + key + '"]').val(value);
                });
                $('#modal_sector .modal-title').text('Edição de setor');
                sectorId = json.id;
                modalSector.show();
            }
        });
    }

    function saveUnit() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_departments.create_unit') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_departments.update_unit', 0) ?>').replace('0', unitId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_unit').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_unit');
                $('#btnSaveUnit').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalUnit.hide();
                tableUnit.draw();
            },
            error: event => {
                showErrors('#form_unit', event)
            },
            complete: () => {
                $('#btnSaveUnit').text('Salvar').attr('disabled', false)
            }
        });
    }

    function saveDepartment() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_departments.create_department') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_departments.update_department', 0) ?>').replace('0', departmentId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_department').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_department');
                $('#btnSaveDepartment').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalDepartment.hide();
                tableUnit.draw();
            },
            error: event => {
                showErrors('#form_department', event)
            },
            complete: () => {
                $('#btnSaveDepartment').text('Salvar').attr('disabled', false)
            }
        });
    }

    function saveArea() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_departments.create_area') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_departments.update_area', 0) ?>').replace('0', areaId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_area').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_area');
                $('#btnSaveArea').text('Salvando...').attr('disabled', true);
            },
            success: json => {
                modalArea.hide();
                tableUnit.draw();
            },
            error: event => {
                showErrors('#form_area', event)
            },
            complete: () => {
                $('#btnSaveArea').text('Salvar').attr('disabled', false)
            }
        });
    }

    function saveSector() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_departments.create_sector') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_departments.update_sector', 0) ?>').replace('0', sectorId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_sector').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_sector');
                $('#btnSaveSetor').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalSector.hide();
                tableUnit.draw();
            },
            error: event => {
                showErrors('#form_sector', event)
            },
            complete: () => {
                $('#btnSaveSetor').text('Salvar').attr('disabled', false)
            }
        });
    }

    function deleteUnit(url, label) {
        confirmDeletion('Deseja remover a unidade "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableUnit.draw();
                }
            });
        })
    }

    function deleteDepartment(url, label) {
        confirmDeletion('Deseja remover o departamento "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableUnit.draw();
                }
            });
        })
    }

    function deleteArea(url, label) {
        confirmDeletion('Deseja remover a área "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableUnit.draw();
                }
            });
        })
    }

    function deleteSector(url, label) {
        confirmDeletion('Deseja remover o setor "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableUnit.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
