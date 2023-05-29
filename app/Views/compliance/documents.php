<?php
/**
 * @var array $statuses
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Gestão de Documentos</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end my-3">
            <div class="col-auto">
                <button id="new_document" onclick="addDocument()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Documento
                </button>
            </div>
            <div class="col-4">
                <label for="search_type" class="form-label">Selecionar tipo de documento</label>
                <select id="search_type" name="tipo" class="form-select" onchange="tableDocument().draw()">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_document" class="table table-striped table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th scope="col">Nome do documento</th>
                    <th scope="col">Tipo de documento</th>
                    <th scope="col">Status</th>
                    <th scope="col">Versáo</th>
                    <th scope="col">Data de publicação</th>
                    <th scope="col">Comitê</th>
                    <th scope="col">Depto./área</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_document" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Novo documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_document" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input id="name" name="nome" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="type_id" class="form-label">Tipo de documento</label>
                        <select id="type_id" name="id_tipo" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="committee_id" class="form-label">Comitê</label>
                        <select id="committee_id" name="id_comite" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="unit_id" class="form-label">Unidade</label>
                        <select id="unit_id" name="id_unidade" class="form-select" onchange="filterStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="department_id" class="form-label">Departamento</label>
                        <select id="department_id" name="id_departamento" class="form-select"
                                onchange="filterStructures()">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="area_id" class="form-label">Área</label>
                        <select id="area_id" name="id_area" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="version" class="form-label">Versão</label>
                        <input id="version" name="versao" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-3 mb-3">
                        <label for="publication_date" class="form-label">Data de publicação</label>
                        <input id="publication_date" name="data_publicacao" class="form-control flatpickr text-center">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-auto mb-3">
                        <label for="status" class="form-label">Status</label>
                        <?= form_dropdown('status', $statuses, '', 'id="status" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveDocument" onclick="saveDocument()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let documentId = '';

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });

    const modalDocument = new bootstrap.Modal(document.getElementById('modal_document'));

    const tableDocument = new DataTable('#table_document', {
        info: false,
        lengthChange: false,
        iDisplayLength: -1,
        processing: true,
        serverSide: true,
        order: [],
        scrollX: true,
        ajax: {
            url: '<?= url_to('documents.list') ?>',
            type: 'POST',
            data: d => {
                d.origin = $('#search_type').val();
                return d;
            },
            dataSrc: json => {
                $('#search_type').html($(json.types).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '25%',
                targets: [0, 1, 5, 6]
            },
            {
                className: 'text-center',
                width: '1%',
                targets: [2, 4]
            },
            {
                className: 'text-nowrap',
                width: '1%',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addDocument() {
        $.ajax({
            url: '<?= url_to('documents.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_document')[0].reset();
                clearErrors('#form_document');
                $('#form_document.form-group').removeClass('has-error');
                $('#form_document .help-block').empty();
            },
            success: json => {
                documentId = '';
                $('#type_id').html($(json.types).html());
                $('#committee_id').html($(json.committees).html());
                $('#unit_id').html($(json.units).html());
                $('#modal_document .modal-title').text('Novo documento');
                modalDocument.show();
            }
        });
    }

    function editDocument(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_document')[0].reset();
                clearErrors('#form_document');
                $('#form_document.form-group').removeClass('has-error');
                $('#form_document .help-block').empty();
            },
            success: json => {
                documentId = json.id;
                $.each(json, (key, value) => {
                    if (value !== null && typeof value === 'object') {
                        calendar.setDate(new Date(value.date));
                    } else {
                        $('#form_document [name="' + key + '"]').val(value);
                    }
                });
                $('#type_id').html($(json.types).html());
                $('#committee_id').html($(json.committees).html());
                $('#unit_id').html($(json.units).html());
                $('#department_id').html($(json.departments).html());
                $('#area_id').html($(json.areas).html());
                $('#modal_document .modal-title').text('Edição de documento');
                modalDocument.show();
            }
        });
    }

    function filterStructures() {
        $.ajax({
            url: '<?= url_to('documents.filter_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                unit_id: $('#unit_id').val(),
                department_id: $('#department_id').val(),
                area_id: $('#area_id').val()
            },
            beforeSend: () => {
                $('#unit_id, #department_id, #area_id').prop('disabled', true);
            },
            success: json => {
                $('#department_id').html($(json.departments).html());
                $('#area_id').html($(json.areas).html());
            },
            complete: () => {
                $('#unit_id, #department_id, #area_id').prop('disabled', false);
            }
        });
    }

    function saveDocument() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('documents.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('documents.update', 0) ?>').replace('0', documentId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_document').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_document');
                $('#btnSaveDocument').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalDocument.hide();
                tableDocument.draw();
            },
            error: event => {
                showErrors('#form_document', event)
            },
            complete: () => {
                $('#btnSaveDocument').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteDocument(url, label) {
        confirmDeletion('Deseja remover o documento "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableDocument.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
