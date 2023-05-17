<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Biblioteca</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Biblioteca</h5>
        <div class="row my-4">
            <div class="col-auto">
                <button id="new_docuemnt_type" onclick="addLibrary()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Nova biblioteca
                </button>
            </div>
        </div>
        <table id="table_library" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Título</th>
                <th>Categoria</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_library" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar tipo de documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_library" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="title" class="form-label">Título <i class="text-danger">*</i></label>
                        <input id="title" name="titulo" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="type_id" class="form-label">Tipo</label>
                        <select id="type_id" name="id_tipo" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="category_id" class="form-label">Categoria</label>
                        <select id="category_id" name="id_categoria" class="form-select">
                            <option value="">selecione...</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="link" class="form-label">Link</label>
                        <input id="link" name="link" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea id="description" name="descricao" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="discipline" class="form-label">Disciplina</label>
                        <input id="discipline" name="disciplina" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="year_grade" class="form-label">Ano/série</label>
                        <input id="year_grade" name="ano_serie" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="curricular_theme" class="form-label">Tema curricular</label>
                        <input id="curricular_theme" name="tema_curricular" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="use" class="form-label">Uso</label>
                        <input id="use" name="uso" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="license" class="form-label">Licença</label>
                        <input id="license" name="licenca" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="made_by" class="form-label">Produzido por</label>
                        <input id="made_by" name="produzido_por" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <textarea id="tags" name="tags" class="form-control tags" data-role="tagsinput"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveLibrary" onclick="saveLibrary()">Salvar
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

    const tagify = new Tagify(document.getElementById('tags'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    const modalLibrary = new bootstrap.Modal(document.getElementById('modal_library'));

    const tableLibrary = new DataTable('#table_library', {
        info: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '<?= url_to('libraries.list') ?>',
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

    function addLibrary() {
        $.ajax({
            url: '<?= url_to('libraries.new') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_library')[0].reset();
                clearErrors('#form_library');
                $('#form_library.form-group').removeClass('has-error');
                $('#form_library .help-block').empty();
            },
            success: json => {
                documentTypeId = '';
                $.each(json, (key, value) => {
                    $('#form_library select[name="' + key + '"]').html($(value).html());
                });
                $('#modal_library .modal-title').text('Adicionar biblioteca');
                modalLibrary.show();
            }
        });
    }

    function editLibrary(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_library')[0].reset();
                clearErrors('#form_library');
                $('#form_library.form-group').removeClass('has-error');
                $('#form_library .help-block').empty();
            },
            success: json => {
                documentTypeId = json.id;
                $.each(json, (key, value) => {
                    $('#form_library [name="' + key + '"]').val(value);
                });
                $.each(json.dropdowns, (key, value) => {
                    $('#form_library select[name="' + key + '"]').html($(value).html());
                });
                $('#modal_library .modal-title').text('Editar biblioteca');
                modalLibrary.show();
            }
        });
    }

    function saveLibrary() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('libraries.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('libraries.update', 0) ?>').replace('0', documentTypeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_library').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_library');
                $('#btnSaveLibrary').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalLibrary.hide();
                tableLibrary.draw();
            },
            error: event => { showErrors('#form_library', event) },
            complete: () => { $('#btnSaveLibrary').text('Salvar').attr('disabled', false) }
        });
    }

    function deleteLibrary(url, label) {
        confirmDeletion('Deseja remover a biblioteca "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => { tableLibrary.draw() }
            });
        })
    }
</script>
<?= $this->endSection() ?>
