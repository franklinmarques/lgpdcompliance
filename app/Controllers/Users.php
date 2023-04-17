<?php

namespace App\Controllers;

use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyFunction;
use App\Entities\CompanyGroup;
use App\Entities\CompanyOffice;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Entities\FederativeUnit;
use App\Entities\User;
use App\Enums\GenderEnum;
use App\Enums\UserAccessLevelEnum;
use App\Enums\UserBankAccountTypeEnum;
use App\Enums\UserPersonKindEnum;
use App\Enums\UserStatusEnum;
use App\Enums\UserBondTypeEnum;
use App\Libraries\Auth;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyFunctionModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanyOfficeModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use App\Models\FederativeUnitModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use ReflectionException;

class Users extends BaseController
{
    use ResponseTrait;

    public function index(): string
    {
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $offices = (new CompanyOfficeModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $states = (new FederativeUnitModel)->orderBy('uf')->findAll();
        $data = [
            'genders' => ['' => 'selecione...'] + GenderEnum::labels(),
            'states' => ['' => '--'] + array_column($states, 'uf', 'cod_uf'),
            'groups' => array_column($groups, 'nome', 'id'),
            'units' => ['' => 'Todas'],
            'departments' => ['' => 'Todos'],
            'areas' => ['' => 'Todas'],
            'sectors' => ['' => 'Todos'],
            'offices' => ['' => 'selecione...'] + array_column($offices, 'nome', 'id'),
            'statuses' => ['' => 'selecione...'] + UserStatusEnum::labels(),
            'accessLevels' => ['' => 'selecione...'] + UserAccessLevelEnum::labels(),
            'bondTypes' => ['' => 'selecione...'] + UserBondTypeEnum::labels(),
            'contracts' => ['' => 'selecione...'],
            'costCenters' => ['' => 'selecione...'],
            'bankAccountTypes' => ['' => 'selecione...'] + UserBankAccountTypeEnum::labels(),
            'bankAccountPersons' => ['' => 'selecione...'] + UserPersonKindEnum::labels(),
        ];
        return view('users', $data);
    }

    public function updateFilters(): bool|string
    {
        $group = new CompanyGroup(['id' => $this->request->getGet('group')]);
        $unit = new CompanyUnit(['id' => $group->id ? $this->request->getGet('unit') : null]);
        $department = new CompanyDepartment(['id' => $unit->id ? $this->request->getGet('department') : null]);
        $area = new CompanyArea(['id' => $department->id ? $this->request->getGet('area') : null]);
        $sector = new CompanySector(['id' => $area->id ? $this->request->getGet('sector') : null]);

        $units = array_column($group->units, 'nome', 'id');
        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($units);
        asort($departments);
        asort($areas);
        asort($sectors);

        $data = [
            'unit' => form_dropdown('', ['' => 'selecione...'] + $units, $unit->id),
            'department' => form_dropdown('', ['' => 'selecione...'] + $departments, $department->id),
            'area' => form_dropdown('', ['' => 'selecione...'] + $areas, $area->id),
            'sector' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sector->id),
        ];
        return json_encode($data);
    }

