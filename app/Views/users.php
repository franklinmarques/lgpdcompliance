<?php
/**
 * @var array $genders
 * @var array $states
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 * @var array $offices
 * @var array $statuses
 * @var array $accessLevels
 * @var array $bondTypes
 * @var array $contracts
 * @var array $costCenters
 * @var array $bankAccountTypes
 * @var array $bankAccountPersons
 */
?>


<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-default">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Cadastro de usuários</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <h5 class="card-title text-center">Gerenciar usuários</h5>
        <div class="row-cols-auto mb-1" id="standard_add_button">
            <button id="new_standard" class="btn btn-primary" onclick="addUser()"><i
                    class="fa fa-plus"></i> Novo usuário
            </button>
        </div>
        <form id="users_search" class="row align-items-end g-3 mt-2 mb-4">
            <div class="col">
                <label for="group" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('group', ['' => 'Todos'] + $groups, '', 'id="group" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="unit" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('unit', $units, '', 'id="unit" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('department', $departments, '', 'id="department" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('area', $areas, '', 'id="area" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
            <div class="col">
                <label for="sector" class="form-label">Filtrar por setor</label>
                <?= form_dropdown('sector', $sectors, '', 'id="sector" onchange="tableUser.draw()" class="form-select"'); ?>
            </div>
            <div class="col-auto">
                <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
                </button>
            </div>
        </form>
        <table id="table_user" class="table table-sm mt-5 w-100">
            <thead>
            <tr class="mt-3">
                <th>Cód.</th>
                <th>Nome</th>
                <th>Unidade</th>
                <th>Departamento</th>
                <th>Área</th>
                <th>Setor</th>
                <th>Status</th>
                <th>Nível de acesso</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_user" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100">Adicionar usuário</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_user" autocomplete="off">
                    <fieldset>
                        <legend>Dados pessoais</legend>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_name" class="form-label">Nome <i class="text-danger">*</i></label>
                                <input id="user_name" name="nome" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <!--<div class="col-12 col-md mb-3">
                                <label for="user_mother_name" class="form-label">Nome da mãe</label>
                                <input id="user_mother_name" name="nome_mae" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_father_name" class="form-label">Nome do pai</label>
                                <input id="user_father_name" name="nome_pai" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">-->
                            <div class="col-12 col-md-3 mb-3">
                                <label for="user_cpf" class="form-label">CPF <i class="text-danger">*</i></label>
                                <input id="user_cpf" name="cpf" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <!--<div class="col-12 col-md mb-3">
                                <label for="user_rg" class="form-label">RG</label>
                                <input id="user_rg" name="rg" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_pis" class="form-label">PIS</label>
                                <input id="user_pis" name="pis" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-3 mb-3">
                                <label for="user_cnpj" class="form-label">CNPJ</label>
                                <input id="user_cnpj" name="cnpj" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-2 mb-3">
                                    <label for="user_birth_date" class="form-label">Data de nascimento</label>
                                    <input name="data_nascimento" id="user_birth_date"
                                           class="form-control flatpickr text-center">
                                    <div class="invalid-feedback"></div>
                                </div>-->
                            <div class="col-6 col-md-auto mb-3">
                                <label for="user_gender" class="form-label">Sexo</label>
                                <?= form_dropdown('sexo', $genders, '', 'id="user_gender" class="form-select"') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <hr>
                    <fieldset>
                        <legend>Configurações pessoais</legend>
                        <div class="row">
                            <div class="col-12 col-md mb-3">
                                <label for="user_email" class="form-label">Email <i class="text-danger">*</i></label>
                                <input id="user_email" name="email" class="form-control" type="email">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_password" class="form-label">Senha</label>
                                <input id="user_password" name="senha" class="form-control" type="password">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_password_confirmation" class="form-label">Confirmar senha</label>
                                <input id="user_password_confirmation" name="confirmar_senha" class="form-control"
                                       type="password">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <!--<div class="row">
                            <div class="col-12 col-md mb-3">
                                <label for="user_geolocation_1" class="form-label">Geolocalização 1</label>
                                <div class="input-group">
                                    <input id="user_geolocation_1" name="geolocalizacao_1" class="form-control"
                                           aria-describedby="user_geolocation_1_addon">
                                    <button class="btn btn-outline-primary" type="button"
                                            id="user_geolocation_1_addon" onclick="getCurrentGeolocation(this)">Obter
                                        geolocalização atual
                                    </button>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_geolocation_2" class="form-label">Geolocalização 2</label>
                                <div class="input-group">
                                    <input id="user_geolocation_2" name="geolocalizacao_2" class="form-control"
                                           aria-describedby="user_geolocation_2_addon">
                                    <button class="btn btn-outline-primary" type="button"
                                            id="user_geolocation_2_addon" onclick="getCurrentGeolocation(this)">Obter
                                        geolocalização atual
                                    </button>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>-->
                        <div class="row align-items-end">
                            <!--<div class="col-12 col-md-4 mb-3">
                                <label for="user_ip_address_1" class="form-label">Endereço IP 1</label>
                                <input id="user_ip_address_1" name="endereco_ip1" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_ip_address_2" class="form-label">Endereço IP 2</label>
                                <input id="user_ip_address_2" name="endereco_ip2" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>-->
                            <div class="col-12 col-md-auto mb-3">
                                <div class="form-check">
                                    <input id="user_collapse_menu_on_start" name="recolher_menu"
                                           class="form-check-input" type="checkbox" value="1">
                                    <label for="user_collapse_menu_on_start" class="form-check-label">
                                        Recolher menu ao iniciar
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md mb-3">
                                <label for="user_digital_signature" class="form-label">Assinatura digital</label>
                                <input id="user_digital_signature" name="assinatura_digital" class="form-control"
                                       type="file" accept="image/*">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-7 mb-3">
                                <label for="user_homepage" class="form-label">Página inicial</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="user_homepage_addon"><?= base_url() ?></span>
                                    <input id="user_homepage" name="pagina_inicial" class="form-control"
                                           aria-describedby="user_homepage_addon">
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <hr>
                    <fieldset>
                        <legend>Localização</legend>
                        <div class="row">
                            <!--<div class="col-12 col-md-2 mb-3">
                                <label for="user_post_code" class="form-label">CEP</label>
                                <input name="cep" id="user_post_code" class="form-control" onchange="getFullAddress()">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_street_name" class="form-label">Logradouro</label>
                                <input name="logradouro" id="user_street_name" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-2 mb-3">
                                <label for="user_street_number" class="form-label">Número</label>
                                <input name="numero" id="user_street_number" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-3 mb-3">
                                <label for="user_complement" class="form-label">Complemento</label>
                                <input name="complemento" id="user_complement" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-auto mb-3">
                                <label for="user_state_id" class="form-label">U. F.</label>
                                <?php /*= form_dropdown('id_estado', $states, '', 'id="user_state_id" class="form-select" onchange="getCities()"') */ ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_city_id" class="form-label">Cidade</label>
                                <select name="id_cidade" id="user_city_id" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_neighborhood" class="form-label">Bairro</label>
                                <input name="bairro" id="user_neighborhood" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>-->
                            <div class="col-12 col-md-5 mb-3">
                                <label for="user_phones" class="form-label">Telefones</label>
                                <input name="telefones" id="user_phones" class="form-control tags"
                                       data-role="tagsinput">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <hr>
                    <fieldset>
                        <legend>Dados cadastrais</legend>
                        <div class="row">
                            <div class="col-12 col-md-2 mb-3">
                                <label for="user_enrollment" class="form-label">Matrícula</label>
                                <input name="matricula" id="user_enrollment" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-auto mb-3">
                                <label for="user_status" class="form-label">Status</label>
                                <?= form_dropdown('status', $statuses, '', 'id="user_status" class="form-select"') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-auto mb-3">
                                <label for="user_access_level" class="form-label">Nível de acesso</label>
                                <?= form_dropdown('nivel_acesso', $accessLevels, '', 'id="user_access_level" class="form-select"') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-auto mb-3">
                                <label for="user_bond_type" class="form-label">Tipo de vínculo</label>
                                <?= form_dropdown('tipo_vinculo', $bondTypes, '', 'id="user_bond_type" class="form-select"') ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <!--</div>
                            <div class="row">-->
                            <!--<div class="col-12 col-md mb-3">
                                <label for="user_contract" class="form-label">Contrato</label>
                                <?php /*= form_dropdown('contrato', $contracts, '', 'id="user_contract" class="form-select"') */ ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-2 mb-3">
                                <label for="user_cost_center" class="form-label">Centro de custo</label>
                                <?php /*= form_dropdown('centro_custo', $costCenters, '', 'id="user_cost_center" class="form-select"') */ ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_legal_entity_code" class="form-label">Código PJ</label>
                                <input id="user_legal_entity_code" name="codigo_pj" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>-->
                        </div>
                        <div class="row">
                            <div class="col-12 col-md mb-3">
                                <label for="user_group_id" class="form-label">Grupo</label>
                                <?= form_dropdown('id_grupo', ['' => 'selecione...'] + $groups, '', 'id="user_group_id" onchange="filterStructures()" class="form-select"'); ?>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_unit_id" class="form-label">Unidade</label>
                                <select id="user_unit_id" name="id_unidade" class="form-select"
                                        onchange="filterStructures()">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_department_id" class="form-label">Departamento</label>
                                <select id="user_department_id" name="id_depto" class="form-select"
                                        onchange="filterStructures()">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md mb-3">
                                <label for="user_area_id" class="form-label">Áera</label>
                                <select id="user_area_id" name="id_area" class="form-select"
                                        onchange="filterStructures()">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_sector_id" class="form-label">Setor</label>
                                <select id="user_sector_id" name="id_setor" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_office_id" class="form-label">Cargo</label>
                                <?= form_dropdown('id_cargo', $offices, '', 'id="user_office_id" onchange="filterFunctions()" class="form-select"'); ?>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_function_id" class="form-label">Função</label>
                                <select id="user_function_id" name="id_funcao" class="form-select">
                                    <option value="">selecione...</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <!--<div class="col-12 col-md mb-3">
                                <label for="user_municipality_of_work" class="form-label">Município de trabalho</label>
                                <input name="municipio" id="user_municipality_of_work" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_workplace" class="form-label">Local de trabalho</label>
                                <input name="local_trabalho" id="user_workplace" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_corporate_name" class="form-label">Razão social</label>
                                <input id="user_corporate_name" name="razao_social" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_fantasy_name" class="form-label">Nome fantasia</label>
                                <input id="user_fantasy_name" name="nome_fantasia" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-2 mb-3">
                                <label for="user_admission_date" class="form-label">Data de admissão</label>
                                <input id="user_admission_date" name="data_admissao"
                                       class="form-control text-center flatpickr">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-2 mb-3">
                                <label for="user_demission_date" class="form-label">Data de demissão</label>
                                <input id="user_demission_date" name="data_demissao"
                                       class="form-control text-center flatpickr">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_transport_card_name" class="form-label">Nome do cartão VT</label>
                                <input id="user_transport_card_name" name="nome_cartao" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-3 mb-3">
                                <label for="user_transport_voucher_value" class="form-label">Valor do
                                    vale-transporte</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="user_transport_voucher_value_addon">R$</span>
                                    <input id="user_transport_voucher_value" name="valor_vt" class="form-control"
                                           aria-describedby="user_transport_voucher_value_addon">
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>-->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="user_general_remarks_history" class="form-label">Observações gerais
                                    (histórico)</label>
                                <textarea id="user_general_remarks_history" name="observacoes_historico"
                                          class="form-control"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <hr>
                    <!--<fieldset>
                        <legend>Dados bancários</legend>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_bank_name" class="form-label">Nome do banco</label>
                                <input name="nome_banco" id="user_bank_name" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_bank_agency" class="form-label">Agência</label>
                                <input name="agencia_bancaria" id="user_bank_agency" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md mb-3">
                                <label for="user_bank_account" class="form-label">Conta</label>
                                <input name="conta_bancaria" id="user_bank_account" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-auto mb-3">
                                <label for="user_bank_account_type" class="form-label">Tipo de conta</label>
                                <?php /*= form_dropdown('tipo_conta_bancaria', $bankAccountTypes, '', 'id="user_bank_account_type" class="form-select"') */ ?>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <label for="user_bank_account_operation" class="form-label">Operação</label>
                                <input name="operacao_conta_bancaria" id="user_bank_account_operation"
                                       class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 col-md-auto mb-3">
                                <label for="user_bank_account_phisical_person" class="form-label">Pessoa da
                                    conta</label>
                                <?php /*= form_dropdown('pessoa_conta_bancaria', $bankAccountPersons, '', 'id="user_bank_account_phisical_person" class="form-select"') */ ?>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>-->
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveUser" onclick="saveUser()">Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let save_method;
    let userId;

    const calendar = flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
        altFormat: 'd/m/Y',
        altInput: true,
        static: true,
    });
    Inputmask('999.999.999-99').mask(document.getElementById('user_cpf'));
    // Inputmask('99.999.999-9').mask(document.getElementById('user_rg'));
    // Inputmask('999.99999.99-9').mask(document.getElementById('user_pis'));
    // Inputmask('99.999.999.9999-99').mask(document.getElementById('user_cnpj'));
    // Inputmask('99999-999').mask(document.getElementById('user_post_code'));
    /*Inputmask({
        mask: '999.999.999,99',
        numericInput: true,
        rightAlign: true,
    }).mask(document.getElementById('user_transport_voucher_value'));*/

    const tagify = new Tagify(document.getElementById('user_phones'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    const modalUser = new bootstrap.Modal(document.getElementById('modal_user'));

    let tableUser = new DataTable('#table_user', {
        processing: true,
        serverSide: true,
        iDisplayLengt: 500,
        ajax: {
            url: '<?= url_to('users.list') ?>',
            type: 'POST',
            data: function (d) {
                Object.assign(d, $('#users_search').serializeArray().map(function (x) {
                    this[x.name] = x.value;
                    return this;
                }.bind({}))[0]);
                return d;
            }
        },
        columnDefs: [
            {
                width: '20%',
                targets: [1, 2, 3, 4, 5]
            },
            {
                className: 'text-center text-nowrap',
                targets: [-1],
                orderable: false,
                searchable: false
            }
        ]
    });

    function updateFilters() {
        $.ajax({
            url: '<?= url_to('users.update_filters') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#users_search').serialize(),
            beforeSend: function () {
                $('#clearFilter').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#users_search [name="' + key + '"]').html($(value).html());
                });
                tableUser.draw();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }

    function addUser() {
        $.ajax({
            url: '<?= url_to('users.filter_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: $('#users_search').serialize(),
            beforeSend: function () {
                $('#form_user')[0].reset();
                $('#form_user [name="id"]').val('');
                $('#form_user').find('input, select, textarea').removeClass('is-invalid');
                $('#form_user').find('div.invalid-feedback').html('');
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('#modal_user .combo_nivel1').hide();
                $('#user_group_id').val($('#group').val());
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_user [name="' + key + '"]').html($(value).html());
                });
                $('#modal_user .modal-title').text('Adicionar novo usuário');
                save_method = 'add';
                modalUser.show();
            },
            complete: function () {
                $('#clearFilter').prop('disabled', false);
            }
        });
    }

    function getCurrentGeolocation(button) {
        const field = document.getElementById(button.id.replace('_addon', ''));
        const divInvalidFeedback = field.parentNode.parentNode.querySelector('div.invalid-feedback');
        let showPosition;
        let showError;
        button.disabled = true;
        field.classList.remove('is-invalid');
        divInvalidFeedback.removeAttribute('style');
        divInvalidFeedback.innerText = ''

        new Promise((resolve, reject) => {
            if (navigator.geolocation) {
                showPosition = function (position) {
                    const latitude = position.coords.latitude.toFixed(3);
                    const longitude = position.coords.longitude.toFixed(3);
                    resolve('latitude: "' + latitude + '", longitude: "' + longitude + '"');
                };
                showError = function () {
                    reject('A geolocalização atual é inválida.');
                };
                navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
            } else {
                reject('A geolocalização não está habilitada neste navegador.');
            }
        }).then((data) => {
            field.value = data;
        }).catch((err) => {
            field.classList.add('is-invalid');
            divInvalidFeedback.style.display = 'block';
            divInvalidFeedback.innerText = err;
        }).finally(() => {
            button.disabled = false;
        })
    }

    function getFullAddress() {
        const postCode = $('#user_post_code').val().replace(/[^0-9]/gi, '');
        if (postCode.length < 8) {
            return;
        }
        $.ajax({
            url: '<?= url_to('users.full_address') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                post_code: postCode
            },
            beforeSend: function () {
                $('#user_post_code, #user_street_name, #user_complement, #user_neighborhood, #user_city, #user_state').prop('disabled', true);
            },
            success: function (json) {
                if (json.error === undefined) {
                    $.each(json, function (key, value) {
                        const elem = $('#form_user [name="' + key + '"]');
                        if (key === 'cidade') {
                            elem.html($(value).html());
                        } else {
                            elem.val(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#user_post_code, #user_street_name, #user_complement, #user_neighborhood, #user_city, #user_state').prop('disabled', false);
            }
        });
    }

    function getCities() {
        $.ajax({
            url: '<?= url_to('users.cities') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                cod_uf: $('#user_state_id').val()
            },
            beforeSend: function () {
                $('#user_city_id, #user_state_id').prop('disabled', true);
            },
            success: function (json) {
                $('#user_city_id').html($(json.cities).html());
            },
            complete: function () {
                $('#user_city_id, #user_state_id').prop('disabled', false);
            }
        });
    }

    function editUser(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                save_method = 'update';
                $('#form_user')[0].reset();
                $('#form_user.form-group').removeClass('has-error');
                $('#form_user .help-block').empty();
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_user [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_user [name="' + key + '"]').val(value);
                    } else {
                        $('#form_user [name="' + key + '"][value="' + value + '"]').prop('checked', value === 1);
                    }
                });
                $.each(json.dropdowns, function (key, value) {
                    $('#form_user select[name="' + key + '"]').html($(value).html());
                });
                userId = json.id;
                $('#modal_user .modal-title').text('Editar usuário');
                modalUser.show();
            }
        });
    }

    function filterStructures() {
        $.ajax({
            url: '<?= url_to('users.filter_structures') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                group: $('#user_group_id').val(),
                unit: $('#user_unit_id').val(),
                department: $('#user_department_id').val(),
                area: $('#user_area_id').val(),
                sector: $('#user_sector_id').val(),
            },
            beforeSend: function () {
                $('#user_group_id, #user_unit_id, #user_department_id, #user_area_id, #user_sector_id').prop('disabled', true);
            },
            success: function (json) {
                $.each(json, function (key, value) {
                    $('#form_user select[name="' + key + '"]').html($(value).html());
                });
            },
            complete: function () {
                $('#user_group_id, #user_unit_id, #user_department_id, #user_area_id, #user_sector_id').prop('disabled', false);
            }
        });
    }

    function filterFunctions() {
        const form = $('#user_office_id, #user_function_id').serialize();
        $.ajax({
            url: '<?= url_to('users.filter_functions') ?>',
            type: 'GET',
            dataType: 'json',
            data: form,
            beforeSend: function () {
                $('#user_office_id, #user_function_id').prop('disabled', true);
            },
            success: function (json) {
                $('#user_function_id').html($(json.functions).html());
            },
            complete: function () {
                $('#user_office_id, #user_function_id').prop('disabled', false);
            }
        });
    }

    function saveUser() {
        let url;
        let type;
        if (save_method === 'add') {
            url = '<?= url_to('users.create') ?>'
            type = 'POST';
        } else {
            url = ('<?= url_to('users.update', 0) ?>').replace('0', userId);
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_user').serialize(),
            dataType: 'json',
            beforeSend: function () {
                clearErrors('#form_user');
                $('#btnSaveUser').text('Salvando...').attr('disabled', true);
            },
            success: function (json) {
                modalUser.hide();
                tableUser.draw();
            },
            error: function (event) {
                showErrors('#form_user', event);
            },
            complete: function () {
                $('#btnSaveUser').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteUser(url, label, id) {
        confirmDeletion('Deseja remover "' + label + '" (Cód. #' + id + ') da lista de usuários?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: function () {
                    tableUser.draw();
                }
            });
        })
    }
</script>
<?= $this->endSection() ?>
