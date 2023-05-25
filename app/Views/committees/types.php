<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Tipos do Comitê</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-auto mb-4">
                <button id="new_type" class="btn btn-primary" onclick="addType()"><i
                            class="fa fa-plus"></i> Tipo
                </button>
            </div>
        </div>
        <table id="table_type" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Nome</th>
                <th>Missão</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_type" tabindex="-1" data-bs-focus="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Novo tipo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_type" class="row">
                    <div class="col-12 mb-3">
                        <label for="name" class="form-label">Nome <i class="text-danger">*</i></label>
                        <input id="name" name="nome" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Missão</label>
                        <textarea id="description" name="descricao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveType" onclick="saveType()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let typeId = '';

    const modalType = new bootstrap.Modal(document.getElementById('modal_type'));

    const tableType = new DataTable('#table_type', {
        info: true,
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= url_to('committee_types.list') ?>',
            type: 'POST'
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
        ]
    });

    function addType() {
        save_method = 'add';
        $('#form_type')[0].reset();
        clearErrors('#form_type');
        $('#form_type.form-group').removeClass('has-error');
        $('#form_type .help-block').empty();
        $('#modal_type .modal-title').text('Novo tipo de comitê');
        typeId = '';
        modalType.show();
    }

    function editType(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_type')[0].reset();
                clearErrors('#form_type');
                $('#form_type.form-group').removeClass('has-error');
                $('#form_type .help-block').empty();
            },
            success: json => {
                typeId = json.id;
                $.each(json, (key, value) => {
                    $('#form_type [name="' + key + '"]').val(value);
                });
                $('#modal_type .modal-title').text('Edição de tipo de comitê');
                modalType.show();
            }
        });
    }

    function saveType() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('committee_types.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('committee_types.update', 0) ?>').replace('0', typeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_type').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_type');
                $('#btnSaveType').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalType.hide();
                tableType.draw();
            },
            error: event => {
                showErrors('#form_type', event);
            },
            complete: () => {
                $('#btnSaveType').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteType(url, label) {
        confirmDeletion('Deseja remover o tipo de comitê "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableType.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
