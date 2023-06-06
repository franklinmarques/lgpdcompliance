<?php

namespace App\Controllers\Committees;

use App\Controllers\BaseController;
use App\Entities\Committee;
use App\Entities\CommitteeMember;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyUnit;
use App\Enums\CommitteeMemberFunctionEnum;
use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeMemberModel;
use App\Models\CommitteeModel;
use App\Models\CompanyUnitModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Members extends BaseController
{
    public function index(): string
    {
        $data = [
            'committees' => $this->getCommittes(),
//            'committeeTypes' => CommitteeTypeEnum::labels(),
            'functions' => ['' => 'selecione...'] + CommitteeMemberFunctionEnum::labels(),
        ];
        return view('committees/members', $data);
    }

    private function getCommittes(): array
    {
        $committee = (new CommitteeModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')
            ->findAll();
        return array_column($committee, 'nome', 'id');
    }

    private function getUnits(): array
    {
        $units = (new CompanyUnitModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        return array_column($units, 'nome', 'id');
    }

    private function getDepartments($unitId): array
    {
        $unit = new CompanyUnit;
        $unit->id = $unitId;
        $departments = $unit->getDepartments();
        asort($departments);
        return array_column($departments, 'nome', 'id');
    }

    private function getAreas($departmentId): array
    {
        $department = new CompanyDepartment;
        $department->id = $departmentId;
        $areas = $department->getAreas();
        asort($areas);
        return array_column($areas, 'nome', 'id');
    }

    private function getSectors($areaId): array
    {
        $area = new CompanyArea;
        $area->id = $areaId;
        $sectors = $area->getSectors();
        asort($sectors);
        return array_column($sectors, 'nome', 'id');
    }

    private function getUsers($unitId, $departmentId, $areaId, $sectorId): array
    {
        $userModel = (new UserModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->where('tipo', UserTypeEnum::FUNCIONARIO->value)
            ->whereIn('status', [UserStatusEnum::ATIVO->value, UserStatusEnum::EM_EXPERIENCIA->value]);
        if ($unitId) {
            $userModel->where('id_unidade', $unitId);
        }
        if ($departmentId) {
            $userModel->where('id_depto', $departmentId);
        }
        if ($areaId) {
            $userModel->where('id_area', $areaId);
        }
        if ($sectorId) {
            $userModel->where('id_setor', $sectorId);
        }
        $users = $userModel->orderBy('nome', 'asc')->findAll();
        return array_column($users, 'nome', 'id');
    }

    public function list(): bool|string
    {
        $qb = (new CommitteeModel)->builder()
            ->select('a.nome AS comite, a.id')
            ->select('c.nome AS usuario, d.nome AS unidade, e.nome AS departamento, f.nome AS area')
            ->select('g.nome AS setor, b.data_adesao, b.data_desligamento, b.id AS id_membro')
            ->select("DATE_FORMAT(b.data_adesao, '%d/%m/%Y') AS data_adesao_de", false)
            ->select("DATE_FORMAT(b.data_desligamento, '%d/%m/%Y') AS data_desligamento_de", false)
            ->from('comites a')
            ->join('comite_membros b', 'b.id_comite = a.id', 'left')
            ->join('usuarios c', 'c.id = b.id_usuario', 'left')
            ->join('empresa_unidades d', 'd.id = b.id_unidade', 'left')
            ->join('empresa_departamentos e', 'e.id = b.id_departamento', 'left')
            ->join('empresa_areas f', 'f.id = b.id_area', 'left')
            ->join('empresa_setores g', 'g.id = b.id_setor', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($committeeId = $this->request->getPost('committee_id')) {
            $qb->where('a.id', $committeeId);
        }
        $sql = $qb->groupBy('b.id')->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_membro) {
                $btnMember = '<button class="btn btn-sm btn-primary" onclick="editMember(\'' . url_to('committees.edit_member', $row->id_membro) . '\')" title="Editar membro de comitê"><i class="fa fa-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" onclick="deleteMember(\'' . url_to('committees.delete_member', $row->id_membro) . "','" . $row->usuario . '\')" title="Excluir membro de comitê"><i class="fa fa-trash"></i></button>';
            } else {
                $btnMember = '<button class="btn btn-sm btn-primary" disabled title="Editar membro de comitê"><i class="fa fa-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" disabled title="Excluir membro de comitê"><i class="fa fa-trash"></i></button>';
            }
            $data[] = [
                $row->comite,
                '<button class="btn btn-sm btn-primary" onclick="editCommittee(\'' . url_to('committees.edit', $row->id) . '\')" title="Editar comitê"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCommittee(\'' . url_to('committees.delete', $row->id) . "','" . $row->comite . '\')" title="Excluir comitê"><i class="fa fa-trash"></i></button>',
                $row->usuario,
                $row->unidade,
                $row->departamento,
                $row->area,
                $row->setor,
                $row->data_adesao_de,
                $row->data_desligamento_de,
                $btnMember,
            ];
        }
        $output->data = $data;
        $output->committees = form_dropdown('', ['' => 'Todos'] + $this->getCommittes(), $committeeId);
        return json_encode($output);
    }

    public function newMember(): ResponseInterface|false|string
    {
        $data = [
            'id_comite' => form_dropdown('', ['' => 'selecione...'] + $this->getCommittes()),
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits()),
        ];
        return json_encode($data);
    }

    public function edit($id): ResponseInterface|false|string
    {
        $data = (new CommitteeModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Comitê não encontrado')->setStatusCode(400);
        }
        return json_encode($data);
    }

    public function editMember($id): ResponseInterface|false|string
    {
        $data = (new CommitteeMemberModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Membro de comitê não encontrado')->setStatusCode(400);
        }
        $where = [
            $data->id_unidade,
            $data->id_departamento,
            $data->id_area,
            $data->id_setor,
        ];
        $data->dropdowns = [
            'id_comite' => form_dropdown('', ['' => 'selecione...'] + $this->getCommittes(), $data->id_comite),
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits(), $data->id_unidade),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $this->getDepartments($data->id_unidade), $data->id_departamento),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $this->getAreas($data->id_departamento), $data->id_area),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $this->getSectors($data->id_area), $data->id_setor),
            'id_usuario' => form_dropdown('', ['' => 'selecione...'] + $this->getUsers(...$where), $data->id_usuario),
        ];
        return json_encode($data);
    }

    public function getStructures(): false|string
    {
        $unitId = $this->request->getGet('id_unidade');
        $departmentId = $this->request->getGet('id_departamento');
        $areaId = $this->request->getGet('id_area');
        $sectorId = $this->request->getGet('id_setor');
        $userId = $this->request->getGet('id_usuario');
        $departments = $this->getDepartments($unitId);
        $areas = array_key_exists($departmentId, $departments) ? $this->getAreas($departmentId) : [];
        $sectors = array_key_exists($areaId, $areas) ? $this->getSectors($areaId) : [];
        $data = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits(), $unitId),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $departments, $departmentId),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $areaId),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sectorId),
            'id_usuario' => form_dropdown('', ['' => 'selecione...'] + $this->getUsers($unitId, $departmentId, $areaId, $sectorId), $userId),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new Committee($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CommitteeModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Comitê criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createMember(): ResponseInterface
    {
        $data = new CommitteeMember($this->request->getPost());
        $model = new CommitteeMemberModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Membro do comitê criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new Committee($this->request->getRawInput());
        $model = new CommitteeModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Comitê atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateMember($id)
    {
        $data = new CommitteeMember($this->request->getRawInput());
        $model = new CommitteeMemberModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Membro do comitê atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CommitteeModel)->delete($id);
        return $this->response->setJSON(['message' => 'Comitê removido com sucesso']);
    }

    public function deleteMember($id): ResponseInterface
    {
        (new CommitteeMemberModel)->delete($id);
        return $this->response->setJSON(['message' => 'Membro do comitê removido com sucesso']);
    }
}
