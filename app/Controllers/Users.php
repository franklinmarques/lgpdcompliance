<?php

namespace App\Controllers;

use App\Entities\User;
use App\Enums\UserAccessLevelEnum;
use App\Enums\UserStatusEnum;
use App\Enums\UserBondTypeEnum;
use App\Libraries\Auth;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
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
        $data = [
            'groups' => array_column($groups, 'nome', 'id'),
            'units' => ['' => 'Todas'],
            'departments' => ['' => 'Todos'],
            'areas' => ['' => 'Todas'],
            'sectors' => ['' => 'Todos'],
        ];
        return view('users', $data);
    }

    public function updateFilters(): bool|string
    {
        $units = (new CompanyUnitModel)
            ->where('id_grupo', $this->request->getGet('group'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = ['' => 'Todas'] + array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $this->request->getGet('unit'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = ['' => 'Todos'] + array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $this->request->getGet('department'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        $sectors = (new CompanySectorModel)
            ->where('id_area', $this->request->getGet('area'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = ['' => 'Todos'] + array_column($sectors, 'nome', 'id');
        $data = [
            'unit' => form_dropdown('', $units, $this->request->getGet('unit')),
            'department' => form_dropdown('', $departments, $this->request->getGet('department')),
            'area' => form_dropdown('', $areas, $this->request->getGet('area')),
            'sector' => form_dropdown('', $sectors, $this->request->getGet('sector')),
        ];
        return json_encode($data);
    }

    public function list(): bool|string
    {
        $qb = (new UserModel)->builder()->where('id_empresa', session('empresa'));
//        if ($groupId = $this->request->getPost('group')) {
//            $qb->where('a.id', $groupId);
//        }
//        if ($unitId = $this->request->getPost('unit')) {
//            $qb->where('b.id', $unitId);
//        }
        if ($departmentId = $this->request->getPost('department')) {
            $qb->where('id_depto', $departmentId);
        }
        if ($areaId = $this->request->getPost('aera')) {
            $qb->where('id_area', $areaId);
        }
        if ($sectorId = $this->request->getPost('sector')) {
            $qb->where('id_setor', $sectorId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $status = UserStatusEnum::labels();
        $levelAccess = UserAccessLevelEnum::labels();
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $status[$row->status] ?? null,
                $levelAccess[$row->nivel_acesso] ?? null,
                '<a href="' . url_to('users.edit', $row->id) . '" target="_blank" class="btn btn-sm btn-default" title="Editar usuário(a)"><i class="fa fa-pencil"></i></a>
                 <button class="btn btn-sm btn-danger" onclick="deleteUser(\'' . url_to('users.delete', intval($row->id)) . '\',\'' . $row->nome . '\',\'' . $row->id . '\')" title="Excluir usuário(a)"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function new(): string
    {
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $data = [
            'groups' => ['' => 'selecione...'] + array_column($groups, 'nome', 'id'),
            'bondTypes' => ['' => 'selecione...'] + UserBondTypeEnum::labels(),
            'levelAccess' => ['' => 'selecione...'] + UserAccessLevelEnum::labels(),
            'status' => ['' => 'selecione...'] + UserStatusEnum::labels(),
        ];
        return view('user_new', $data);
    }

    public function edit(int $id): string
    {
        $user = (new UserModel)->find($id);
        if (is_null($user)) {
            response()->setStatusCode(400);
            return view('errors/html/error_400', ['message' => 'Usuário(a) não encontrado(a).']);
        }
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = (new CompanyUnitModel)
            ->where('id_grupo', $user->id_grupo)
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $user->id_unidade)
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $user->id_depto)
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = (new CompanySectorModel)
            ->where('id_area', $user->id_area)
            ->orderBy('nome', 'asc')
            ->findAll();
        $data = [
            'user' => $user,
            'bondTypes' => ['' => 'selecione...'] + UserBondTypeEnum::labels(),
            'levelAccess' => ['' => 'selecione...'] + UserAccessLevelEnum::labels(),
            'status' => ['' => 'selecione...'] + UserStatusEnum::labels(),
            'groups' => ['' => 'selecione...'] + array_column($groups, 'nome', 'id'),
            'units' => ['' => 'selecione...'] + array_column($units, 'nome', 'id'),
            'departments' => ['' => 'selecione...'] + array_column($departments, 'nome', 'id'),
            'areas' => ['' => 'selecione...'] + array_column($areas, 'nome', 'id'),
            'sectors' => ['' => 'selecione...'] + array_column($sectors, 'nome', 'id'),
        ];
        return view('user_edit', $data);
    }

    public function updateStructures(): bool|string
    {
        $groupId = $this->request->getGet('id_grupo');
        $unitId = $groupId ? $this->request->getGet('id_unidade') : null;
        $departmentId = $unitId ? $this->request->getGet('id_departamento') : null;
        $areaId = $departmentId ? $this->request->getGet('id_area') : null;
        $sectorId = $areaId ? $this->request->getGet('id_setor') : null;

        $units = (new CompanyUnitModel)
            ->where('id_grupo', $groupId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = ['' => 'selecione...'] + array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $unitId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = ['' => 'selecione...'] + array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $departmentId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');
        $sectors = (new CompanySectorModel)
            ->where('id_area', $areaId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = ['' => 'selecione...'] + array_column($sectors, 'nome', 'id');
        $data = [
            'id_unidade' => form_dropdown('', $units, $unitId),
            'id_departamento' => form_dropdown('', $departments, $departmentId),
            'id_area' => form_dropdown('', $areas, $areaId),
            'id_setor' => form_dropdown('', $sectors, $sectorId),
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
        $model->setValidationRule('confirmar_senha', 'required_with[senha,confirmar_senha]|matches[senha]');
        if (!$model->validate($data)) {
            return $this->fail($model->errors(), 422);
//            return $this->response->setStatusCode(422)->setJSON(['message' => $model->errors()]);
        }
        if (!$model->insert($data)) {
            return $this->failServerError(message: $model->errors());
//            return $this->response->setStatusCode(500)->setJSON(['message' => $model->errors()]);
        }
        return $this->response->setJSON([
            'retorno' => 1,
            'aviso' => 'Usuário(a) criado(a) com sucesso',
            'redireciona' => 1,
            'pagina' => url_to('users.edit', $model->getInsertID()),
        ])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new User($this->request->getRawInput());
        $model = new UserModel;
        if (strlen($data->senha) > 0) {
            $data->confirmar_senha = (new Auth)->encryptPassword($data->confirmar_senha);
            $model->setValidationRule('confirmar_senha', 'required_with[senha,confirmar_senha]|matches[senha]');
        } else {
            unset($data->senha);
        }
        if (!$model->validate($data)) {
            return $this->fail($model->errors(), 422);
        }
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(500);
        }
        return $this->response->setJSON([
            'retorno' => 1,
            'aviso' => 'Usuário(a) atualizado(a) com sucesso',
            'redireciona' => 1,
            'pagina' => url_to('users.edit', $id),
        ]);
    }

    public function delete(int $id): ResponseInterface
    {
        (new UserModel)->delete($id);
        return $this->response->setJSON(['message' => 'Usuário(a) removido(a) com sucesso']);
    }
}
