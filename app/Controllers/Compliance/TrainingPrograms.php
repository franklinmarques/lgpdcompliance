<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyUnit;
use App\Entities\TrainingProgram;
use App\Enums\TrainingProgramTypeEnum;
use App\Libraries\DataTables;
use App\Models\CompanyUnitModel;
use App\Models\TrainingProgramModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class TrainingPrograms extends BaseController
{
    public function index(): string
    {
        $data = ['types' => ['' => 'selecione...'] + TrainingProgramTypeEnum::labels()];
        return view('compliance/training_programs', $data);
    }

    public function list()
    {
        $qb = db_connect()
            ->table('programas_capacitacao a')
            ->select('a.nome, a.tipo, a.data_realizacao, a.objetivo')
            ->select(["CONCAT_WS('/', c.nome, d.nome, e.nome) AS depto_area_setor"], false)
            ->select('a.id, a.id_setor, a.arquivo_programa, a.arquivo_participantes')
            ->select(["DATE_FORMAT(a.data_realizacao, '%d/%m/%Y') AS data_realizacao_de"], false)
            ->join('empresa_unidades b', 'b.id = a.id_unidade', 'left')
            ->join('empresa_departamentos c', 'c.id = a.id_departamento', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->join('empresa_setores e', 'e.id = a.id_setor', 'left')
            ->where('a.id_empresa', session('empresa'));
        $sqlSearch = $qb->orderBy('c.nome, d.nome, e.nome')->get(reset: false)->getResultArray();
        if ($sectorId = $this->request->getPost('sector_id')) {
            $qb->where('a.id_setor', $sectorId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $urlProgramFile = $row->arquivo_programa ? 'onclick="showProgramFile(\'' . url_to('training_programs.show_program_file', $row->id) . '\')"' : 'disabled';
            $urlParticipantsFile = $row->arquivo_participantes ? 'onclick="showParticipantsFile(\'' . url_to('training_programs.show_participants_file', $row->id) . '\')"' : 'disabled';
            $data[] = [
                $row->nome,
                $row->tipo,
                $row->data_realizacao_de,
                $row->objetivo,
                $row->depto_area_setor,
                '<button class="btn btn-sm btn-primary" onclick="editProgram(\'' . url_to('training_programs.edit', $row->id) . '\')" title="Editar programa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" ' . $urlProgramFile . ' title="Programa"><i class="fa fa-eye"></i> Programa</button>
                 <button class="btn btn-sm btn-primary" ' . $urlParticipantsFile . ' title="Participantes"><i class="fa fa-eye"></i> Participantes</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProgram(\'' . url_to('training_programs.delete', $row->id) . "','" . $row->nome . '\')" title="Excluir programa"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $sectors = array_column($sqlSearch, 'depto_area_setor', 'id_setor');
        $output->sectors = form_dropdown('', ['' => 'Todos'] + $sectors, $sectorId);
        return json_encode($output);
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

    public function new(): false|string
    {
        $data = ['id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits())];
        return json_encode($data);
    }

    public function edit($id): ResponseInterface|false|string
    {
        $data = (new TrainingProgramModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON(['callback' => 'tableProgram.draw()'])->setStatusCode(404);
        }
        $data->dropdowns = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits(), $data->id_unidade),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $this->getDepartments($data->id_unidade), $data->id_departamento),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $this->getAreas($data->id_departamento), $data->id_area),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $this->getSectors($data->id_area), $data->id_setor),
        ];
        return json_encode($data);
    }

    public function filterStructures(): false|string
    {
        $unitId = $this->request->getGet('unit_id');
        $departmentId = $this->request->getGet('department_id');
        $areaId = $this->request->getGet('area_id');
        $sectorId = $this->request->getGet('sector_id');
        $departments = $this->getDepartments($unitId);
        $areas = array_key_exists($departmentId, $departments) ? $this->getAreas($departmentId) : [];
        $sectors = array_key_exists($areaId, $areas) ? $this->getSectors($areaId) : [];
        $data = [
            'id_unidade' => form_dropdown('', ['' => 'selecione...'] + $this->getUnits(), $unitId),
            'id_departamento' => form_dropdown('', ['' => 'selecione...'] + $departments, $departmentId),
            'id_area' => form_dropdown('', ['' => 'selecione...'] + $areas, $areaId),
            'id_setor' => form_dropdown('', ['' => 'selecione...'] + $sectors, $sectorId),
        ];
        return json_encode($data);
    }

    public function showProgramFile($id): ResponseInterface|false|string
    {
        $data = (new TrainingProgramModel)->select('arquivo_programa')->find($id);
        if (empty($data)) {
            return $this->response->setJSON(['callback' => 'tableProgram.draw()'])->setStatusCode(404);
        }
        return json_encode($data);
    }

    public function showParticipantsFile($id): ResponseInterface|false|string
    {
        $data = (new TrainingProgramModel)->select('arquivo_participantes')->find($id);
        if (empty($data)) {
            return $this->response->setJSON(['callback' => 'tableProgram.draw()'])->setStatusCode(404);
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new TrainingProgram($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new TrainingProgramModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Programa criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new TrainingProgram($this->request->getPost());
        $model = new TrainingProgramModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Programa atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new TrainingProgramModel)->delete($id);
        return $this->response->setJSON(['message' => 'Programa removido com sucesso']);
    }
}
