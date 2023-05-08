<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyGroup;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Entities\ResponsibilityMatrix;
use App\Entities\ResponsibilityMatrixAssignment;
use App\Enums\ResponsibilityMatrixClassificationEnum;
use App\Libraries\DataTables;
use App\Models\CommiteeComplianceModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanyStandardModel;
use App\Models\ResponsibilityMatrixAssignmentModel;
use App\Models\ResponsibilityMatrixModel;
use App\Models\UserModel;

class ResponsibilityMatrixes extends BaseController
{
    public function index(): string
    {
        $data = [
            'classifications' => ['' => 'selecione...'] + ResponsibilityMatrixClassificationEnum::labels(),
        ];
        return view('scope_management/responsibility_matrixes', $data);
    }

    public function list()
    {
        $qb = db_connect()
            ->table('matrizes_responsabilidade a')
            ->select('d.nome AS area, b.nome AS norma, a.atividade, a.classificacao, c.titulo AS comite', false)
            ->select(["GROUP_CONCAT((CASE e.responsavel WHEN 1 THEN f.nome END) ORDER BY f.nome ASC SEPARATOR '<br>') AS colaborador_responsavel"], false)
            ->select(["GROUP_CONCAT((CASE e.aprovador_autoridade WHEN 1 THEN f.nome END) ORDER BY f.nome ASC SEPARATOR '<br>') AS colaborador_aprovador_autoridade"], false)
            ->select(["GROUP_CONCAT((CASE e.consultado WHEN 1 THEN f.nome END) ORDER BY f.nome ASC SEPARATOR '<br>') AS colaborador_consultado"], false)
            ->select(["GROUP_CONCAT((CASE e.informado WHEN 1 THEN f.nome END) ORDER BY f.nome ASC SEPARATOR '<br>') AS colaborador_informado"], false)
            ->select(["GROUP_CONCAT((CASE e.suporte WHEN 1 THEN f.nome END) ORDER BY f.nome ASC SEPARATOR '<br>') AS colaborador_suporte, a.id"], false)
            ->join('empresa_normas b', 'b.id = a.id_norma', 'left')
            ->join('comite_compliance c', 'c.id = a.id_comite', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->join('matrizes_responsabilidade_atribuicoes e', 'e.id_matriz_responsabilidade = a.id', 'left')
            ->join('usuarios f', 'f.id = e.id_usuario', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($standardId = $this->request->getPost('standard_id')) {
            $qb->where('a.id_norma', $standardId);
        }
        if ($activity = $this->request->getPost('activity')) {
            $qb->where('a.atividade', $activity);
        }
        if ($commiteeId = $this->request->getPost('commitee_id')) {
            $qb->where('a.id_comite', $commiteeId);
        }
        $sql = $qb->groupBy('a.id')->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->area,
                $row->norma,
                $row->atividade,
                $row->classificacao,
                $row->comite,
                $row->colaborador_responsavel,
                $row->colaborador_aprovador_autoridade,
                $row->colaborador_consultado,
                $row->colaborador_informado,
                $row->colaborador_suporte,
                '<button class="btn btn-sm btn-primary" onclick="editResponsibilityMatrix(\'' . url_to('responsibility_matrixes.edit', intval($row->id)) . '\')" title="Editar matrix de responsabilidades"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteResponsibilityMatrix(\'' . url_to('responsibility_matrixes.delete', intval($row->id)) . '\',\'' . $row->atividade . '\')" title="Excluir matrix de responsabilidades"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="setAssignments(\'' . intval($row->id) . '\')" title="RACIS">RACIS</button>',
            ];
        }
        $output->data = $data;
        $standards = ['' => 'Todas'] + array_column($dt->getResult(), 'norma', 'id_norma');
        $activities = ['' => 'Todas'] + array_column($dt->getResult(), 'atividade', 'atividade');
        $commitees = ['' => 'Todas'] + array_column($dt->getResult(), 'comite', 'id_comite');
        asort($standards);
        asort($activities);
        asort($commitees);
        $output->standards = form_dropdown('', $standards, $standardId);
        $output->activitries = form_dropdown('', $activities, $activity);
        $output->commitees = form_dropdown('', $commitees, $commiteeId);
        return json_encode($output);
    }

