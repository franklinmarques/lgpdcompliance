<?php
/**
 * @var array $committeeTypes
 * @var array $groups
 * @var array $users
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
        <h5 class="card-title text-center">Membros do Comitê de Compliance/SGSI</h5>
        <div class="row align-items-end">
            <div class="col-auto">
                <button id="new_member" class="btn btn-primary" onclick="addMember()"><i
                    class="fa fa-plus"></i> Novo membro do comitê
                </button>
            </div>
            <div class="col-auto">
                <label for="search_committee_type" class="form-label">Comitê</label>
                <?= form_dropdown('tipo_comite', ['' => 'Todos'] + $committeeTypes, '', 'id="search_committee_type" class="form-select" onchange="tableMember.draw()"') ?>
            </div>
            <div class="col-auto">
                <label class="control-label">Exibir: </label>
            </div>
            <div class="col">
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_year_identification" type="checkbox" value="2">
                    <label class="form-check-label" for="search_year_identification">Grupo</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input toggle-vis" id="search_date_identification" type="checkbox" value="3">
                    <label class="form-check-label" for="search_date_identification">Unidade</label>
                </div>
            </div>
        </div>
        <table id="table_member" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Membro</th>
                <th>Comitie</th>
                <th>Grupo</th>
                <th>Unidade</th>
                <th>Departamento</th>
                <th>Área</th>
                <th>Setor</th>
                <th>Data de adesão</th>
                <th>Data de saída</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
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
                        <label for="group_id" class="form-label">Grupo</label>
                        <?= form_dropdown('id_grupo', $groups, '', 'id="group_id" class="form-select" onchange="getUser()"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="unit_id" class="form-label">Unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="getUser()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="department_id" class="form-label">Departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select" onchange="getUser()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="area_id" class="form-label">Área</label>
                        <select id="area_id" name="id_area" class="form-select" onchange="getUser()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select id="sector_id" name="id_setor" class="form-select" onchange="getUser()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="user_id" class="form-label">Colaborador</label>
                        <?= form_dropdown('id_usuario', $users, '', 'id="user_id" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="committee_type" class="form-label">Tipo de comitê</label>
                        <?= form_dropdown('tipo_comite', ['' => 'selecione...'] + $committeeTypes, '', 'id="committee_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md-auto mb-3">
                        <label for="function" class="form-label">Função</label>
                        <?= form_dropdown('funcao', $functions, '', 'id="function" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 col-md mb-3">
                        <label for="accession_date" class="form-label">Data de adesão</label>
                        <input id="accession_date" name="data_adesao" type="text"
                               class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-6 col-md mb-3">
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
    let memberId = '';

    const calendars = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
        inline: false,
    });

    const modalMember = new bootstrap.Modal(document.getElementById('modal_member'));

    const tableMember = new DataTable('#table_member', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('committee_members.list') ?>',
            type: 'POST',
            data: d => {
                d.committee_type = $('#search_committee_type').val();
                return d;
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
                targets: [1, 7, 8]
            },
            {
                visible: false,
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

    $('input.toggle-vis').on('click', function () {
        tableMember.column(this.value).visible(this.checked);
    });

    function addMember() {
        save_method = 'add';
        $('#form_member')[0].reset();
        $('#form_member').find('input, select, textarea').removeClass('is-invalid');
        $('#form_member').find('div.invalid-feedback').html('');
        $('#form_member.form-group').removeClass('has-error');
        $('#form_member .help-block').empty();
        $('#modal_member .modal-title').text('Adicionar novo membro de comitê');
        memberId = '';
        modalMember.show();
    }

    function editMember(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_member')[0].reset();
                $('#form_member').find('input, select, textarea').removeClass('is-invalid');
                $('#form_member').find('div.invalid-feedback').html('');
                $('#form_member.form-group').removeClass('has-error');
                $('#form_member .help-block').empty();
            },
            success: function (json) {
                memberId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        const calendar = calendars.find((e) => e.input.name === key);
                        if (calendar !== undefined) {
                            calendar.setDate(value.date);
                        }
                    } else {
                        $('#form_member [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_member .modal-title').text('Editar membro de comitê');
                modalMember.show();
            }
        });
    }

    function getUser() {
        const data = $('#form_member .form-select').serialize();
        $.ajax({
            url: '<?= url_to('committee_members.get_user') ?>',
            type: 'GET',
            dataType: 'json',
            data: data,
            beforeSend: function () {
                $('#form_member .form-select').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_member [name="' + key + '"]').html($(value).html());
                });
            },
            complete: function () {
                $('#form_member .form-select').prop('disabled', false);
            }
        });
    }

    function saveMember() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('committee_members.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('committee_members.update', 0) ?>').replace('0', memberId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_member').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_member');
                $('#btnSaveMember').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMember.hide();
                tableMember.draw();
            },
            error: function (event) {
                showErrors('#form_member', event);
            },
            complete: function () {
                $('#btnSaveMember').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteMember(url, label) {
        confirmDeletion('Deseja remover o membro de comitê "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableMember.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
