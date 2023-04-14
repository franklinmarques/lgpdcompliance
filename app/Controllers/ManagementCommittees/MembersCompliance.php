<?php

namespace App\Controllers\ManagementCommittees;

use App\Controllers\BaseController;
use App\Entities\CommiteeComplianceMember;
use App\Enums\CommiteeMemberFunctionEnum;
use App\Libraries\DataTables;
use App\Models\CommiteeComplianceMemberModel;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class MembersCompliance extends BaseController
{
    public function index(): string
    {
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $users = (new UserModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $data = [
            'groups' => ['' => 'selecione...'] + array_column($groups, 'nome', 'id'),
            'users' => ['' => 'selecione...'] + array_column($users, 'nome', 'id'),
            'functions' => ['' => 'selecione...'] + CommiteeMemberFunctionEnum::labels(),
        ];
        return view('management_committees/members_compliance', $data);
    }

    public function list(): bool|string
    {
        $sql = (new CommiteeComplianceMemberModel)->builder()
            ->select('b.nome AS usuario, c.nome AS grupo, d.nome AS unidade')
            ->select('e.nome AS departamento, f.nome AS area, g.nome AS setor')
            ->select('a.data_adesao, a.data_desligamento, a.id')
            ->select("DATE_FORMAT(a.data_adesao, '%d/%m/%Y') AS data_adesao_de", false)
            ->select("DATE_FORMAT(a.data_desligamento, '%d/%m/%Y') AS data_desligamento_de", false)
            ->from('comite_compliance_membros a')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('empresa_grupos c', 'c.id = a.id_grupo', 'left')
            ->join('empresa_unidades d', 'd.id = a.id_unidade', 'left')
            ->join('empresa_departamentos e', 'e.id = a.id_departamento', 'left')
            ->join('empresa_areas f', 'f.id = a.id_area', 'left')
            ->join('empresa_setores g', 'g.id = a.id_setor', 'left')
            ->where('b.id_empresa', session('empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->usuario,
                $row->grupo,
                $row->unidade,
                $row->departamento,
                $row->area,
                $row->setor,
                $row->data_adesao_de,
                $row->data_desligamento_de,
                '<button class="btn btn-sm btn-primary" onclick="editMember(\'' . url_to('compliance_committees_members.edit', $row->id) . '\')" title="Editar membro de comitê"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMember(\'' . url_to('compliance_committees_members.delete', $row->id) . "','" . $row->usuario . '\')" title="Excluir membro de comitê"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new CommiteeComplianceMemberModel)->find($id);
        return json_encode($data);
    }

    public function getUser()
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
        $users = (new UserModel)->where('id_empresa', session('empresa'));
        if ($groupId) {
            $users->where('id_grupo', $groupId);
        }
        if ($unitId) {
            $users->where('id_unidade', $unitId);
        }
        if ($departmentId) {
            $users->where('id_departamento', $departmentId);
        }
        if ($areaId) {
            $users->where('id_area', $areaId);
        }
        if ($sectorId) {
            $users->where('id_setor', $sectorId);
        }
        $users = $users->orderBy('nome', 'asc')->findAll();
        $users = ['' => 'selecione...'] + array_column($users, 'nome', 'id');
        $data = [
            'id_unidade' => form_dropdown('', $units, $unitId),
            'id_departamento' => form_dropdown('', $departments, $departmentId),
            'id_area' => form_dropdown('', $areas, $areaId),
            'id_setor' => form_dropdown('', $sectors, $sectorId),
            'id_usuario' => form_dropdown('', $users, $sectorId),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new CommiteeComplianceMember($this->request->getPost());
        $model = new CommiteeComplianceMemberModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Membro de comitê criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new CommiteeComplianceMember($this->request->getRawInput());
        $model = new CommiteeComplianceMemberModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Membro de comitê atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CommiteeComplianceMemberModel)->delete($id);
        return $this->response->setJSON(['message' => 'Membro de comitê removido com sucesso']);
    }
}