    public function new()
    {
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $groups = ['' => 'selecione...'] + array_column($groups, 'nome', 'id');
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = ['' => 'selecione...'] + array_column($standards, 'nome', 'id');
        $commitees = (new CommiteeComplianceModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('titulo')->findAll();
        $commitees = ['' => 'selecione...'] + array_column($commitees, 'titulo', 'id');
        $data = [
            'groups' => form_dropdown('', $groups, ''),
            'standards' => form_dropdown('', $standards, ''),
            'commitees' => form_dropdown('', $commitees, ''),
        ];
        return json_encode($data);
    }

    public function edit($id)
    {
        $data = (new ResponsibilityMatrixModel)->find($id);
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $groups = ['' => 'selecione...'] + array_column($groups, 'nome', 'id');
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = ['' => 'selecione...'] + array_column($standards, 'nome', 'id');
        $commitees = (new CommiteeComplianceModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('titulo')->findAll();
        $commitees = ['' => 'selecione...'] + array_column($commitees, 'titulo', 'id');
        $data->groups = form_dropdown('', $groups, $data->id_grupo);
        $data->standards = form_dropdown('', $standards, $data->id_norma);
        $data->commitees = form_dropdown('', $commitees, $data->id_comite);

        $group = new CompanyGroup(['id' => $data->id_grupo]);
        $unit = new CompanyUnit(['id' => $group->id ? $data->id_unidade : null]);
        $department = new CompanyDepartment(['id' => $unit->id ? $data->id_departamento : null]);
        $area = new CompanyArea(['id' => $department->id ? $data->id_area : null]);
        $sector = new CompanySector(['id' => $area->id ? $data->id_setor : null]);

        $units = array_column($group->units, 'nome', 'id');
        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($units);
        asort($departments);
        asort($areas);
        asort($sectors);
        $data->units = form_dropdown('', ['' => 'selecione...'] + $units, $data->id_unidade);
        $data->departments = form_dropdown('', ['' => 'selecione...'] + $departments, $data->id_departamento);
        $data->areas = form_dropdown('', ['' => 'selecione...'] + $areas, $data->id_area);
        $data->sectors = form_dropdown('', ['' => 'selecione...'] + $sectors, $data->id_setor);

        return json_encode($data);
    }

    public function getStructures()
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

        $data = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $units, $unit->id),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $departments, $department->id),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $area->id),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sector->id),
        ];
        return json_encode($data);
    }

    public function create()
    {
        $data = new ResponsibilityMatrix($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ResponsibilityMatrixModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade criada com sucesso'])->setStatusCode(201);
    }

    public function update($id)
    {
        $data = new ResponsibilityMatrix($this->request->getRawInput());
        $model = new ResponsibilityMatrixModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade atualizada com sucesso']);
    }

    public function setAssignments($id)
    {
        $data = (new ResponsibilityMatrixAssignmentModel)->where('id_matriz_responsabilidade', $id)->findAll();
        $users = (new UserModel)->where('id_empresa', session('empresa'))->findAll();
        $users = array_column($users, 'nome', 'id');
        $responsibles = array_filter(array_column($data, 'id_usuario', 'responsavel'), fn($k) => $k, ARRAY_FILTER_USE_KEY);
        $approvedSuthorities = array_filter(array_column($data, 'id_usuario', 'aprovador_autoridade'), fn($k) => $k, ARRAY_FILTER_USE_KEY);
        $consulted = array_filter(array_column($data, 'id_usuario', 'consultado'), fn($k) => $k, ARRAY_FILTER_USE_KEY);
        $informed = array_filter(array_column($data, 'id_usuario', 'informado'), fn($k) => $k, ARRAY_FILTER_USE_KEY);
        $supports = array_filter(array_column($data, 'id_usuario', 'suporte'), fn($k) => $k, ARRAY_FILTER_USE_KEY);
        $data = [
            'user_responsible' => form_multiselect('', $users, $responsibles),
            'user_approved_authority' => form_multiselect('', $users, $approvedSuthorities),
            'user_consulted' => form_multiselect('', $users, $consulted),
            'user_informed' => form_multiselect('', $users, $informed),
            'user_support' => form_multiselect('', $users, $supports),
        ];
        return json_encode($data);
    }

    public function saveAssignments($id)
    {
        $responsibles = $this->request->getPost('responsavel') ?: [];
        $approvedAuthorities = $this->request->getPost('aprovador_autoridade') ?: [];
        $consulteds = $this->request->getPost('consultado') ?: [];
        $informeds = $this->request->getPost('informado') ?: [];
        $supports = $this->request->getPost('suporte') ?: [];
        $users = array_unique(array_merge(...[$responsibles, $approvedAuthorities, $consulteds, $informeds, $supports]));
        $model = new ResponsibilityMatrixAssignmentModel;
        $assignments = $model->where('id_matriz_responsabilidade', $id)->findAll();
        $assignments = array_column($assignments, 'id_usuario', 'id');
        $db = db_connect();
        $db->transStart();
        $model->where('id_matriz_responsabilidade', $id)->whereNotIn('id_usuario', $users)->delete();
        foreach($users as $user) {
            $assignmentId = array_search($user, $assignments);
            $responsible = (int)in_array($user, $responsibles);
            $approvedAuthority = (int)in_array($user, $approvedAuthorities);
            $consulted = (int)in_array($user, $consulteds);
            $informed = (int)in_array($user, $informeds);
            $support = (int)in_array($user, $supports);
            if (empty(array_filter([$responsible, $approvedAuthority, $consulted, $informed, $support]))) {
                $model->delete($assignmentId);
                continue;
            }
            $data = new ResponsibilityMatrixAssignment([
                'id' => $assignmentId,
                'id_matriz_responsabilidade' => $id,
                'id_usuario' => $user,
                'responsavel' => $responsible,
                'aprovador_autoridade' => $approvedAuthority,
                'consultado' => $consulted,
                'informado' => $informed,
                'suporte' => $support,
            ]);
            if (!$model->save($data)) {
                return $this->response->setJSON($model->errors())->setStatusCode(422);
            }
        }
        $db->transComplete();
        return $this->response->setJSON(['message' => 'Atribuições salvas com sucesso']);
    }

    public function delete($id)
    {
        (new ResponsibilityMatrixModel)->delete($id);
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade removido com sucesso']);
    }

    public function deleteAssignments($responsibilityMatrixId)
    {
        (new ResponsibilityMatrixAssignmentModel)->where('id_matriz_responsabilidade', $responsibilityMatrixId)->delete();
        return $this->response->setJSON(['message' => 'Atribuições removidas com sucesso']);
    }
}
