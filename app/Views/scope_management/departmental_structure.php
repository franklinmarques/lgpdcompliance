<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $cargo
 * @var array $funcao
 * @var array $versao
 * @var int $id_empresa
 * @var array $cargosReferencia
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 * @var array $respondentes
 */

use App\Cells\Modal as Buu;

?>

<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    .modal-dialog-centered {
        min-height: calc(115% - var(--bs-modal-margin) * 2);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Estrutura Departamental</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gerenciar estrutura organizacional</h5>
        <form id="busca" class="row align-items-end g-3 mt-3 mb-4">
            <div class="col">
                <label for="department" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('groups', $groups, '', 'id="groups" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('units', $units, '', 'id="units" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('departments', $departments, '', 'id="departments" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('areas', $areas, '', 'id="areas" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="clearFilters()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <nav>
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="nav_department-tab" data-bs-toggle="tab"
                            data-bs-target="#nav_department" type="button" role="tab" aria-controls="nav_department"
                            aria-selected="true">Departamentos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nav_area-tab" data-bs-toggle="tab" data-bs-target="#nav_area"
                            type="button"
                            role="tab" aria-controls="nav_area" aria-selected="false">Áreas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nav_sector-tab" data-bs-toggle="tab" data-bs-target="#nav_sector"
                            type="button" role="tab" aria-controls="nav_sector" aria-selected="false">Setores
                    </button>
                </li>
            </ul>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane show active" id="nav_department" role="tabpanel"
                 aria-labelledby="nav_department-tab" tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_department" class="btn btn-primary" onclick="addDepartment()" disabled><i
                            class="fa fa-plus"></i> Novo departamento
                    </button>
                </div>
                <table id="table_department" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th colspan="2" class="text-center">Departamento</th>
                        <th rowspan="2" class="text-center">Ações</th>
                    </tr>
                    <tr class="mt-3">
                        <th>Nome</th>
                        <th>Responsável</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="nav_area" role="tabpanel" aria-labelledby="nav_area-tab" tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_area" class="btn btn-primary" onclick="addArea()" disabled><i
                            class="fa fa-plus"></i> Nova área
                    </button>
                </div>
                <table id="table_area" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th colspan="2" class="text-center">Departamento</th>
                        <th colspan="2" class="text-center">Área</th>
                        <th rowspan="2" class="text-center">Ações</th>
                    </tr>
                    <tr class="mt-3">
                        <th>Nome</th>
                        <th>Responsável</th>
                        <th>Nome</th>
                        <th>Responsável</th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="nav_sector" role="tabpanel" aria-labelledby="nav_sector-tab" tabindex="0">
                <div class="row-cols-auto my-3">
                    <button id="new_sector" class="btn btn-primary" onclick="addSector()" disabled><i
                            class="fa fa-plus"></i> Novo setor
                    </button>
                </div>
                <table id="table_sector" class="table table-bordered table-sm mt-5 w-100">
                    <thead>
                    <tr class="mt-3">
                        <th colspan="2" class="text-center">Departamento</th>
                        <th colspan="2" class="text-center">Área</th>
                        <th colspan="2" class="text-center">Setor</th>
                        <th rowspan="2" class="text-center">Ações</th>
                    </tr>
                    <tr class="mt-3">
                        <th>Nome</th>
                        <th>Responsável</th>
                        <th>Nome</th>
                        <th>Responsável</th>
                        <th>Nome</th>
                        <th>Responsável</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_department" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar departamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_department" class="row">
                    <input type="hidden" name="id_unidade">
                    <div class="col mb-3">
                        <label for="department_name" class="form-label">Nome do departamento</label>
                        <input type="text" class="form-control" name="nome" id="department_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="department_responsible" class="form-label">Responsável</label>
                        <input type="text" class="form-control" name="responsavel" id="department_responsible">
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
                    <div class="col-12 mb-3">
                        <label for="area_name" class="form-label">Nome da área</label>
                        <input type="text" class="form-control" name="nome" id="area_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="area_responsible" class="form-label">Responsável</label>
                        <input type="text" class="form-control" name="responsavel" id="area_responsible">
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
                    <div class="col-12 mb-3">
                        <label for="sector_name" class="form-label">Nome do setor</label>
                        <input type="text" class="form-control" name="nome" id="sector_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="sector_responsible" class="form-label">Responsável</label>
                        <input type="text" class="form-control" name="responsavel" id="sector_responsible">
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
    let groupId = '';
    let unitId = '';
    let departmentId = '';
    let areaId = '';
    let sectorId = '';

    const tab = new bootstrap.Tab(document.getElementById('myTab'));
    const modalDepartment = new bootstrap.Modal(document.getElementById('modal_department'));
    const modalArea = new bootstrap.Modal(document.getElementById('modal_area'));
    const modalSector = new bootstrap.Modal(document.getElementById('modal_sector'));

    const tableDepartment = new DataTable('#table_department', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('departmental_structure.list_departments') ?>',
            type: 'POST',
            data: function (d) {
                d.id_grupo = groupId;
                d.id_unidade = unitId;
                return d;
            }
        },
        columnDefs: [
            {
                width: '50%',
                targets: [0, 1]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ],
        drawCallback: function () {
            $('#new_department').prop('disabled', unitId.length === 0);
        }
    });

    const tableArea = new DataTable('#table_area', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('departmental_structure.list_areas') ?>',
            type: 'POST',
            data: function (d) {
                d.id_grupo = groupId;
                d.id_unidade = unitId;
                d.id_depto = departmentId;
                return d;
            }
        },
        columnDefs: [
            {
                width: '33%',
                targets: [0, 1]
            },
            {
                width: '34%',
                targets: [2]
            },
            {
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhuma área encontrada</span>';
                    }
                    return data;
                },
                targets: [1]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ],
        drawCallback: function () {
            $('#new_area').prop('disabled', departmentId.length === 0);
        }
    });

    const tableSector = new DataTable('#table_sector', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('departmental_structure.list_sectors') ?>',
            type: 'POST',
            data: function (d) {
                d.id_grupo = groupId;
                d.id_unidade = unitId;
                d.id_depto = departmentId;
                d.id_area = areaId;
                return d;
            }
        },
        columnDefs: [
            {
                width: '33%',
                targets: [0, 1, 2]
            },
            {
                mRender: function (data) {
                    if (data === null) {
                        data = '<span class="text-muted">Nenhum setor encontrado</span>';
                    }
                    return data;
                },
                targets: [2]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ],
        drawCallback: function () {
            $('#new_sector').prop('disabled', areaId.length === 0);
        }
    });


    function updateFilters(event) {
        if (event.id === 'areas') {
            areaId = $('#busca [name="areas"]').val();
            reloadTable();
            return false;
        }
        $.ajax({
            url: '<?= url_to('departmental_structure.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#busca').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $('#busca [name="units"]').html($(json.units).html());
                $('#busca [name="departments"]').html($(json.departments).html());
                $('#busca [name="areas"]').html($(json.areas).html());
                groupId = $('#busca [name="groups"]').val();
                unitId = $('#busca [name="units"]').val();
                departmentId = $('#busca [name="departments"]').val();
                areaId = $('#busca [name="areas"]').val();
                reloadTable();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }


    function clearFilters() {
        $('#busca')[0].reset();
        updateFilters();
    }


    function reloadTable() {
        tableDepartment.draw();
        tableArea.draw();
        tableSector.draw();
    }


    function addDepartment() {
        save_method = 'add';
        $('#form_department')[0].reset();
        $('#form_department [name="id"]').val('');
        $('#form_department [name="id_unidade"]').val(unitId);
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalDepartment.show();
        $('#modal_department .modal-title').text('Adicionar novo departamento');
        $('#modal_department .combo_nivel1').hide();
    }


    function addArea(id = null) {
        if (id !== null) {
            departmentId = id;
        }
        save_method = 'add';
        $('#form_area')[0].reset();
        $('#form_area [name="id"]').val('');
        $('#form_area [name="id_departamento"]').val(departmentId);
        $('#form_area .form-group').removeClass('has-error');
        $('#form_area .help-block').empty();
        modalArea.show();
        $('#modal_area .modal-title').text('Adicionar nova área');
        $('#modal_area .combo_nivel1').hide();
    }


    function addSector(id = null) {
        if (id !== null) {
            areaId = id;
        }
        save_method = 'add';
        $('#form_sector')[0].reset();
        $('#form_sector [name="id"]').val('');
        $('#form_sector [name="id_area"]').val(areaId);
        $('#form_sector .form-group').removeClass('has-error');
        $('#form_sector .help-block').empty();
        modalSector.show();
        $('#modal_sector .modal-title').text('Adicionar novo setor');
        $('#modal_sector .combo_nivel1').hide();
    }


    function editDepartment(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_department')[0].reset();
                $('#form_department.form-group').removeClass('has-error');
                $('#form_department .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_department [name="' + key + '"]').val(value);
                });
                departmentId = json.id;
                $('#modal_department .modal-title').text('Editar departamento');
                modalDepartment.show();
            }
        });
    }


    function editArea(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_area')[0].reset();
                $('#form_area.form-group').removeClass('has-error');
                $('#form_area .help-block').empty();
            },
            success: function (json) {
                $('#area_department').html($(json.departments).html());
                $.each(json, function (key, value) {
                    $('#form_area [name="' + key + '"]').val(value);
                });
                $('#modal_area .modal-title').text('Editar área');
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
            beforeSend: function () {
                save_method = 'update';
                $('#form_sector')[0].reset();
                $('#form_sector.form-group').removeClass('has-error');
                $('#form_sector .help-block').empty();
            },
            success: function (json) {
                $('#sector_department').html($(json.departments).html());
                $('#sector_area').html($(json.areas).html());
                $.each(json, function (key, value) {
                    $('#form_sector [name="' + key + '"]').val(value);
                });
                $('#modal_sector .modal-title').text('Editar setor');
                sectorId = json.id;
                modalSector.show();
            }
        });
    }


    function saveDepartment() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('departmental_structure.create_department') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departmental_structure.update_department', 0) ?>').replace('0', departmentId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_department').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_department').find('input, select, textarea').removeClass('is-invalid');
                $('#form_department').find('div.invalid-feedback').html('');
                $('#btnSaveDepartment').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalDepartment.hide();
                tableDepartment.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_department').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_department').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveDepartment').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveArea() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('departmental_structure.create_area') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departmental_structure.update_area', 0) ?>').replace('0', areaId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_area').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_area').find('input, select, textarea').removeClass('is-invalid');
                $('#form_area').find('div.invalid-feedback').html('');
                $('#btnSaveArea').text('Salvando...').attr('disabled', true);
            },
            success: function (json) {
                modalArea.hide();
                tableArea.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_area').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_area').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveArea').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveSector() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('departmental_structure.create_sector') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('departmental_structure.update_sector', 0) ?>').replace('0', sectorId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_sector').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_sector').find('input, select, textarea').removeClass('is-invalid');
                $('#form_sector').find('div.invalid-feedback').html('');
                $('#btnSaveSetor').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalSector.hide();
                tableSector.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_sector').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_sector').find('[name="' + field + '"] + div.invalid-feedback').html(message);
                    });
                }
            },
            complete: function () {
                $('#btnSaveSetor').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteDepartment(url, label) {
        confirmDeletion('Deseja remover o departamento "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableDepartment.draw();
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
                success: function () {
                    tableDepartment.draw();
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
                success: function () {
                    tableDepartment.draw();
                }
            });
        })
    }


    function nextArea(id) {
        departmentId = id;
        areaId = '';
        sectorId = '';
        $('#area_depto').val(id);
        reloadTable();
        bootstrap.Tab.getInstance(document.getElementById('nav_area-tab')).show();
    }


    function nextSector(id) {
        areaId = id;
        sectorId = '';
        $('#area_depto').val(id);
        reloadTable();
        bootstrap.Tab.getInstance(document.getElementById('nav_sector-tab')).show();
    }

</script>
<?= $this->endSection() ?>
