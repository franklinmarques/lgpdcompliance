<?php
/**
 * @var array $committeeTypes
 * @var array $departments
 * @var array $standards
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
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Reuniões do Comitês de Compliance/SGSI</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Reuniões do Comitês de Compliance/SGSI</h5>
        <div class="row align-items-end">
            <div class="col-auto">
                <button id="new_meeting" class="btn btn-primary" onclick="addMeeting()"><i
                        class="fa fa-plus"></i> Nova reunião
                </button>
            </div>
            <div class="col-auto">
                <label for="search_committee_type" class="form-label">Selecionar comitê</label>
                <?= form_dropdown('tipo_comite', ['' => 'Todos'] + $committeeTypes, '', 'id="search_committee_type" class="form-select" onchange="tableMeeting.draw()"') ?>
            </div>
        </div>
        <table id="table_meetings" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Reunião</th>
                <th>Comitê</th>
                <th nowrap>Data/hora<br>da reunião</th>
                <th>Tipo de reunião</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_meeting" tabindex="-1" data-bs-focus="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar reunião</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_meeting" class="row">
                    <div class="col-12 mb-3">
                        <label for="title" class="form-label">Título <i class="text-danger">*</i></label>
                        <input name="titulo" id="title" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-md mb-3">
                        <label for="committee_type" class="form-label">Tipo de comitê <i class="text-danger">*</i></label>
                        <?= form_dropdown('tipo_comite', ['' => 'selecione...'] + $committeeTypes, '', 'id="committee_type" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-auto mb-3">
                        <label for="date_time" class="form-label">Data/hora <i class="text-danger">*</i></label>
                        <input id="date_time" name="data_hora" type="text" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="meeting_type" class="form-label">Tipo de reunião</label>
                        <input id="meeting_type" name="tipo_reuniao" type="text" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveMeeting" onclick="saveMeeting()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_minute" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Editar ata</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_minute" class="row">
                    <div class="col-12 mb-3">
                        <label for="minute_meeting" class="form-label fw-bold">Título da reunião:</label>
                        <input id="minute_meeting" name="titulo" type="text" readonly class="form-control-plaintext">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="minute" class="form-label fw-bold">Ata <i class="text-danger">*</i></label>
                        <textarea id="minute" name="ata" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="participants" class="form-label fw-bold">Participantes</label>
                        <textarea id="participants" name="participantes" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="next-steps" class="form-label fw-bold">Próximos passos</label>
                        <textarea id="next-steps" name="proximos_passos" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveMinute" onclick="saveMinute()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_view_minute" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Visualizar ata</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_view_minute" class="row">
                    <div class="col-12 mb-3">
                        <label for="minute_meeting" class="form-label fw-bold">Título da reunião:</label>
                        <input id="minute_meeting" name="titulo" type="text" readonly class="form-control-plaintext">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="minute" class="form-label fw-bold">Ata:</label>
                        <input id="minute" name="ata" readonly class="form-control-plaintext">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="participants" class="form-label fw-bold">Participantes:</label>
                        <input id="participants" name="participantes" readonly class="form-control-plaintext">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="next-steps" class="form-label fw-bold">Próximos passos:</label>
                        <input id="next-steps" name="proximos_passos" readonly class="form-control-plaintext">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let meetingId = '';

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d H:i',
        altFormat: 'd/m/Y H:i',
        altInput: true,
        enableTime: true,
        static: true,
        inline: false,
    });

    const modalMeeting = new bootstrap.Modal(document.getElementById('modal_meeting'));
    const modalMinute = new bootstrap.Modal(document.getElementById('modal_minute'));
    const modalViewMinute = new bootstrap.Modal(document.getElementById('modal_view_minute'));

    const tableMeeting = new DataTable('#table_meetings', {
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('committee_meetings.list') ?>',
            type: 'POST',
            data: d => {
                d.committee_type = $('#search_committee_type').val();
                return d;
            }
        },
        columnDefs: [
            {
                width: '30%',
                targets: [0, 3]
            },
            {
                width: '20%',
                className: 'text-center',
                targets: [1, 2]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addMeeting() {
        save_method = 'add';
        $('#form_meeting')[0].reset();
        $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
        $('#form_meeting').find('div.invalid-feedback').html('');
        $('#form_meeting.form-group').removeClass('has-error');
        $('#form_meeting .help-block').empty();
        $('#modal_meeting .modal-title').text('Adicionar nova reunião');
        meetingId = '';
        modalMeeting.show();
    }

    function editMeeting(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_meeting')[0].reset();
                $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
                $('#form_meeting').find('div.invalid-feedback').html('');
                $('#form_meeting.form-group').removeClass('has-error');
                $('#form_meeting .help-block').empty();
            },
            success: function (json) {
                meetingId = json.id;
                $.each(json, function (key, value) {
                    if (value !== null && typeof value === 'object') {
                        calendar.setDate(new Date(value.date));
                    } else {
                        $('#form_meeting [name="' + key + '"]').val(value);
                    }
                });
                $('#modal_meeting .modal-title').text('Editar reunião');
                modalMeeting.show();
            }
        });
    }

    function editMinute(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_minute')[0].reset();
                $('#form_minute').find('input, select, textarea').removeClass('is-invalid');
                $('#form_minute').find('div.invalid-feedback').html('');
                $('#form_minute.form-group').removeClass('has-error');
                $('#form_minute .help-block').empty();
            },
            success: function (json) {
                meetingId = json.id;
                $.each(json, function (key, value) {
                    if ($('#form_minute [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_minute [name="' + key + '"]').val(value);
                    } else {
                        $('#form_minute [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                modalMinute.show();
            }
        });
    }

    function viewMinute(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_view_minute')[0].reset();
                $('#form_view_minute').find('input, select, textarea').removeClass('is-invalid');
                $('#form_view_minute').find('div.invalid-feedback').html('');
                $('#form_view_minute.form-group').removeClass('has-error');
                $('#form_view_minute .help-block').empty();
            },
            success: function (json) {
                meetingId = json.id;
                $.each(json, function (key, value) {
                    if ($('#form_view_minute [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_view_minute [name="' + key + '"]').val(value);
                    } else {
                        $('#form_view_minute [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                modalViewMinute.show();
            }
        });
    }

    function saveMeeting() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('committee_meetings.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('committee_meetings.update', 0) ?>').replace('0', meetingId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_meeting').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_meeting').find('input, select, textarea').removeClass('is-invalid');
                $('#form_meeting').find('div.invalid-feedback').html('');
                $('#btnSaveMeeting').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMeeting.hide();
                tableMeeting.draw();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_meeting').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_meeting').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveMeeting').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveMinute() {
        $.ajax({
            url: ('<?= url_to('committee_meetings.save_minute', 0) ?>').replace('0', meetingId),
            type: 'PUT',
            data: $('#form_minute').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#form_minute').find('input, select, textarea').removeClass('is-invalid');
                $('#form_minute').find('div.invalid-feedback').html('');
                $('#btnSaveMinute').text('Salvando...').attr('disabled', true);
            },
            success: function () {
                modalMinute.hide();
            },
            error: function (event) {
                if (event.status === 422) {
                    Object.entries(event.responseJSON).forEach(([field, message]) => {
                        $('#form_minute').find('[name="' + field + '"]').addClass('is-invalid');
                        $('#form_minute').find('[name="' + field + '"] + div.invalid-feedback').html(message.replace(field, '').replace('O campo', 'Este campo'));
                    });
                }
            },
            complete: function () {
                $('#btnSaveMinute').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteMeeting(url, label) {
        confirmDeletion('Deseja remover a reunião "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableMeeting.draw();
                }
            });
        })
    }

    function deleteMinute(url, label) {
        confirmDeletion('Deseja remover a ata "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableMeeting.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
