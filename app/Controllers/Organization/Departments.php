<?php

namespace App\Controllers\Organization;

use App\Controllers\BaseController;
use App\Entities\CompanyArea;
use App\Entities\CompanyDepartment;
use App\Entities\CompanySector;
use App\Entities\CompanyUnit;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanySectorModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Departments extends BaseController
{
    public function index(): string
    {
        return view('organization/departments');
    }

    public function list(): bool|string
    {
        $unitId = $this->request->getPost('unit_id');
        $departmentId = $this->request->getPost('department_id');
        $qb = db_connect()
            ->table('empresa_unidades a')
            ->select('a.nome AS unidade, a.id AS id_unidade', false)
            ->select('b.nome AS departamento, b.id AS id_departamento', false)
            ->select('c.nome AS area, c.id AS id_area', false)
            ->select('d.nome AS setor, d.id AS id_setor', false)
            ->join('empresa_departamentos b', 'b.id_unidade = a.id', 'left')
            ->join('empresa_areas c', 'c.id_departamento = b.id', 'left')
            ->join('empresa_setores d', 'd.id_area = c.id', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($unitId) {
            $qb->where('a.id', $unitId);
        }
        if ($departmentId) {
            $qb->where('b.id', $departmentId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_departamento) {
                $btnDepartment = '<button class="btn btn-sm btn-primary" onclick="editDepartment(\'' . url_to('organization_departments.edit_department', (int)$row->id_departamento) . '\')" title="Editar departamento"><i class="fa fa-pencil"></i></button>
                                  <button class="btn btn-sm btn-danger" onclick="deleteDepartment(\'' . url_to('organization_departments.delete_department', (int)$row->id_departamento) . '\',\'' . $row->departamento . '\')" title="Excluir departamento"><i class="fa fa-trash"></i></button>
                                  <button class="btn btn-sm btn-primary" onclick="addArea(\'' . url_to('organization_departments.new_area', (int)$row->id_departamento) . '\')" title="Nova área"><i class="fa fa-plus"></i> Área</button>';
            } else {
                $btnDepartment = '<button class="btn btn-sm btn-primary" disabled title="Editar departamento"><i class="fa fa-pencil"></i></button>
                                  <button class="btn btn-sm btn-danger" disabled title="Excluir departamento"><i class="fa fa-trash"></i></button>
                                  <button class="btn btn-sm btn-primary" disabled title="Nova área"><i class="fa fa-plus"></i> Área</button>';
            }
            if ($row->id_area) {
                $btnArea = '<button class="btn btn-sm btn-primary" onclick="editArea(\'' . url_to('organization_departments.edit_area', (int)$row->id_area) . '\')" title="Editar área"><i class="fa fa-pencil"></i></button>
                            <button class="btn btn-sm btn-danger" onclick="deleteArea(\'' . url_to('organization_departments.delete_area', (int)$row->id_area) . '\',\'' . $row->area . '\')" title="Excluir área"><i class="fa fa-trash"></i></button>
                            <button class="btn btn-sm btn-primary" onclick="addSector(\'' . url_to('organization_departments.new_sector', (int)$row->id_area) . '\')" title="Novo setor"><i class="fa fa-plus"></i> Setor</button>';
            } else {
                $btnArea = '<button class="btn btn-sm btn-primary" disabled title="Editar área"><i class="fa fa-pencil"></i></button>
                            <button class="btn btn-sm btn-danger" disabled title="Excluir área"><i class="fa fa-trash"></i></button>
                            <button class="btn btn-sm btn-primary" disabled title="Novo setor"><i class="fa fa-plus"></i> Setor</button>';
            }
            if ($row->id_setor) {
                $btnSector = '<button class="btn btn-sm btn-primary" onclick="editSector(\'' . url_to('organization_departments.edit_sector', (int)$row->id_setor) . '\')" title="Editar setor"><i class="fa fa-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" onclick="deleteSector(\'' . url_to('organization_departments.delete_sector', (int)$row->id_setor) . '\',\'' . $row->setor . '\')" title="Excluir setor"><i class="fa fa-trash"></i></button>';
            } else {
                $btnSector = '<button class="btn btn-sm btn-primary" disabled title="Editar setor"><i class="fa fa-pencil"></i></button>
                              <button class="btn btn-sm btn-danger" disabled title="Excluir setor"><i class="fa fa-trash"></i></button>';
            }
            $data[] = [
                $row->unidade,
                '<button class="btn btn-sm btn-primary" onclick="editUnit(\'' . url_to('organization_departments.edit_unit', (int)$row->id_unidade) . '\')" title="Editar unidade"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteUnit(\'' . url_to('organization_departments.delete_unit', (int)$row->id_unidade) . '\',\'' . $row->unidade . '\')" title="Excluir unidade"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="addDepartment(\'' . url_to('organization_departments.new_department', (int)$row->id_unidade) . '\')" title="Novo departamento"><i class="fa fa-plus"></i> Departamento</button>',
                $row->departamento,
                $btnDepartment,
                $row->area,
                $btnArea,
                $row->setor,
                $btnSector,
            ];
        }
        $output->data = $data;
        $units = (new CompanyUnitModel)->where('id_empresa', session('empresa'))->orderBy('nome')->findAll();
        $units = array_column($units, 'nome', 'id');
        if ($unitId) {
            $departments = (new CompanyDepartmentModel)->where('id_unidade', $unitId)->orderBy('nome')->findAll();
            $departments = array_column($departments, 'nome', 'id');
        } else {
            $departments = [];
        }
        $output->units = form_dropdown('', ['' => 'Todas'] + $units, $unitId);
        $output->departments = form_dropdown('', ['' => 'Todos'] + $departments, $departmentId);
        return json_encode($output);
    }

    public function newDepartment($id): ResponseInterface|false|string
    {
        $unit = (new CompanyUnitModel)->find($id);
        if (empty($unit)) {
            return $this->response->setJSON('Unidade de origem não encontrada')->setStatusCode(400);
        }
        $data = [
            'id_unidade' => $unit->id,
            'nome_unidade' => $unit->nome,
        ];
        return json_encode($data);
    }

    public function newArea($id): ResponseInterface|false|string
    {
        $department = (new CompanyDepartmentModel)->find($id);
        if (empty($department)) {
            return $this->response->setJSON('Departamento de origem não encontrado')->setStatusCode(400);
        }
        $data = [
            'id_departamento' => $department->id,
            'nome_departamento' => $department->nome,
            'nome_unidade' => $department->unit->nome,
        ];
        return json_encode($data);
    }

    public function newSector($id): ResponseInterface|false|string
    {
        $area = (new CompanyAreaModel)->find($id);
        if (empty($area)) {
            return $this->response->setJSON('Área de origem não encontrada')->setStatusCode(400);
        }
        $department = $area->department;
        $data = [
            'id_area' => $area->id,
            'nome_area' => $area->nome,
            'nome_departamento' => $department->nome,
            'nome_unidade' => $department->unit->nome,
        ];
        return json_encode($data);
    }

    public function editUnit($id): bool|string
    {
        $department = (new CompanyUnitModel)->find($id);
        return json_encode($department);
    }

    public function editDepartment($id): ResponseInterface|false|string
    {
        $department = (new CompanyDepartmentModel)->find($id);
        if (empty($department)) {
            return $this->response->setJSON('Departamento não encontrado')->setStatusCode(400);
        }
        $department->nome_unidade = $department->unit->nome;
        return json_encode($department);
    }

    public function editArea($id): ResponseInterface|false|string
    {
        $area = (new CompanyAreaModel)->find($id);
        if (empty($area)) {
            return $this->response->setJSON('Área não encontrada')->setStatusCode(400);
        }
        $department = $area->department;
        $area->nome_departamento = $department->nome;
        $area->nome_unidade = $department->unit->nome;
        return json_encode($area);
    }

    public function editSector($id): ResponseInterface|false|string
    {
        $sector = (new CompanySectorModel)->find($id);
        if (empty($sector)) {
            return $this->response->setJSON('Setor não encontrado')->setStatusCode(400);
        }
        $area = $sector->area;
        $department = $area->department;
        $sector->nome_area = $area->nome;
        $sector->nome_departamento = $department->nome;
        $sector->nome_unidade = $department->unit->nome;
        return json_encode($sector);
    }

    /**
     * @throws ReflectionException
     */
    public function createUnit(): ResponseInterface
    {
        $data = new CompanyUnit($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CompanyUnitModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Unidade criada com sucesso'])->setStatusCode(201);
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
    public function updateUnit($id): ResponseInterface
    {
        $data = new CompanyUnit($this->request->getRawInput());
        $model = new CompanyUnitModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Unidade atualizada com sucesso']);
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

    public function deleteUnit($id): ResponseInterface
    {
        (new CompanyUnitModel)->delete($id);
        return $this->response->setJSON(['message' => 'Unidade removida com sucesso']);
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
