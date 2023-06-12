<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Entities\ResponsibilityMatrix;
use App\Entities\ResponsibilityMatrixAssignment;
use App\Enums\ResponsibilityMatrixClassificationEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeModel;
use App\Models\CompanyStandardModel;
use App\Models\CompanyUnitModel;
use App\Models\ResponsibilityMatrixAssignmentModel;
use App\Models\ResponsibilityMatrixModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class ResponsibilityMatrixes extends BaseController
{
    public function index(): string
    {
        $data = [
            'classifications' => ['' => 'selecione...'] + ResponsibilityMatrixClassificationEnum::labels(),
        ];
        return view('scope_management/responsibility_matrixes', $data);
    }

    public function list(): false|string
    {
        $qb = db_connect()
            ->table('matrizes_responsabilidade a')
            ->select('d.nome AS unidade, e.nome AS departamento, f.nome AS area, g.nome AS setor', false)
            ->select('b.nome AS norma, a.atividade, a.classificacao, c.nome AS comite', false)
            ->select(["GROUP_CONCAT((CASE h.responsavel WHEN 1 THEN i.nome END) ORDER BY i.nome ASC SEPARATOR '<br>') AS colaborador_responsavel"], false)
            ->select(["GROUP_CONCAT((CASE h.aprovador_autoridade WHEN 1 THEN i.nome END) ORDER BY i.nome ASC SEPARATOR '<br>') AS colaborador_aprovador_autoridade"], false)
            ->select(["GROUP_CONCAT((CASE h.consultado WHEN 1 THEN i.nome END) ORDER BY i.nome ASC SEPARATOR '<br>') AS colaborador_consultado"], false)
            ->select(["GROUP_CONCAT((CASE h.informado WHEN 1 THEN i.nome END) ORDER BY i.nome ASC SEPARATOR '<br>') AS colaborador_informado"], false)
            ->select(["GROUP_CONCAT((CASE h.suporte WHEN 1 THEN i.nome END) ORDER BY i.nome ASC SEPARATOR '<br>') AS colaborador_suporte"], false)
            ->select('a.id, a.id_norma, a.id_comite', false)
            ->join('empresa_normas b', 'b.id = a.id_norma', 'left')
            ->join('comites c', 'c.id = a.id_comite', 'left')
            ->join('empresa_unidades d', 'd.id = a.id_unidade', 'left')
            ->join('empresa_departamentos e', 'e.id = a.id_departamento', 'left')
            ->join('empresa_areas f', 'f.id = a.id_area', 'left')
            ->join('empresa_setores g', 'g.id = a.id_setor', 'left')
            ->join('matrizes_responsabilidade_atribuicoes h', 'h.id_matriz_responsabilidade = a.id', 'left')
            ->join('usuarios i', 'i.id = h.id_usuario', 'left')
            ->where('a.id_empresa', session('empresa'));
        $sqlSearch = $qb->groupBy('a.id')->get(reset: false)->getResultArray();
        if ($standardId = $this->request->getPost('standard_id')) {
            $qb->where('a.id_norma', $standardId);
        }
        if ($activity = $this->request->getPost('activity')) {
            $qb->where('a.atividade', $activity);
        }
        if ($committeeId = $this->request->getPost('committee_id')) {
            $qb->where('a.id_comite', $committeeId);
        }
        $sql = $qb->groupBy('a.id')->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->unidade,
                $row->departamento,
                $row->area,
                $row->setor,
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
        $standards = array_column($sqlSearch, 'norma', 'id_norma');
        $activities = array_column($sqlSearch, 'atividade', 'atividade');
        $committees = array_column($sqlSearch, 'comite', 'id_comite');
        asort($standards);
        asort($activities);
        asort($committees);
        $output->standards = form_dropdown('', ['' => 'Todas'] + $standards, $standardId);
        $output->activities = form_dropdown('', ['' => 'Todas'] + $activities, $activity);
        $output->committees = form_dropdown('', ['' => 'Todas'] + $committees, $committeeId);
        return json_encode($output);
    }

    public function new(): false|string
    {
        $units = (new CompanyUnitModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')
            ->findAll();
        $units = array_column($units, 'nome', 'id');
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = array_column($standards, 'nome', 'id');
        $committees = (new CommitteeModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $committees = array_column($committees, 'nome', 'id');
        $data = [
            'units' => form_dropdown('', ['' => 'selecione...'] + $units, ''),
            'standards' => form_dropdown('', ['' => 'selecione...'] + $standards, ''),
            'committees' => form_dropdown('', ['' => 'selecione...'] + $committees, ''),
        ];
        return json_encode($data);
    }

    public function edit($id): false|string
    {
        $data = (new ResponsibilityMatrixModel)->find($id);
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = array_column($standards, 'nome', 'id');
        $committees = (new CommitteeModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $committees = array_column($committees, 'nome', 'id');
        $data->standards = form_dropdown('', ['' => 'selecione...'] + $standards, $data->id_norma);
        $data->committees = form_dropdown('', ['' => 'selecione...'] + $committees, $data->id_comite);

        $unit = new CompanyUnit(['id' => $data->id_unidade]);
        $department = new CompanyDepartment(['id' => $unit->id ? $data->id_departamento : null]);
        $area = new CompanyArea(['id' => $department->id ? $data->id_area : null]);
        $sector = new CompanySector(['id' => $area->id ? $data->id_setor : null]);

        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($departments);
        asort($areas);
        asort($sectors);
        $data->departments = form_dropdown('', ['' => 'selecione...'] + $departments, $data->id_departamento);
        $data->areas = form_dropdown('', ['' => 'selecione...'] + $areas, $data->id_area);
        $data->sectors = form_dropdown('', ['' => 'selecione...'] + $sectors, $data->id_setor);

        return json_encode($data);
    }

    public function getStructures(): false|string
    {
        $unit = new CompanyUnit(['id' => $this->request->getGet('id_unidade')]);
        $department = new CompanyDepartment(['id' => $unit->id ? $this->request->getGet('id_departamento') : null]);
        $area = new CompanyArea(['id' => $department->id ? $this->request->getGet('id_area') : null]);
        $sector = new CompanySector(['id' => $area->id ? $this->request->getGet('id_setor') : null]);

        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($departments);
        asort($areas);
        asort($sectors);

        $data = [
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $departments, $department->id),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $area->id),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sector->id),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new ResponsibilityMatrix($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ResponsibilityMatrixModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new ResponsibilityMatrix($this->request->getRawInput());
        $model = new ResponsibilityMatrixModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade atualizada com sucesso']);
    }

    public function setAssignments($id): false|string
    {
        $data = (new ResponsibilityMatrixAssignmentModel)->where('id_matriz_responsabilidade', $id)->findAll();
        $users = (new UserModel)->where('id_empresa', session('empresa'))->findAll();
        $users = array_column($users, 'nome', 'id');
        $responsibles = array_keys(array_filter(array_column($data, 'responsavel', 'id_usuario')));
        $approvedSuthorities = array_keys(array_filter(array_column($data, 'aprovador_autoridade', 'id_usuario')));
        $consulted = array_keys(array_filter(array_column($data, 'consultado', 'id_usuario')));
        $informed = array_keys(array_filter(array_column($data, 'informado', 'id_usuario')));
        $supports = array_keys(array_filter(array_column($data, 'suporte', 'id_usuario')));
        $data = [
            'user_responsible' => form_multiselect('', $users, $responsibles),
            'user_approved_authority' => form_multiselect('', $users, $approvedSuthorities),
            'user_consulted' => form_multiselect('', $users, $consulted),
            'user_informed' => form_multiselect('', $users, $informed),
            'user_support' => form_multiselect('', $users, $supports),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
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
        foreach ($users as $user) {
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

    public function delete($id): ResponseInterface
    {
        (new ResponsibilityMatrixModel)->delete($id);
        return $this->response->setJSON(['message' => 'Matriz de responsabilidade removido com sucesso']);
    }
}
