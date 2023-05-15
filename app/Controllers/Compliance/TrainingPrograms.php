<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyGroup;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Entities\TrainingProgram;
use App\Entities\TrainingProgramParticipant;
use App\Enums\TrainingProgramClassificationEnum;
use App\Enums\TrainingProgramPerformedEnum;
use App\Enums\TrainingProgramTypeEnum;
use App\Enums\UserStatusEnum;
use App\Libraries\DataTables;
use App\Models\CompanyGroupModel;
use App\Models\TrainingProgramModel;
use App\Models\TrainingProgramParticipantModel;
use App\Models\UserModel;

class TrainingPrograms extends BaseController
{
    public function index()
    {
        $data = [
            'types' => ['' => 'selecione...'] + TrainingProgramTypeEnum::labels(),
            'classifications' => ['' => 'selecione...'] + TrainingProgramClassificationEnum::labels(),
            'statuses' => ['' => 'selecione...'] + TrainingProgramPerformedEnum::labels(),
        ];
        return view('compliance/training_programs', $data);
    }

    public function list()
    {
        $qb = db_connect()
            ->table('programas_capacitacao')
            ->select('titulo, tipo, nome_responsavel, data_execucao, classificacao')
            ->select('documentos_apoio, abrangencia_programa, programa_realizado, id')
            ->select("DATE_FORMAT(data_execucao, '%d/%m/%Y') AS data_execucao_de", false)
            ->where('id_empresa', session('empresa'));
        if ($programId = $this->request->getPost('program_id')) {
            $qb->where('id', $programId);
        }
        $sql = $qb->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->tipo,
                $row->nome_responsavel,
                $row->data_execucao_de,
                $row->classificacao,
                $row->documentos_apoio,
                $row->abrangencia_programa,
                $row->programa_realizado,
                '<button class="btn btn-sm btn-primary" onclick="editProgram(\'' . url_to('training_programs.edit', $row->id) . '\')" title="Editar programa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="setParticipants(\'' . $row->id . '\')" title="Participantes">Participantes</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProgram(\'' . url_to('training_programs.delete', $row->id) . "','" . $row->titulo . '\')" title="Excluir programa"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $programs = array_column($dt->getResult(), 'titulo', 'id');
        asort($programs);
        $output->programs = form_dropdown('', ['' => 'Todos'] + $programs, $programId);
        return json_encode($output);
    }

    public function edit($id)
    {
        $data = (new TrainingProgramModel)->find($id);
        return json_encode($data);
    }

    public function setParticipants($id)
    {
        $groups = (new CompanyGroupModel)->where('id_empresa', session('empresa'))->orderBy('nome')->findAll();
        $groups = array_column($groups, 'nome', 'id');
        $users = (new UserModel)
            ->where('id_empresa', session('empresa'))
            ->where('tipo', 'funcionario')
            ->whereIn('status', [UserStatusEnum::ATIVO->value, UserStatusEnum::EM_EXPERIENCIA->value])
            ->orderBy('nome')
            ->findAll();
        $users = array_column($users, 'nome', 'id');
        $participants = (new TrainingProgramParticipantModel)
            ->where('id_programa_capacitacao', $id)->findAll();
        $participants = array_column($participants, 'id_usuario');
        $data = [
            'group_id' => form_dropdown('', ['' => 'Todos'] + $groups, ''),
            'user_id' => form_multiselect('', $users, $participants),
        ];
        return json_encode($data);
    }

    public function getStructures()
    {
        $group = new CompanyGroup(['id' => $this->request->getGet('group_id')]);
        $unit = new CompanyUnit(['id' => $group->id ? $this->request->getGet('unit_id') : null]);
        $department = new CompanyDepartment(['id' => $unit->id ? $this->request->getGet('department_id') : null]);
        $area = new CompanyArea(['id' => $department->id ? $this->request->getGet('area_id') : null]);
        $sector = new CompanySector(['id' => $area->id ? $this->request->getGet('sector_id') : null]);

        $units = array_column($group->units, 'nome', 'id');
        $departments = array_column($unit->departments, 'nome', 'id');
        $areas = array_column($department->areas, 'nome', 'id');
        $sectors = array_column($area->sectors, 'nome', 'id');

        asort($units);
        asort($departments);
        asort($areas);
        asort($sectors);

        $qb = (new UserModel)
            ->where('id_empresa', session('empresa'))
            ->where('tipo', 'funcionario')
            ->whereIn('status', [UserStatusEnum::ATIVO->value, UserStatusEnum::EM_EXPERIENCIA->value]);
        if ($group->id) {
            $qb->where('id_grupo', $group->id);
        }
        if ($unit->id) {
            $qb->where('id_unidade', $unit->id);
        }
        if ($department->id) {
            $qb->where('id_depto', $department->id);
        }
        if ($area->id) {
            $qb->where('id_area', $area->id);
        }
        if ($sector->id) {
            $qb->where('id_setor', $sector->id);
        }
        $users = $qb->orderBy('nome')->findAll();
        $users = array_column($users, 'nome', 'id');

        $participants = (new TrainingProgramParticipantModel)
            ->where('id_programa_capacitacao', $this->request->getGet('id'))->findAll();
        $participants = array_column($participants, 'id_usuario');
        $participants = array_unique($participants + ($this->request->getGet('user_id') ?: []));

        $data = [
            'unit_id' => form_dropdown('', ['' => 'Todas'] + $units, $unit->id),
            'department_id' => form_dropdown('', ['' => 'Todos'] + $departments, $department->id),
            'area_id' => form_dropdown('', ['' => 'Todas'] + $areas, $area->id),
            'sector_id' => form_dropdown('', ['' => 'Todos'] + $sectors, $sector->id),
            'user_id' => form_multiselect('', $users, $participants),
        ];
        return json_encode($data);
    }

    public function create()
    {
        $data = new TrainingProgram($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new TrainingProgramModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Programa de capacitação cadastrado com sucesso'])->setStatusCode(201);
    }

    public function update($id)
    {
        $data = new TrainingProgram($this->request->getRawInput());
        $model = new TrainingProgramModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Programa de capacitação atualizado com sucesso']);
    }

    public function saveParticipants($id)
    {
        $users = $this->request->getPost('id_usuario') ?: [];
        $model = new TrainingProgramParticipantModel;
        $participants = $model->where('id_programa_capacitacao', $id)->findAll();
        $participants = array_column($participants, 'id_usuario', 'id');
        $db = db_connect();
        $db->transStart();
        $model->where('id_programa_capacitacao', $id)->whereNotIn('id_usuario', $users)->delete();
        foreach($users as $user) {
            $participantId = array_search($user, $participants);
            $data = new TrainingProgramParticipant([
                'id' => $participantId,
                'id_programa_capacitacao' => $id,
                'id_usuario' => $user,
            ]);
            if (!$model->save($data)) {
                return $this->response->setJSON($model->errors())->setStatusCode(422);
            }
        }
        $db->transComplete();
        return $this->response->setJSON(['message' => 'Participantes salvos com sucesso']);
    }

    public function delete($id)
    {
        (new TrainingProgramModel)->delete($id);
        return $this->response->setJSON(['message' => 'Programa de capacitação removido com sucesso']);
    }
}
