<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanySector;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class DepartmentalStructure extends BaseController
{

    public function index(): string
    {
        $group = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $group = ['' => 'Todos'] + array_column($group, 'nome', 'id');
        $data = [
            'groups' => $group,
            'units' => ['' => 'Todas'],
            'departments' => ['' => 'Todos'],
            'areas' => ['' => 'Todas'],
            'sectors' => ['' => 'Todos'],
        ];
        return view('scope_management/departmental_structure', $data);
    }

    public function updateFilters(): bool|string
    {
        $units = (new CompanyUnitModel)->where('id_grupo', $this->request->getGet('groups'))->orderBy('nome')->findAll();
        $units = ['' => 'Todas'] + array_column($units, 'nome', 'id');

        $unitId = $this->request->getGet('units');
        $departmentId = $this->request->getGet('departments');
        $departments = (new CompanyDepartmentModel)->where('id_unidade', $unitId)->orderBy('nome')->findAll();
        $departments = ['' => 'Todos'] + array_column($departments, 'nome', 'id');

        $areas = (new CompanyAreaModel)->where('id_departamento', $departmentId)->orderBy('nome')->findAll();
        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        return json_encode([
            'units' => form_dropdown('', $units, $unitId),
            'departments' => form_dropdown('', $departments, $departmentId),
            'areas' => form_dropdown('', $areas, $this->request->getGet('areas')),
        ]);
    }

    public function listDepartments(): bool|string
    {
        $groupId = $this->request->getPost('id_grupo');
        $unitId = $this->request->getPost('id_unidade');
        $departmentId = $this->request->getPost('id_departamento');

        $qb = db_connect()
            ->table('empresa_grupos a')
            ->select('c.nome, c.responsavel, c.id')
            ->join('empresa_unidades b', 'b.id_grupo = a.id', 'left')
            ->join('empresa_departamentos c', 'c.id_unidade = b.id', 'left')
            ->where('a.id_empresa', session('empresa'))
            ->where('c.id IS NOT NULL');
        if ($groupId) {
            $qb->where('a.id', $groupId);
        }
        if ($unitId) {
            $qb->where('b.id', $unitId);
        }
        if ($departmentId) {
            $qb->where('c.id', $departmentId);
        }
        $sql = $qb->groupBy('c.id')->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->responsavel,
                '<button class="btn btn-sm btn-primary" onclick="editDepartment(\'' . url_to('departmental_structure.edit_department', (int)$row->id) . '\')" title="Editar departamento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDepartment(\'' . url_to('departmental_structure.delete_department', (int)$row->id) . '\',\'' . $row->nome . '\')" title="Excluir departamento"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="addArea(\'' . $row->id . '\')" title="Nova área"><i class="fa fa-plus"></i> Área</button>
                 <button class="btn btn-sm btn-info" onclick="nextArea(\'' . $row->id . '\', \'' . $row->nome . '\')" title="Ver áreas"><i class="fa fa-list"></i> Ver áreas</button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listAreas(): bool|string
    {
        $groupId = $this->request->getPost('id_grupo');
        $unitId = $this->request->getPost('id_unidade');
        $idDepartamento = $this->request->getPost('id_depto');

        $qb = db_connect()
            ->table('empresa_grupos a')
            ->select('c.nome AS nome_departamento, c.responsavel AS responsavel_departamento')
            ->select('d.nome AS nome_area, c.responsavel AS responsavel_area, d.id AS id_area')
            ->join('empresa_unidades b', 'b.id_grupo = a.id', 'left')
            ->join('empresa_departamentos c', 'c.id_unidade = b.id', 'left')
            ->join('empresa_areas d', 'd.id_departamento = c.id', 'left')
            ->where('a.id_empresa', session('empresa'))
            ->where('d.id IS NOT NULL');
        if ($groupId) {
            $qb->where('a.id', $groupId);
        }
        if ($unitId) {
            $qb->where('b.id', $unitId);
        }
        if ($idDepartamento) {
            $qb->where('c.id', $idDepartamento);
        }
        $sql = $qb->groupBy('d.id')->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_area) {
                $btn = '<button class="btn btn-sm btn-primary" onclick="editArea(\'' . url_to('departmental_structure.edit_area', (int)$row->id_area) . '\')" title="Editar área"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteArea(\'' . url_to('departmental_structure.delete_area', (int)$row->id_area) . '\',\'' . $row->nome_area . '\')" title="Excluir área"><i class="fa fa-trash"></i></button>
                        <button class="btn btn-sm btn-primary" onclick="addSector(\'' . $row->id_area . '\')" title="Novo setor"><i class="fa fa-plus"></i> Setor</button>
                        <button class="btn btn-sm btn-info" onclick="nextSector(\'' . $row->id_area . '\', \'' . $row->nome_area . '\')" title="Ver setores"><i class="fa fa-list"></i> Ver setores</button>';
            } else {
                $btn = '<button class="btn btn-sm btn-primary disabled" title="Editar área"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir área"><i class="fa fa-trash"></i></button>
                        <button class="btn btn-sm btn-primary disabled" title="Novo setor"><i class="fa fa-plus"></i> Setor</button>
                        <button class="btn btn-sm btn-info disabled" title="Ver setores"><i class="fa fa-list"></i> Ver setores</button>';
            }

            $data[] = [
                $row->nome_departamento,
                $row->responsavel_departamento,
                $row->nome_area,
                $row->responsavel_area,
                $btn,
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listSectors(): bool|string
    {
        $groupId = $this->request->getPost('id_grupo');
        $unitId = $this->request->getPost('id_unidade');
        $idDepartamento = $this->request->getPost('id_depto');
        $idArea = $this->request->getPost('id_area');

        $qb = db_connect()
            ->table('empresa_grupos a')
            ->select('c.nome AS nome_departamento, c.responsavel AS responsavel_departamento')
            ->select('d.nome AS nome_area, d.responsavel AS responsavel_area')
            ->select('e.nome AS nome_setor, e.responsavel AS responsavel_setor, e.id AS id_setor')
            ->join('empresa_unidades b', 'b.id_grupo = a.id', 'left')
            ->join('empresa_departamentos c', 'c.id_unidade = b.id', 'left')
            ->join('empresa_areas d', 'd.id_departamento = c.id', 'left')
            ->join('empresa_setores e', 'e.id_area = d.id', 'left')
            ->where('a.id_empresa', session('empresa'))
            ->where('e.id IS NOT NULL');
        if ($groupId) {
            $qb->where('a.id', $groupId);
        }
        if ($unitId) {
            $qb->where('b.id', $unitId);
        }
        if ($idDepartamento) {
            $qb->where('c.id', $idDepartamento);
        }
        if ($idArea) {
            $qb->where('d.id', $idArea);
        }
        $sql = $qb->groupBy('e.id')->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_setor) {
                $btn = '<button class="btn btn-sm btn-primary" onclick="editSector(\'' . url_to('departmental_structure.edit_sector', intval($row->id_setor)) . '\')" title="Editar setor"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteSector(\'' . url_to('departmental_structure.delete_sector', intval($row->id_setor)) . '\',\'' . $row->nome_setor . '\')" title="Excluir setor"><i class="fa fa-trash"></i></button>';
            } else {
                $btn = '<button class="btn btn-sm btn-primary disabled" title="Editar setor"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir setor"><i class="fa fa-trash"></i></button>';
            }

            $data[] = [
                $row->nome_departamento,
                $row->responsavel_departamento,
                $row->nome_area,
                $row->responsavel_area,
                $row->nome_setor,
                $row->responsavel_setor,
                $btn,
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function editDepartment($id): bool|string
    {
        $department = (new CompanyDepartmentModel)->select('id, id_unidade, nome')->find($id);
        return json_encode($department);
    }

    public function editArea($id): bool|string
    {
        $area = (new CompanyAreaModel)->select('id, id_departamento, nome')->find($id);
        $area->departments = $this->getDepartments($area->id_departamento);
        return json_encode($area);
    }

    public function editSector($id): bool|string
    {
        $sector = (new CompanySectorModel)->select('id, id_area, nome')->find($id);
        $area = $sector->getArea();
        $sector->departments = $this->getDepartments($area->id_departamento);
        $sector->areas = $this->getAreas($area->id_departamento, $area->id);
        return json_encode($sector);
    }

    private function getDepartments($value = ''): string
    {
        $rows = (new CompanyDepartmentModel)->orderBy('nome')->findAll();
        $rows = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
        return form_dropdown('', $rows, $value);
    }

    private function getAreas($departmentId, $value): string
    {
        $rows = (new CompanyAreaModel)
            ->where('id_departamento', $departmentId)
            ->orderBy('nome')
            ->findAll();
        $rows = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
        return form_dropdown('', $rows, $value);
    }

    private function getSectors($areaId, $value): string
    {
        $rows = (new CompanySectorModel)
            ->where('id_area', $areaId)
            ->orderBy('nome')
            ->findAll();
        $rows = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
        return form_dropdown('', $rows, $value);
    }

    /**
     * @throws ReflectionException
     */
    public function createDepartment(): ResponseInterface
    {
        $data = new CompanyDepartment($this->request->getPost());
        $model = new CompanyDepartmentModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Departamento criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createArea(): ResponseInterface
    {
        $data = new CompanyArea($this->request->getPost());
        $model = new CompanyAreaModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Área criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createSector(): ResponseInterface
    {
        $data = new CompanySector($this->request->getPost());
        $model = new CompanySectorModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Setor criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateDepartment($id): ResponseInterface
    {
        $data = new CompanyDepartment($this->request->getRawInput());
        $model = new CompanyDepartmentModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Departamento atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateArea($id): ResponseInterface
    {
        $data = new CompanyArea($this->request->getRawInput());
        $model = new CompanyAreaModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Área atualizada com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateSector($id): ResponseInterface
    {
        $data = new CompanySector($this->request->getRawInput());
        $model = new CompanySectorModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Setor atualizado com sucesso']);
    }

    public function deleteDepartment($id): ResponseInterface
    {
        (new CompanyDepartmentModel)->delete($id);
        return $this->response->setJSON(['message' => 'Departamento removido com sucesso']);
    }

    public function deleteArea($id): ResponseInterface
    {
        (new CompanyAreaModel)->delete($id);
        return $this->response->setJSON(['message' => 'Área removida com sucesso']);
    }

    public function deleteSector($id): ResponseInterface
    {
        (new CompanySectorModel)->delete($id);
        return $this->response->setJSON(['message' => 'Setor removido com sucesso']);
    }
}
