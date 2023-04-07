<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\CompanyDataMapping;
use App\Entities\CompanyProcess;
use App\Enums\ProcessActionTypeEnum;
use App\Enums\ProcessCompanyRoleEnum;
use App\Enums\ProcessDataPrivacyTypeEnum;
use App\Enums\ProcessImpactDegreeEnum;
use App\Enums\ProcessInputOutputEnum;
use App\Enums\ProcessMitigationTechniqueEnum;
use App\Enums\ProcessOccurrencyEnum;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDataMappingModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanyProcessModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class ProcessualStructure extends BaseController
{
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
            'processes' => ['' => 'Todos'],
            'dataTypes' => ['' => 'selecione...'] + ProcessDataPrivacyTypeEnum::labels(),
            'inputOutput' => ['' => 'selecione...'] + ProcessInputOutputEnum::labels(),
            'occurrences' => ['' => 'selecione...'] + ProcessOccurrencyEnum::labels(),
            'impactDegrees' => ['' => 'selecione...'] + ProcessImpactDegreeEnum::labels(),
            'mitigationTechniques' => ['' => 'selecione...'] + ProcessMitigationTechniqueEnum::labels(),
            'typeActions' => ['' => 'selecione...'] + ProcessActionTypeEnum::labels(),
            'companyRoles' => ['' => 'selecione...'] + ProcessCompanyRoleEnum::labels(),
        ];
        return view('compliance/processual_structure', $data);
    }

    public function updateFilters(): bool|string
    {
        $groupId = $this->request->getGet('group');
        $unitId = $groupId ? $this->request->getGet('unit') : null;
        $departmentId = $unitId ? $this->request->getGet('department') : null;
        $areaId = $departmentId ? $this->request->getGet('area') : null;
        $sectorId = $areaId ? $this->request->getGet('sector') : null;
        $processId = $sectorId ? $this->request->getGet('process') : null;

        $units = (new CompanyUnitModel)
            ->where('id_grupo', $groupId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = ['' => 'Todas'] + array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $unitId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = ['' => 'Todos'] + array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $departmentId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        $sectors = (new CompanySectorModel)
            ->where('id_area', $areaId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = ['' => 'Todos'] + array_column($sectors, 'nome', 'id');
        $processes = (new CompanyProcessModel)
            ->where('id_setor', $sectorId)
            ->orderBy('nome', 'asc')
            ->findAll();
        $processes = ['' => 'Todos'] + array_column($processes, 'nome', 'id');
        $data = [
            'unit' => form_dropdown('', $units, $unitId),
            'department' => form_dropdown('', $departments, $departmentId),
            'area' => form_dropdown('', $areas, $areaId),
            'sector' => form_dropdown('', $sectors, $sectorId),
            'process' => form_dropdown('', $processes, $processId),
        ];
        return json_encode($data);
    }

    public function editStructures(): bool|string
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

    public function list(): bool|string
    {
        $qb = db_connect()
            ->table('empresa_grupos a')
            ->select('f.nome, f.possui_dados_pessoais, f.possui_dados_sensiveis, g.id_processo, f.id')
            ->join('empresa_unidades b', 'b.id_grupo = a.id')
            ->join('empresa_departamentos c', 'c.id_unidade = b.id')
            ->join('empresa_areas d', 'd.id_departamento = c.id')
            ->join('empresa_setores e', 'e.id_area = d.id')
            ->join('empresa_processos f', 'f.id_setor = e.id')
            ->join('empresa_data_mapping g', 'g.id_processo = f.id', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($groupId = $this->request->getPost('group')) {
            $qb->where('a.id', $groupId);
        }
        if ($unitId = $this->request->getPost('unit')) {
            $qb->where('b.id', $unitId);
        }
        if ($departmentId = $this->request->getPost('department')) {
            $qb->where('c.id', $departmentId);
        }
        if ($areaId = $this->request->getPost('aera')) {
            $qb->where('d.id', $areaId);
        }
        if ($sectorId = $this->request->getPost('sector')) {
            $qb->where('e.id', $sectorId);
        }
        if ($processId = $this->request->getPost('process')) {
            $qb->where('f.id', $processId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->possui_dados_pessoais ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
                $row->possui_dados_sensiveis ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
                $row->id_processo ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
                '<button class="btn btn-sm btn-primary" onclick="editProcess(\'' . url_to('processual_structure.edit', intval($row->id)) . '\')" title="Editar processo"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editDataMapping(\'' . url_to('processual_structure.data_mapping', intval($row->id)) . '\')" title="Data mapping">Data mapping</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProcess(\'' . url_to('processual_structure.delete', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir processo"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function new(): bool|string
    {
        $groupId = $this->request->getGet('group');
        $unitId = $groupId ? $this->request->getGet('unit') : null;
        $departmentId = $unitId ? $this->request->getGet('department') : null;
        $areaId = $departmentId ? $this->request->getGet('area') : null;
        $sectorId = $areaId ? $this->request->getGet('sector') : null;

        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $groups = ['' => 'selecione...'] + array_column($groups, 'nome', 'id');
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
            'id_grupo' => form_dropdown('', $groups, $groupId),
            'id_unidade' => form_dropdown('', $units, $unitId),
            'id_departamento' => form_dropdown('', $departments, $departmentId),
            'id_area' => form_dropdown('', $areas, $areaId),
            'id_setor' => form_dropdown('', $sectors, $sectorId),
        ];
        return json_encode($data);
    }

    public function edit($id): bool|string
    {
        $data = (new CompanyProcessModel)->select('id, nome, id_setor')->find($id);
        $sector = $data->sector;
        $area = $sector->area;
        $department = $area->department;
        $unit = $department->unit;

        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $groups = ['' => 'selecione...'] + array_column($groups, 'nome', 'id');
        $units = (new CompanyUnitModel)
            ->where('id_grupo', $unit->id_grupo)
            ->orderBy('nome', 'asc')
            ->findAll();
        $units = ['' => 'selecione...'] + array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $unit->id)
            ->orderBy('nome', 'asc')
            ->findAll();
        $departments = ['' => 'selecione...'] + array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $department->id)
            ->orderBy('nome', 'asc')
            ->findAll();
        $areas = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');
        $sectors = (new CompanySectorModel)
            ->where('id_area', $area->id)
            ->orderBy('nome', 'asc')
            ->findAll();
        $sectors = ['' => 'selecione...'] + array_column($sectors, 'nome', 'id');
        $data->dropdowns = [
            'id_grupo' => form_dropdown('', $groups, $unit->id_grupo),
            'id_unidade' => form_dropdown('', $units, $unit->id),
            'id_departamento' => form_dropdown('', $departments, $department->id),
            'id_area' => form_dropdown('', $areas, $area->id),
            'id_setor' => form_dropdown('', $sectors, $sector->id),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new CompanyProcess($this->request->getPost());
        $model = new CompanyProcessModel;
        $model->setValidationRule('id_grupo', 'required|max_length[11]');
        $model->setValidationRule('id_unidade', 'required|max_length[11]');
        $model->setValidationRule('id_departamento', 'required|max_length[11]');
        $model->setValidationRule('id_area', 'required|max_length[11]');
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Processo criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new CompanyProcess($this->request->getRawInput());
        if (!isset($data->possui_dados_pessoais)) {
            $data->possui_dados_pessoais = 0;
        }
        if (!isset($data->possui_dados_sensiveis)) {
            $data->possui_dados_sensiveis = 0;
        }
        $model = new CompanyProcessModel;
        $model->setValidationRule('id_grupo', 'required|max_length[11]');
        $model->setValidationRule('id_unidade', 'required|max_length[11]');
        $model->setValidationRule('id_departamento', 'required|max_length[11]');
        $model->setValidationRule('id_area', 'required|max_length[11]');
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Processo atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CompanyProcessModel)->delete($id);
        return $this->response->setJSON(['message' => 'Processo removido com sucesso']);
    }

    public function dataMapping2(): string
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
            'processes' => ['' => 'Todos'],
            'dataTypes' => ['' => 'selecione...'] + ProcessDataPrivacyTypeEnum::labels(),
            'inputOutput' => ['' => 'selecione...'] + ProcessInputOutputEnum::labels(),
            'occurrences' => ['' => 'selecione...'] + ProcessOccurrencyEnum::labels(),
            'impactDegrees' => ['' => 'selecione...'] + ProcessImpactDegreeEnum::labels(),
            'mitigationTechniques' => ['' => 'selecione...'] + ProcessMitigationTechniqueEnum::labels(),
            'typeActions' => ['' => 'selecione...'] + ProcessActionTypeEnum::labels(),
            'companyRoles' => ['' => 'selecione...'] + ProcessCompanyRoleEnum::labels(),
        ];
        return view('scope_management/data_mapping', $data);
    }

    public function dataMapping($id): bool|string
    {
        $data = (new CompanyDataMappingModel)->find($id);
        if (empty($data)) {
            $data = ['id_processo' => $id];
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function saveDataMapping()
    {
        $data = new CompanyDataMapping($this->request->getPost());
        if (!isset($data->necessario_ripd_dpia)) {
            $data->necessario_ripd_dpia = 0;
        }
        if (!isset($data->necessario_lia)) {
            $data->necessario_lia = 0;
        }
        if (!isset($data->compartilhamento_dados)) {
            $data->compartilhamento_dados = 0;
        }
        if (!isset($data->dados_rastreaveis_via_sistema)) {
            $data->dados_rastreaveis_via_sistema = 0;
        }
        $model = new CompanyDataMappingModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Mapa de dados salvo com sucesso']);
    }

    public function deleteDataMapping($processId): ResponseInterface
    {
        (new CompanyDataMappingModel)->delete($processId);
        return $this->response->setJSON(['message' => 'Mapa de dados removido com sucesso']);
    }
}