    public function list(): bool|string
    {
        $qb = (new UserModel)->builder()
            ->select('a.id, a.nome, b.nome AS unit, c.nome AS department', false)
            ->select('d.nome AS area, e.nome AS sector, a.status, a.nivel_acesso', false)
            ->from('usuarios a')
            ->join('empresa_unidades b', 'b.id = a.id_unidade', 'left')
            ->join('empresa_departamentos c', 'c.id = a.id_depto', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->join('empresa_setores e', 'e.id = a.id_setor', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($groupId = $this->request->getPost('group')) {
            $qb->where('a.id_grupo', $groupId);
        }
        if ($unitId = $this->request->getPost('unit')) {
            $qb->where('b.id_unidade', $unitId);
        }
        if ($departmentId = $this->request->getPost('department')) {
            $qb->where('a.id_depto', $departmentId);
        }
        if ($areaId = $this->request->getPost('aera')) {
            $qb->where('a.id_area', $areaId);
        }
        if ($sectorId = $this->request->getPost('sector')) {
            $qb->where('a.id_setor', $sectorId);
        }
        $sql = $qb->groupBy('a.id')->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $status = UserStatusEnum::labels();
        $levelAccess = UserAccessLevelEnum::labels();
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $row->unit,
                $row->department,
                $row->area,
                $row->sector,
                $status[$row->status] ?? null,
                $levelAccess[$row->nivel_acesso] ?? null,
                '<button class="btn btn-sm btn-primary" onclick="editUser(\'' . url_to('users.edit', intval($row->id)) . '\')" title="Editar usuário(a)"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteUser(\'' . url_to('users.delete', intval($row->id)) . '\',\'' . $row->nome . '\',\'' . $row->id . '\')" title="Excluir usuário(a)"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit(int $id): string
    {
        $user = (new UserModel)->find($id);
        if (is_null($user)) {
            response()->setStatusCode(400);
            return view('errors/html/error_400', ['message' => 'Usuário(a) não encontrado(a).']);
        }
        unset($user->senha);
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $groups = ['' => 'selecione...'] + array_column($groups, 'nome', 'id');
        $units = (new CompanyUnitModel)
            ->where('id_grupo', $user->id_grupo)
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = ['' => 'selecione...'] + array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $user->id_unidade)
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = ['' => 'selecione...'] + array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $user->id_depto)
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');
        $sectors = (new CompanySectorModel)
            ->where('id_area', $user->id_area)
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = ['' => 'selecione...'] + array_column($sectors, 'nome', 'id');
        $offices = (new CompanyOfficeModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $offices = ['' => 'selecione...'] + array_column($offices, 'nome', 'id');
        $functions = (new CompanyFunctionModel)
            ->where('id_cargo', $user->id_cargo)
            ->orderBy('nome', 'asc')
            ->findAll();
        $functions = ['' => 'selecione...'] + array_column($functions, 'nome', 'id');
        $state = (new FederativeUnitModel)->where('cod_uf', $user->id_estado)->first();
        $cities = ['' => 'selecione...'];
        if (!is_null($state)) {
            $cities += array_column($state->getCities(), 'municipio', 'cod_mun');
        }
        $user->dropdown = [
            'id_grupo' => form_dropdown('', $groups, $user->id_grupo),
            'id_unidade' => form_dropdown('', $units, $user->id_unidade),
            'id_depto' => form_dropdown('', $departments, $user->id_depto),
            'id_area' => form_dropdown('', $areas, $user->id_area),
            'id_setor' => form_dropdown('', $sectors, $user->id_setor),
            'id_cargo' => form_dropdown('', $offices, $user->id_cargo),
            'id_funcao' => form_dropdown('', $functions, $user->id_funcao),
            'id_cidade' => form_dropdown('', $cities, $user->id_cidade),
        ];
        return json_encode($user);
    }


    public function getFullAddress()
    {
        $postCode = $this->request->getGet('post_code');
        $client = Services::curlrequest();
        $response = $client->get("https://viacep.com.br/ws/$postCode/json/", ['http_errors' => false]);
        $body = json_decode($response->getBody());
        if ($response->getStatusCode() >= 400) {
            return $this->response->setJSON(['error' => $response->getReasonPhrase()])
                ->setStatusCode($response->getStatusCode());
        } elseif (isset($body->erro)) {
            return $this->response->setJSON($body);
        }
        $state = (new FederativeUnitModel)->where('uf', $body->uf)->first();
        $cities = array_column($state->getCities(), 'municipio', 'cod_mun');
        $data = [
            'cep' => $body->cep,
            'logradouro' => $body->logradouro,
            'complemento' => $body->complemento,
            'bairro' => $body->bairro,
            'estado' => $state->cod_uf,
            'numero' => $body->unidade ?? null,
            'cidade' => form_dropdown('', ['' => 'selecione...'] + $cities, $body->ibge),
        ];
        return json_encode($data);
    }

    public function getCities(): false|string
    {
        $state = new FederativeUnit(['cod_uf' => $this->request->getGet('cod_uf')]);
        $cities = array_column($state->getCities(), 'municipio', 'cod_mun');
        $data = [
            'cities' => form_dropdown('', ['' => 'selecione...'] + $cities, ''),
        ];
        return json_encode($data);
    }

    public function filterStructures(): bool|string
    {
        $group = new CompanyGroup(['id' => $this->request->getGet('group')]);
        $unit = new CompanyUnit(['id' => $group->id ? $this->request->getGet('unit') : null]);
        $department = new CompanyDepartment(['id' => $unit->id ? $this->request->getGet('department') : null]);
        $area = new CompanyArea(['id' => $department->id ? $this->request->getGet('area') : null]);
        $sector = new CompanySector(['id' => $area->id ? $this->request->getGet('sector') : null]);

        $units = array_column($group->units, 'nome', 'id');
        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($units);
        asort($departments);
        asort($areas);
        asort($sectors);

        $data = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $units, $unit->id),
            'id_depto' => form_dropdown('', ['' => 'selecione...'] + $departments, $department->id),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $area->id),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sector->id),
        ];
        return json_encode($data);
    }

    public function filterFunctions(): bool|string
    {
        $office = new CompanyOffice(['id' => $this->request->getGet('id_cargo')]);
        $function = new CompanyUnit(['id' => $office->id ? $this->request->getGet('id_funcao') : null]);
        $functions = array_column($office->functions, 'nome', 'id');
        asort($functions);
        $data = [
            'functions' => form_dropdown('', ['' => 'selecione...'] + $functions, $function->id),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new User($this->request->getPost());
        $data->id_empresa = session('empresa');
        $data->confirmar_senha = (new Auth)->encryptPassword($data->confirmar_senha);
        $model = new UserModel;
        $model->setValidationRule('cpf', 'required|valid_cpf');
        $model->setValidationRule('confirmar_senha', 'required_with[senha,confirmar_senha]|matches[senha]');
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Usuário(a) cadastrado(a) com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new User($this->request->getRawInput());
        $model = new UserModel;
        $model->setValidationRule('cpf', 'required|valid_cpf');
        if (strlen($data->senha) > 0) {
            $data->confirmar_senha = (new Auth)->encryptPassword($data->confirmar_senha);
            $model->setValidationRule('confirmar_senha', 'required_with[senha,confirmar_senha]|matches[senha]');
        } else {
            unset($data->senha);
        }
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Usuário(a) atualizado(a) com sucesso']);
    }

    public function delete(int $id): ResponseInterface
    {
        (new UserModel)->delete($id);
        return $this->response->setJSON(['message' => 'Usuário(a) removido(a) com sucesso']);
    }
}
