<?php
/**
 * @var array $categories
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Tipos de Documentos</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Tipos de documentos</h5>
        <div class="row my-4">
            <div class="col-auto">
                <button id="new_docuemnt_type" onclick="addDocumentType()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Novo tipo de documento
                </button>
            </div>
        </div>
        <table id="table_document_type" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Código</th>
                <th>Categoria</th>
                <th>Descrição</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_document_type" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar tipo de documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_document_type" class="row">
                    <div class="col-12 mb-3">
                        <label for="category" class="form-label">Categoria <i class="text-danger">*</i></label>
                        <?= form_dropdown('categoria', ['' => 'selecione...'] + $categories, '', 'id="category" class="form-select"') ?>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Descrição <i class="text-danger">*</i></label>
                        <input id="description" name="descricao" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveRisk" onclick="saveDocumentType()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let documentTypeId = '';

    const modalDocumentType = new bootstrap.Modal(document.getElementById('modal_document_type'));

    const tableDocumentType = new DataTable('#table_document_type', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '<?= url_to('document_types.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                width: '80%',
                targets: [2]
            },
            {
                width: '20%',
                className: 'text-center',
                targets: [1]
            },
            {
                className: 'text-end',
                targets: [0]
            },
            {
                className: 'text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addDocumentType() {
        save_method = 'add';
        $('#form_document_type')[0].reset();
        clearErrors('#form_document_type');
        $('#form_document_type.form-group').removeClass('has-error');
        $('#form_document_type .help-block').empty();
        $('#modal_document_type .modal-title').text('Adicionar tipo de documento');
        documentTypeId = '';
        modalDocumentType.show();
    }

    function editDocumentType(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_document_type')[0].reset();
                clearErrors('#form_document_type');
                $('#form_document_type.form-group').removeClass('has-error');
                $('#form_document_type .help-block').empty();
            },
            success: json => {
                documentTypeId = json.id;
                $.each(json, (key, value) => {
                    $('#form_document_type [name="' + key + '"]').val(value);
                });
                $('#modal_document_type .modal-title').text('Editar tipo de documento');
                modalDocumentType.show();
            }
        });
    }

    function saveDocumentType() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('document_types.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('document_types.update', 0) ?>').replace('0', documentTypeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_document_type').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_document_type');
                $('#btnSaveRisk').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalDocumentType.hide();
                tableDocumentType.draw();
            },
            error: event => { showErrors('#form_document_type', event) },
            complete: () => { $('#btnSaveRisk').text('Salvar').attr('disabled', false) }
        });
    }

    function deleteDocumentType(url, label) {
        confirmDeletion('Deseja remover o tipo de documento "#' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableDocumentType.draw() }
            });
        })
    }
</script>
<?= $this->endSection() ?>
