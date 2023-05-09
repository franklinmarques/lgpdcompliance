<?php

namespace App\Controllers\ManagementCommittees;

use App\Controllers\BaseController;
use App\Entities\CommiteeComplianceMember;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyGroup;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Enums\CommiteeMemberFunctionEnum;
use App\Enums\CommiteeTypeEnum;
use App\Libraries\DataTables;
use App\Models\CommiteeComplianceMemberModel;
use App\Models\CompanyGroupModel;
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
            'types' => CommiteeTypeEnum::labels(),
            'groups' => ['' => 'selecione...'] + array_column($groups, 'nome', 'id'),
            'users' => ['' => 'selecione...'] + array_column($users, 'nome', 'id'),
            'functions' => ['' => 'selecione...'] + CommiteeMemberFunctionEnum::labels(),
        ];
        return view('management_committees/members_compliance', $data);
    }

    public function list(): bool|string
    {
        $qb = (new CommiteeComplianceMemberModel)->builder()
            ->select('b.nome AS usuario, a.tipo, c.nome AS grupo, d.nome AS unidade')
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
            ->where('b.id_empresa', session('empresa'));
        if ($type = $this->request->getPost('type')) {
            $qb->where('a.tipo', $type);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->usuario,
                $row->tipo,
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

    public function getUser(): false|string
    {
        $group = new CompanyGroup(['id' => $this->request->getGet('id_grupo')]);
        $unit = new CompanyUnit(['id' => $group->id ? $this->request->getGet('id_unidade') : null]);
        $department = new CompanyDepartment(['id' => $unit->id ? $this->request->getGet('id_departamento') : null]);
        $area = new CompanyArea(['id' => $department->id ? $this->request->getGet('id_area') : null]);
        $sector = new CompanySector(['id' => $area->id ? $this->request->getGet('id_setor') : null]);

        $units = array_column($group->units, 'nome', 'id');
        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($units);
        asort($departments);
        asort($areas);
        asort($sectors);

        $users = (new UserModel)->where('id_empresa', session('empresa'));
        if ($group->id) {
            $users->where('id_grupo', $group->id);
        }
        if ($unit->id) {
            $users->where('id_unidade', $unit->id);
        }
        if ($department->id) {
            $users->where('id_depto', $department->id);
        }
        if ($area->id) {
            $users->where('id_area', $area->id);
        }
        if ($sector->id) {
            $users->where('id_setor', $sector->id);
        }
        $users = $users->orderBy('nome', 'asc')->findAll();
        $users = array_column($users, 'nome', 'id');
        $data = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $units, $unit->id),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $departments, $department->id),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $area->id),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sector->id),
            'id_usuario' => form_dropdown('', ['' => 'selecione...'] + $users, $sector->id),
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
