<?php
/**
 * @var array $committees
 * @var array $functions
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('styles') ?>
<style>
    .flatpickr-wrapper {
        display: block;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Membros do Comitê de Compliance/SGSI</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end mb-3">
            <div class="col-auto">
                <button id="new_committee" class="btn btn-primary" onclick="addCommittee()">
                    <i class="fa fa-plus"></i> Comitê
                </button>
            </div>
            <div class="col-auto">
                <button id="new_member" class="btn btn-primary"
                        onclick="addMember()" <?= $committees ? '' : 'disabled' ?>>
                    <i class="fa fa-plus"></i> Membro
                </button>
            </div>
            <div class="col-auto">
                <label for="search_committee_id" class="form-label">Comitê</label>
                <?= form_dropdown('id_comite', ['' => 'Todos'] + $committees, '', 'id="search_committee_id" class="form-select" onchange="tableCommittee.draw()"') ?>
            </div>
            <div class="col-auto">
                <label class="control-label">Exibir: </label>
            </div>
            <div class="col">
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="toggle-vis_area_id" type="checkbox" value="5">
                    <label class="form-check-label" for="toggle-vis_area_id">Área</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="toggle-vis_sector_id" type="checkbox" value="6">
                    <label class="form-check-label" for="toggle-vis_sector_id">Setor</label>
                </div>
            </div>
        </div>
        <table id="table_committee" class="table table-bordered table-sm mt-5 w-100">
            <thead>
            <tr>
                <th scope="col" colspan="2" class="text-center">Comitê</th>
                <th scope="col" colspan="8" class="text-center">Membro</th>
            </tr>
            <tr class="mt-3">
                <th scope="col">Nome</th>
                <th scope="col" class="text-center">Ações</th>
                <th scope="col">Nome</th>
                <th scope="col">Unidade</th>
                <th scope="col">Departamento</th>
                <th scope="col">Área</th>
                <th scope="col">Setor</th>
                <th scope="col">Data de adesão</th>
                <th scope="col">Data de saída</th>
                <th scope="col" class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody class="table-group-divider"></tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_committee" tabindex="-1" data-bs-focus="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Novo tipo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_committee" class="row">
                    <div class="col-12 mb-3">
                        <label for="name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input id="name" name="nome" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="mission" class="form-label">Missão</label>
                        <textarea id="mission" name="missao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveType" onclick="saveCommittee()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_member" tabindex="-1" data-bs-focus="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar reunião</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_member" class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="committee_id" class="form-label">Nome do comitê</label>
                        <select id="committee_id" name="id_comite" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="unit_id" class="form-label">Unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="getStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="department_id" class="form-label">Departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select"
                                onchange="getStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="area_id" class="form-label">Área</label>
                        <select id="area_id" name="id_area" class="form-select" onchange="getStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select id="sector_id" name="id_setor" class="form-select" onchange="getStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="user_id" class="form-label">Colaborador</label>
                        <select id="user_id" name="id_usuario" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="function" class="form-label">Função</label>
                        <?= form_dropdown('funcao', $functions, '', 'id="function" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <label for="accession_date" class="form-label">Data de adesão</label>
                        <input id="accession_date" name="data_adesao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <label for="shutdown_date" class="form-label">Data de desligamento</label>
                        <input id="shutdown_date" name="data_desligamento" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveMember" onclick="saveMember()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let committeeId = '';
    let memberId = '';

    const calendars = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
        inline: false,
    });

    const modalCommittee = new bootstrap.Modal(document.getElementById('modal_committee'));
    const modalMember = new bootstrap.Modal(document.getElementById('modal_member'));

    const tableCommittee = new DataTable('#table_committee', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        rowsGroup: [1, 0, -1],
        ajax: {
            url: '<?= url_to('committees.list') ?>',
            type: 'POST',
            data: d => {
                d.committee_id = $('#search_committee_id').val();
                return d;
            },
            dataSrc: json => {
                $('#search_committee_id').html($(json.committees).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '17%',
                targets: [0]
            },
            {
                width: '16%',
                targets: [2, 3, 4, 5, 6]
            },
            {
                className: 'text-center',
                targets: [7, 8]
            },
            {
                visible: false,
                targets: [5, 6]
            },
            {
                className: 'text-nowrap',
                width: '1%',
                targets: [-1, 1],
                orderable: false,
                searchable: false
            }
        ]
    });

    $('input.toggle-vis').on('click', function () {
        tableCommittee.column(this.value).visible(this.checked);
    });

    function addCommittee() {
        save_method = 'add';
        $('#form_committee')[0].reset();
        clearErrors('#form_committee');
        $('#form_committee.form-group').removeClass('has-error');
        $('#form_committee .help-block').empty();
        $('#modal_committee .modal-title').text('Novo comitê');
        committeeId = '';
        modalCommittee.show();
    }

    function addMember() {
        $.ajax({
            url: '<?= url_to('committees.new_member') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_member')[0].reset();
                $('#form_member [name="id"]').val('');
                clearErrors('#form_member');
                $('#form_member .form-group').removeClass('has-error');
                $('#form_member .help-block').empty();
            },
            success: json => {
                memberId = '';
                $.each(json, (key, value) => {
                    $('#form_member [name="' + key + '"]').html($(value).html());
                });
                $('#modal_member .modal-title').text('Novo membro do comitê');
                modalMember.show();
            }
        });
    }

    function editCommittee(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_committee')[0].reset();
                clearErrors('#form_committee');
                $('#form_committee.form-group').removeClass('has-error');
                $('#form_committee .help-block').empty();
            },
            success: json => {
                committeeId = json.id;
                $.each(json, (key, value) => {
                    $('#form_committee [name="' + key + '"]').val(value);
                });
                $('#modal_committee .modal-title').text('Edição de comitê');
                modalCommittee.show();
            }
        });
    }

    function editMember(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_member')[0].reset();
                clearErrors('#form_member');
                $('#form_member.form-group').removeClass('has-error');
                $('#form_member .help-block').empty();
            },
            success: json => {
                memberId = json.id;
                $.each(json, (key, value) => {
                    if (key === 'dropdowns') {
                        $.each(value, (field, dropdown) => {
                            $('#form_member [name="' + field + '"]').html($(dropdown).html());
                        });
                    } else if (value !== null && typeof value === 'object') {
                        const calendar = calendars.find((e) => e.input.name === key);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else {
                        $('#form_member [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_member .modal-title').text('Editar membro do comitê');
                modalMember.show();
            }
        });
    }

    function getStructures() {
        const data = $('#form_member .form-select').serialize();
        $.ajax({
            url: '<?= url_to('committees.get_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: data,
            beforeSend: () => {
                $('#form_member .form-select').prop('disabled', true);
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_member [name="' + key + '"]').html($(value).html());
                });
            },
            complete: () => {
                $('#form_member .form-select').prop('disabled', false);
            }
        });
    }

    function saveCommittee() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('committees.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('committees.update', 0) ?>').replace('0', committeeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_committee').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_committee');
                $('#btnSaveCommittee').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalCommittee.hide();
                tableCommittee.draw();
            },
            error: event => {
                showErrors('#form_committee', event);
            },
            complete: () => {
                $('#btnSaveCommittee').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveMember() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('committees.create_member') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('committees.update_member', 0) ?>').replace('0', memberId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_member').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_member');
                $('#btnSaveMember').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalMember.hide();
                tableCommittee.draw();
            },
            error: event => {
                showErrors('#form_member', event);
            },
            complete: () => {
                $('#btnSaveMember').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteCommittee(url, label) {
        confirmDeletion('Deseja remover o comitê "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableCommittee.draw();
                }
            });
        })
    }

    function deleteMember(url, label) {
        confirmDeletion('Deseja remover o membro de comitê "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableCommittee.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
