<?php
/**
 * @var array $cargo
 * @var array $funcao
 * @var array $versao
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
    <div id="alert"></div>

    <section class="card border-default">
        <header class="card-header text-bg-default d-flex align-items-center">
            <span><i class="fa fa-briefcase"></i> Job Descriptor</span>
            <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
        </header>
        <div class="card-body">
            <h5 class="card-title text-center">Gerenciar descritivos de cargo/função</h5>
            <form id="busca" class="row align-items-end g-3 mt-3 mb-5">
                <?= view_cell('StructureFilters::render') ?>
                <div class="col">
                    <label for="cargo" class="form-label">Filtrar por cargo</label>
                    <?= form_dropdown('cargo', $cargo, '', 'id="cargo" onchange="atualizarFiltro()" class="form-select"'); ?>
                </div>
                <div class="col">
                    <label for="funcao" class="form-label">Filtrar por função</label>
                    <?= form_dropdown('funcao', $funcao, '', 'id="funcao" onchange="atualizarFiltro()" class="form-select"'); ?>
                </div>
                <div class="col">
                    <label for="versao" class="form-label">Filtrar por versão</label>
                    <?= form_dropdown('versao', $versao, '', 'id="versao" onchange="atualizarFiltro()" class="form-select"'); ?>
                </div>
                <div class="col-auto">
                    <button type="button" id="limpar" class="btn btn-secondary">Limpar filtro</button>
                </div>
            </form>

            <table id="table" class="table table-bordered table-sm mt-5 w-100">
                <thead>
                <tr class="mt-3">
                    <th>Cargo</th>
                    <th>Função</th>
                    <th class="text-center">CBO</th>
                    <th class="text-center">Ação</th>
                    <th class="text-center">Versão</th>
                    <th class="text-center">Ações para candidato</th>
                </tr>
                </thead>
            </table>
        </div>
    </section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
    <div class="modal fade" id="modal_form" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title w-100">Adicionar versão de cargo/função</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="alert"></div>
                    <form action="#" id="form" class="form-horizontal" autocomplete="off">
                        <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                        <input type="hidden" value="" name="id"/>
                        <input type="hidden" value="" name="id_versao_anterior"/>
                        <input type="hidden" value="" name="id_cargo"/>
                        <input type="hidden" value="" name="id_funcao"/>
                        <div class="form-body">
                            <div class="row justify-content-center my-4">
                                <label class="control-label col-md-1">Versão</label>
                                <div class="col-5">
                                    <input name="versao" class="form-control" type="text"
                                           placeholder="Nome da versão do cargo/função">
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-auto">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="versao_homologada" value="1"> Versão
                                            homologada
                                        </label>
                                    </div>
                                </div>
                                <div class="col-auto text-right">
                                    <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                                        Salvar
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="cargo_referencia" class="form-label">Cargo de referência</label>
                                    <?= form_dropdown('', $cargosReferencia, '', 'id="cargo_referencia" class="form-control" onchange="montarFuncoesReferencia();"'); ?>
                                </div>
                                <div class="col mb-3">
                                    <label for="funcao_referencia" class="form-label">Função de referência</label>
                                    <select id="funcao_referencia" class="form-control"
                                            onchange="montarVersoesReferencia();">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <div class="col mb-3">
                                    <label for="versao_referencia" class="form-label">Versão de referência</label>
                                    <select id="versao_referencia" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row justify-content-center mb-4">
                                <div class="col-auto">
                                    <button type="button" id="btnCopiarVersaoAnterior"
                                            onclick="copiarVersaoAnterior(0)" class="btn btn-info">
                                        Copiar estrutura
                                    </button>
                                    <button type="button" id="btnCopiarVersaoAnterior1"
                                            onclick="copiarVersaoAnterior(1)" class="btn btn-info">
                                        Copiar estrutura e conteúdo
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <select id="estruturas" name="estruturas[]" multiple class="form-control demo2">
                                    <option value="sumario">Descrição sumária</option>
                                    <option value="formacao_experiencia">Formação e experiência</option>
                                    <option value="condicoes_gerais_exercicio">Condições gerais de exercício
                                    </option>
                                    <option value="codigo_internacional_ciuo88">Código Internacional CIUO88
                                    </option>
                                    <option value="notas">Notas</option>
                                    <option value="recursos_trabalho">Recursos de trabalho</option>
                                    <option value="atividades">Atribuições e atividades</option>
                                    <option value="responsabilidades">Responsabilidades</option>
                                    <option value="conhecimentos_habilidades">Conhecimentos e habilidades
                                    </option>
                                    <option value="habilidades_basicas">Conhecimentos e habilidades - Básicas
                                    </option>
                                    <option value="habilidades_intermediarias">Conhecimentos e habilidades -
                                        Intermediárias
                                    </option>
                                    <option value="habilidades_avancadas">Conhecimentos e habilidades -
                                        Avançadas
                                    </option>
                                    <option value="ambiente_trabalho">Especificações gerais - Ambiente de
                                        trabalho
                                    </option>
                                    <option value="condicoes_trabalho">Especificações gerais - Condições de
                                        trabalho
                                    </option>
                                    <option value="esforcos_fisicos">Especificações gerais - Esforços físicos
                                    </option>
                                    <option value="grau_autonomia">Especificações gerais - Grau de autonomia
                                    </option>
                                    <option value="grau_complexidade">Especificações gerais - Grau de
                                        complexidade
                                    </option>
                                    <option value="grau_iniciativa">Especificações gerais - Grau de iniciativa
                                    </option>
                                    <option value="competencias_tecnicas">Competências Técnicas</option>
                                    <option value="competencias_comportamentais">Competências Comportamentais
                                    </option>
                                    <option value="tempo_experiencia">Tempo de experiência no cargo/função
                                    </option>
                                    <option value="formacao_minima">Formação/escolaridade mínima</option>
                                    <option value="formacao_plena">Formação/escolaridade para exercício pleno
                                    </option>
                                    <option value="esforcos_mentais">Esforços mentais</option>
                                    <option value="grau_pressao">Grau de pressão/estresse</option>
                                </select>
                            </div>
                            <hr>
                            <h5 class="text-center my-4 w-100">Descritivos personalizados para esta versão de
                                cargo/função</h5>

                            <div class="row mb-3 justify-content-center">
                                <label for="inputEmail3" class="col-sm-auto col-form-label">Descritivo n&ordm;1</label>
                                <div class="col-sm-7">
                                    <input name="campo_livre1" class="form-control" type="text"
                                           placeholder="Nome do novo descritivo">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center">
                                <label for="inputPassword3" class="col-sm-auto col-form-label">Descritivo
                                    n&ordm;2</label>
                                <div class="col-sm-7">
                                    <input name="campo_livre2" class="form-control" type="text"
                                           placeholder="Nome do novo descritivo">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center">
                                <label for="inputPassword3" class="col-sm-auto col-form-label">Descritivo
                                    n&ordm;3</label>
                                <div class="col-sm-7">
                                    <input name="campo_livre3" class="form-control" type="text"
                                           placeholder="Nome do novo descritivo">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center">
                                <label for="inputPassword3" class="col-sm-auto col-form-label">Descritivo
                                    n&ordm;4</label>
                                <div class="col-sm-7">
                                    <input name="campo_livre4" class="form-control" type="text"
                                           placeholder="Nome do novo descritivo">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center">
                                <label for="inputPassword3" class="col-sm-auto col-form-label">Descritivo
                                    n&ordm;5</label>
                                <div class="col-sm-7">
                                    <input name="campo_livre5" class="form-control" type="text"
                                           placeholder="Nome do novo descritivo">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_respondentes" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title w-100">Responsáveis pelo preenchimento dos descritivos de cargo/função</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row justify-content-center align-items-end">
                        <div class="col mb-3">
                            <label for="respondente_depto" class="form-label">Filtrar por departamento</label>
                            <?= form_dropdown('depto', $depto, '', 'id="respondente_depto" class="form-control filtro input-sm"'); ?>
                        </div>
                        <div class="col mb-3">
                            <label for="respondente_area" class="form-label">Filtrar por área</label>
                            <?= form_dropdown('area', $area, '', 'id="respondente_area" class="form-control filtro input-sm"'); ?>
                        </div>
                        <div class="col mb-3">
                            <label for="respondente_setor" class="form-label">Filtrar por setor</label>
                            <?= form_dropdown('setor', $setor, '', 'id="respondente_setor" class="form-control filtro input-sm"'); ?>
                        </div>
                        <div class="col-2 mb-3">
                            <button type="button" id="btnSaveRespondentes"
                                    onclick="saveRespondentes()" class="btn btn-success">Salvar
                            </button>
                            <button type="button" class="btn-close btn-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">Cancelar
                            </button>
                        </div>
                    </div>
                    <form action="#" id="form_respondentes" class="form-horizontal">
                        <div class="form-body" style="padding: 0 20px 20px;">
                            <input type="hidden" value="" name="id_descritor"/>
                            <div class="row form-group">
                                <?= form_multiselect('id_usuario[]', $respondentes, array(), 'size="10" id="respondentes" class="demo2"') ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        let save_method;

        const modalForm = new bootstrap.Modal(document.getElementById('modal_form'))
        const modalRespondentes = new bootstrap.Modal(document.getElementById('modal_respondentes'))


        let table = new DataTable('#table', {
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
            'order': [[0, 'asc'], [1, 'asc'], [2, 'asc'], [4, 'asc']],
            'ajax': {
                'url': '<?= site_url('job-descriptor/ajax-list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                }
            },
            'rowsGroup': [0, 1, 2],
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'targets': [4]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2, 5],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });


        const demo1 = $('#estruturas').bootstrapDualListbox({
            filterPlaceHolder: 'Filtrar',
            moveOnSelect: false,
            preserveSelectionOnMove: 'moved',
            nonSelectedListLabel: 'Descritivos disponíveis',
            selectedListLabel: 'Descritivos selecionados',
            helperSelectNamePostfix: false,
            selectorMinimalHeight: 172,
            infoText: false
        });

        const demo2 = $('#respondentes').bootstrapDualListbox({
            filterPlaceHolder: 'Filtrar',
            moveOnSelect: false,
            preserveSelectionOnMove: 'moved',
            nonSelectedListLabel: 'Colaboradores disponíveis',
            selectedListLabel: 'Colaboradores selecionados',
            helperSelectNamePostfix: false,
            selectorMinimalHeight: 172,
            infoText: false
        });


        $('#limpar').on('click', function () {
            const busca = $('#busca').serialize();
            $.each(busca.split('&'), function (index, elem) {
                const vals = elem.split('=');
                if (vals[0] === 'data_avaliacao') {
                    $("[name='" + vals[0] + "']").val('');
                } else {
                    $("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
                }
            });
            atualizarFiltro();
        });


        function atualizarFiltro() {
            $.ajax({
                url: "<?= site_url('job-descriptor/atualizar-filtro') ?>",
                type: "POST",
                dataType: "JSON",
                data: $('#busca').serialize(),
                success: function (json) {
                    if (json.area !== undefined) {
                        $('[name="area"]').html($(json.area).html());
                    }
                    if (json.setor !== undefined) {
                        $('[name="setor"]').html($(json.setor).html());
                    }
                    $('[name="cargo"]').html($(json.cargo).html());
                    $('[name="funcao"]').html($(json.funcao).html());

                    $('[name="versao"]').html($(json.versao).html());

                    reloadTable();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }


        function addVersao(id_cargo, id_funcao) {
            $.ajax({
                'url': '<?= site_url('job-descriptor/adicionar-versao') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id_cargo': id_cargo,
                    'id_funcao': id_funcao
                },
                'beforeSend': function () {
                    save_method = 'add';
                    $('#form')[0].reset(); // reset form on modals
                    $('.form-group').removeClass('has-error'); // clear error class
                    $('.help-block').empty(); // clear error string
                    $('.combo_nivel1').hide();
                },
                'success': function (json) {
                    $('#funcao_referencia').html($(json.funcao_referencia).html());
                    $('#versao_referencia').html($(json.versao_referencia).html());
                    $('#form [name="id"], #form [name="id_versao_anterior"]').val('')
                    $('#form [name="id_cargo"], #cargo_referencia').val(id_cargo);
                    $('#form [name="id_funcao"]').val(id_funcao);
                    demo1.bootstrapDualListbox('refresh', true);
                    $('.modal-title').text('Adicionar  versão de cargo/função'); // Set Title to Bootstrap modal title
                    // $('#modal_form').modal('show'); // show bootstrap modal
                    modalForm.show();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }


        function montarFuncoesReferencia() {
            const cargo = $('#cargo_referencia').val();
            $.ajax({
                url: '<?= site_url('job-descriptor/montar_funcoes_referencia') ?>',
                type: "POST",
                dataType: "JSON",
                data: {
                    'id_cargo': cargo
                },
                beforeSend: function () {
                    $('#cargo_referencia, #funcao_referencia, #versao_referencia').prop('disabled', true);
                },
                success: function (json) {
                    $('#funcao_referencia').html($(json.funcao_referencia).html());
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                },
                complete: function () {
                    $('#cargo_referencia, #funcao_referencia, #versao_referencia').prop('disabled', false);
                }
            });
        }


        function montarVersoesReferencia() {
            const cargo = $('#cargo_referencia').val();
            const funcao = $('#funcao_referencia').val();
            $.ajax({
                url: '<?= site_url('job-descriptor/montar_versoes_referencia') ?>',
                type: "POST",
                dataType: "JSON",
                data: {
                    'id_cargo': cargo,
                    'id_funcao': funcao
                },
                beforeSend: function () {
                    $('#cargo_referencia, #funcao_referencia, #versao_referencia').prop('disabled', true);
                },
                success: function (json) {
                    $('#versao_referencia').html($(json.versao_referencia).html());
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                },
                complete: function () {
                    $('#cargo_referencia, #funcao_referencia, #versao_referencia').prop('disabled', false);
                }
            });
        }


        function copiarVersaoAnterior(estrutura = 0) {
            // $('#btnCopiarVersaoAnterior').html('Copiando versão anterior... <span class="caret"></span>').prop('disabled', true);
            if (estrutura === 0) {
                $('#btnCopiarVersaoAnterior').html('Copiando estrutura...');
            } else {
                $('#btnCopiarVersaoAnterior1').html('Copiando estrutura e conteúdo...');
            }
            $('#btnCopiarVersaoAnterior, #btnCopiarVersaoAnterior1').prop('disabled', true);
            $.ajax({
                url: "<?= site_url('job-descriptor/ajax-versao-anterior') ?>",
                type: "POST",
                dataType: "json",
                data: {
                    // id: $('#form [name="id"]').val(),
                    // id_cargo: $('#form [name="id_cargo"]').val(),
                    // id_funcao: $('#form [name="id_funcao"]').val(),
                    id_versao_referencia: $('#versao_referencia').val(),
                    copiar_estrutura: estrutura
                },
                success: function (json) {
                    if (json.length !== 0) {
                        $('[name="id_versao_anterior"]').val(json.id_versao_anterior);
                        $('#estruturas').val(json.estruturas);
                        demo1.bootstrapDualListbox('refresh', true);

                        $('[name="campo_livre1"]').val(json.campo_livre1);
                        $('[name="campo_livre2"]').val(json.campo_livre2);
                        $('[name="campo_livre3"]').val(json.campo_livre3);
                        $('[name="campo_livre4"]').val(json.campo_livre4);
                        $('[name="campo_livre5"]').val(json.campo_livre5);
                    } else {
                        alert('Esta é a versão mais recente');
                    }
                    // $('#btnCopiarVersaoAnterior').html('Copiar versão anterior <span class="caret"></span>').prop('disabled', false);
                    if (estrutura === 0) {
                        $('#btnCopiarVersaoAnterior').html('Copiar estrutura');
                    } else {
                        $('#btnCopiarVersaoAnterior1').html('Copiar estrutura e conteúdo');
                    }
                    $('#btnCopiarVersaoAnterior, #btnCopiarVersaoAnterior1').prop('disabled', false);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    // $('#btnCopiarVersaoAnterior').html('Copiar versão anterior <span class="caret"></span>').prop('disabled', false);
                    if (estrutura === 0) {
                        $('#btnCopiarVersaoAnterior').html('Copiar estrutura');
                    } else {
                        $('#btnCopiarVersaoAnterior1').html('Copiar estrutura e conteúdo');
                    }
                    $('#btnCopiarVersaoAnterior, #btnCopiarVersaoAnterior1').prop('disabled', false);
                }
            });
        }


        function editVersao(id) {
            save_method = 'update';
            $('#form')[0].reset(); // reset form on modals
            $('.form-group').removeClass('has-error'); // clear error class
            $('.help-block').empty(); // clear error string

            //Ajax Load data from ajax
            $.ajax({
                url: "<?= site_url('job-descriptor/ajax-edit') ?>",
                type: "GET",
                dataType: "JSON",
                data: {id: id},
                success: function (json) {
                    $('[name="id"]').val(json.id);
                    $('[name="id_versao_anterior"]').val('');
                    $('[name="versao_homologada"]').prop('checked', json.versao_homologada === '1');
                    $('[name="id_empresa"]').val(json.id_empresa);
                    $('[name="id_cargo"]').val(json.id_cargo);
                    $('[name="id_funcao"]').val(json.id_funcao);
                    $('[name="versao"]').val(json.versao);

                    $('#estruturas').val(json.estruturas);
                    demo1.bootstrapDualListbox('refresh', true);

                    $('[name="campo_livre1"]').val(json.campo_livre1);
                    $('[name="campo_livre2"]').val(json.campo_livre2);
                    $('[name="campo_livre3"]').val(json.campo_livre3);
                    $('[name="campo_livre4"]').val(json.campo_livre4);
                    $('[name="campo_livre5"]').val(json.campo_livre5);
                    $('#versao_referencia').html($(json.versao_referencia).html());

                    // $('#modal_form').modal('show');
                    modalForm.show();
                    $('.modal-title').text('Editar versão de cargo/função'); // Set title to Bootstrap modal title

                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }


        function editRespondentes(id) {
            $('#form_respondentes')[0].reset(); // reset form on modals
            $('.form-group').removeClass('has-error'); // clear error class
            $('.help-block').empty(); // clear error string

            //Ajax Load data from ajax
            $.ajax({
                url: "<?= site_url('job-descriptor/ajax-respondentes') ?>",
                type: "GET",
                dataType: "JSON",
                data: {id: id},
                success: function (json) {
                    $('#form_respondentes [name="id_descritor"]').val(json.id_descritor);
                    $('#respondentes').val(json.id_usuario);
                    $('.filtro').val('');
                    demo2.bootstrapDualListbox('refresh', true);

                    $('.modal-title').text('Gerenciar colaboradores respondentes');
                    // $('#modal_respondentes').modal('show');
                    modalRespondentes.show();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }


        function reloadTable() {
            table.ajax.reload(null, false); //reload datatable ajax
        }


        function save() {
            $('#btnSave').text('Salvando...'); //change button text
            $('#btnSave').attr('disabled', true); //set button disable
            let url;
            if (save_method === 'add') {
                url = "<?= site_url('job-descriptor/ajax-add') ?>";
            } else {
                url = "<?= site_url('job-descriptor/ajax-update') ?>";
            }

            // ajax adding data to database
            $.ajax({
                url: url,
                type: "POST",
                data: $('#form').serialize(),
                dataType: "JSON",
                success: function (json) {
                    if (json.status) //if success close modal and reload ajax table
                    {
                        // $('#modal_form').modal('hide');
                        modalForm.hide();
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }

                    $('#btnSave').text('Salvar'); //change button text
                    $('#btnSave').attr('disabled', false); //set button enable
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                    $('#btnSave').text('Salvar'); //change button text
                    $('#btnSave').attr('disabled', false); //set button enable
                }
            });
        }


        function saveRespondentes() {
            $('#btnSaveRespondentes').text('Salvando...'); //change button text
            $('#btnSaveRespondentes').attr('disabled', true); //set button disable

            // ajax adding data to database
            $.ajax({
                url: "<?= site_url('job-descriptor/ajax-save-respondentes') ?>",
                type: "POST",
                data: $('#form_respondentes').serialize(),
                dataType: "JSON",
                success: function (data) {
                    if (data.status) //if success close modal and reload ajax table
                    {
                        // $('#modal_respondentes').modal('hide');
                        modalRespondentes.hide();
                        reloadTable();
                    }

                    $('#btnSaveRespondentes').text('Salvar'); //change button text
                    $('#btnSaveRespondentes').attr('disabled', false); //set button enable
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                    $('#btnSaveRespondentes').text('Salvar'); //change button text
                    $('#btnSaveRespondentes').attr('disabled', false); //set button enable
                }
            });
        }


        function deleteVersao(id) {
            if (confirm('Deseja remover?')) {
                // ajax delete data to database
                $.ajax({
                    url: "<?= site_url('job-descriptor/ajax-delete') ?>",
                    type: "POST",
                    dataType: "JSON",
                    data: {id: id},
                    success: function (data) {
                        //if success reload ajax table
                        // $('#modal_form').modal('hide');
                        modalForm.hide();
                        reloadTable();
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
//                    alert('Error deleting data');
                    }
                });

            }
        }
    </script>
<?= $this->endSection() ?>