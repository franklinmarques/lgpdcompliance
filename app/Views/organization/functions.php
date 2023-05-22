<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Estrutura Funcional</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row-cols-auto mt-4 mb-3">
                <button id="new_office" class="btn btn-primary" onclick="addOffice()"><i
                            class="fa fa-plus"></i> Cargo
                </button>
            </div>
            <table id="table_office" class="table table-bordered table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th colspan="2" class="text-center">Cargo</th>
                    <th colspan="2" class="text-center">Função</th>
                </tr>
                <tr>
                    <th>Nome</th>
                    <th class="text-center">Ações</th>
                    <th>Nome</th>
                    <th class="text-center">Ações</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_office" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar cargo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_office" class="row">
                    <div class="col-12 mb-3">
                        <label for="office_name" class="form-label">Nome do cargo <i class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="office_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="family_cbo" class="form-label">Família CBO</label>
                        <input type="text" class="form-control text-end" name="familia_cbo" id="family_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveOffice" onclick="saveOffice()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_function" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar função</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_function" class="row">
                    <input type="hidden" name="id_cargo">
                    <div class="row">
                        <label for="function_office_name" class="col-auto col-form-label">Cargo:</label>
                        <div class="col g-0">
                            <input id="function_office_name" name="nome_cargo" readonly class="form-control-plaintext">
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="col-12 mb-3">
                        <label for="function_name" class="form-label">Nome da função <i
                                    class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="nome" id="function_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-4 mb-3">
                        <label for="occupation_cbo" class="form-label">Ocupação CBO</label>
                        <input type="text" class="form-control text-end" name="ocupacao_cbo" id="occupation_cbo">
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveFunction" onclick="saveFunction()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let officeId = '';
    let functionId = '';

    Inputmask('999999').mask(document.getElementById('family_cbo'));
    Inputmask('99').mask(document.getElementById('occupation_cbo'));

    const modalOffice = new bootstrap.Modal(document.getElementById('modal_office'));
    const modalFunction = new bootstrap.Modal(document.getElementById('modal_function'));

    const tableOffice = new DataTable('#table_office', {
        info: false,
        processing: true,
        serverSide: true,
        order: [],
        iDisplayLength: -1,
        bLengthChange: false,
        searching: false,
        paging: false,
        ajax: {
            url: '<?= url_to('organization_functions.list') ?>',
            type: 'POST'
        },
        rowsGroup: [1, 0, 3, 2],
        columnDefs: [
            {
                width: '50%',
                targets: [0, 2]
            },
            {
                className: 'text-nowrap',
                targets: [-1, -3],
                orderable: false,
                searchable: false
            }
        ]
    });

    function addOffice() {
        save_method = 'add';
        $('#form_office')[0].reset();
        $('#form_office [name="id"]').val('');
        clearErrors('#form_office');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        modalOffice.show();
        $('#modal_office .modal-title').text('Novo cargo');
        $('#modal_office .combo_nivel1').hide();
    }

    function addFunction(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'add';
                $('#form_function')[0].reset();
                $('#form_function [name="id"]').val('');
                clearErrors('#form_function');
                $('#form_function .form-group').removeClass('has-error');
                $('#form_function .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_function [name="' + key + '"]').val(value);
                });
                officeId = json.id_cargo;
                $('#modal_function .modal-title').text('Nova função');
                modalFunction.show();
            }
        });
    }

    function editOffice(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_office')[0].reset();
                clearErrors('#form_office');
                $('#form_office.form-group').removeClass('has-error');
                $('#form_office .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_office [name="' + key + '"]').val(value);
                });
                officeId = json.id;
                $('#modal_office .modal-title').text('Editar cargo');
                modalOffice.show();
            }
        });
    }

    function editFunction(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_function')[0].reset();
                clearErrors('#form_function');
                $('#form_function.form-group').removeClass('has-error');
                $('#form_function .help-block').empty();
            },
            success: json => {
                $.each(json, (key, value) => {
                    $('#form_function [name="' + key + '"]').val(value);
                });
                $('#function_office').html($(json.offices).html());
                $('#modal_function .modal-title').text('Editar função');
                functionId = json.id;
                modalFunction.show();
            }
        });
    }

    function saveOffice() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_functions.create_office') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_functions.update_office', 0) ?>').replace('0', officeId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_office').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_office');
                $('#btnSaveOffice').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalOffice.hide();
                tableOffice.draw();
            },
            error: event => {
                showErrors('#form_office', event);
            },
            complete: () => {
                $('#btnSaveOffice').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveFunction() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('organization_functions.create_function') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('organization_functions.update_function', 0) ?>').replace('0', functionId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_function').serialize(),
            dataType: 'json',
            beforeSend: () => {
                clearErrors('#form_function');
                $('#btnSaveFunction').text('Salvando...').attr('disabled', true);
            },
            success: () => {
                modalFunction.hide();
                tableOffice.draw();
            },
            error: event => {
                showErrors('#form_function', event);
            },
            complete: () => {
                $('#btnSaveFunction').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteOffice(url, label) {
        confirmDeletion('Deseja remover o cargo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableOffice.draw();
                }
            });
        })
    }

    function deleteFunction(url, label) {
        confirmDeletion('Deseja remover a função "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: () => {
                    tableOffice.draw();
                }
            });
        })
    }

</script>
<?= $this->endSection() ?>
