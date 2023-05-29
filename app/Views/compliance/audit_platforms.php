<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Controle de Plataformas de Auditorias</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row align-items-end my-3">
            <div class="col-auto">
                <button id="new_platform" onclick="addPlatform()" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Plataforma
                </button>
            </div>
            <div class="col-4">
                <label for="search_client" class="form-label">Filtrar cliente</label>
                <select id="search_client" class="form-select" onchange="tablePlatform.draw()">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-auto">
                <button id="print_standard" class="btn btn-primary">
                    <i class="fa fa-print"></i> Imprimir
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_platform" class="table table-striped table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th scope="col">Cliente</th>
                    <th scope="col">Nome da plataforma</th>
                    <th scope="col">Link de acesso</th>
                    <th scope="col">Usuário de acesso</th>
                    <th scope="col">Senha de acesso</th>
                    <th scope="col">Observações</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_platform" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Nova plataforma</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_platform" class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="client" class="form-label">Cliente <i class="text-danger">*</i></label>
                        <input id="client" name="cliente" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="platform_name" class="form-label">Nome da plataforma <i
                                    class="text-danger">*</i></label>
                        <input id="platform_name" name="nome_plataforma" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="access_link" class="form-label">Link de acesso</label>
                        <input id="access_link" name="link_acesso" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="access_user" class="form-label">Usuário de acesso</label>
                        <input id="access_user" name="usuario_acesso" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label for="access_password" class="form-label">Senha de acesso</label>
                        <input id="access_password" name="senha_acesso" class="form-control">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="comments" class="form-label">Observações</label>
                        <textarea id="comments" name="observacoes" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSavePlatform" onclick="savePlatform()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let platformId = '';

    const modalPlatform = new bootstrap.Modal(document.getElementById('modal_platform'));

    const tablePlatform = new DataTable('#table_platform', {
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: true,
        ajax: {
            url: '<?= url_to('audit_platforms.list') ?>',
            type: 'POST',
            data: d => {
                d.client = $('#search_client').val();
                return d;
            },
            dataSrc: json => {
                $('#search_client').html($(json.clients).html());
                return json.data;
            }
        },
        columnDefs: [
            {
                width: '16%',
                targets: [0, 1, 2, 3, 4, 5]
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

    function addPlatform() {
        save_method = 'add';
        platformId = '';
        $('#form_platform')[0].reset();
        clearErrors('#form_platform');
        $('#form_platform.form-group').removeClass('has-error');
        $('#form_platform .help-block').empty();
        $('#modal_platform .modal-title').text('Nova plataforma de auditoria');
        modalPlatform.show();
    }

    function editPlatform(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_platform')[0].reset();
                clearErrors('#form_platform');
                $('#form_platform.form-group').removeClass('has-error');
                $('#form_platform .help-block').empty();
            },
            success: json => {
                platformId = json.id;
                $.each(json, (key, value) => {
                    $('#form_platform [name="' + key + '"]').val(value);
                });
                $('#modal_platform .modal-title').text('Edição de plataforma de auditoria');
                modalPlatform.show();
            }
        });
    }

    function savePlatform() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('audit_platforms.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('audit_platforms.update', 0) ?>').replace('0', platformId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_platform').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_platform');
                $('#btnSavePlatform').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalPlatform.hide();
                tablePlatform.draw();
            },
            error: event => {
                showErrors('#form_platform', event);
            },
            complete: () => {
                $('#btnSavePlatform').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deletePlatform(url, label) {
        confirmDeletion('Deseja remover a plataforma de auditoria "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tablePlatform.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
