<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyFunction;
use App\Entities\CompanyOffice;
use App\Libraries\DataTables;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyFunctionModel;
use App\Models\CompanyGroupModel;
use App\Models\CompanyOfficeModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class FunctionalStructure extends BaseController
{
    public function index(): string
    {
        $groups = (new CompanyGroupModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome', 'asc')
            ->findAll();
        $groups = ['' => 'Todos'] + array_column($groups, 'nome', 'id');
        $offices = (new CompanyOfficeModel)->orderBy('nome')->findAll();
        $offices = array_column($offices, 'nome', 'id');
        $data = [
            'groups' => $groups,
            'units' => ['' => 'Todas'],
            'departments' => ['' => 'Todos'],
            'areas' => ['' => 'Todas'],
            'offices' => $offices
        ];
        return view('scope_management/functional_structure', $data);
    }

    public function updateFilters(): bool|string
    {
        $units = (new CompanyUnitModel)->where('id_grupo', $this->request->getGet('groups'))->orderBy('nome')->findAll();
        $units = ['' => 'Todas'] + array_column($units, 'nome', 'id');

        $unitId = $this->request->getGet('units');
        $departments = (new CompanyDepartmentModel)->where('id_unidade', $unitId)->orderBy('nome')->findAll();
        $departments = ['' => 'Todos'] + array_column($departments, 'nome', 'id');

        $departmentId = $this->request->getGet('departments');
        $areas = (new CompanyAreaModel)->where('id_departamento', $departmentId)->orderBy('nome')->findAll();
        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        return json_encode([
            'units' => form_dropdown('', $units, $unitId),
            'departments' => form_dropdown('', $departments, $departmentId),
            'areas' => form_dropdown('', $areas, $this->request->getGet('areas')),
        ]);
    }

    public function listOffices(): bool|string
    {
        $sql = db_connect()
            ->table('empresa_cargos')
            ->select('nome, id')
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-primary" onclick="editOffice(\'' . url_to('functional_structure.edit_office', intval($row->id)) . '\')" title="Editar cargo"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteOffice(\'' . url_to('functional_structure.delete_office', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir cargo"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="addFunction(\'' . url_to('functional_structure.new_function', intval($row->id)) . '\')" title="Nova função"><i class="fa fa-plus"></i> Função</button>
                 <button class="btn btn-sm btn-info" onclick="nextFunction(\'' . $row->id . '\', \'' . $row->nome . '\')" title="Ver funções"><i class="fa fa-list"></i> Ver funções</button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function listFunctions(): bool|string
    {
        $officeId = $this->request->getPost('office_id');
        $qb = db_connect()
            ->table('empresa_cargos a')
            ->select('a.nome AS nome_cargo, b.nome AS nome_funcao, b.id AS id_funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id')
            ->where('a.id_empresa', session('empresa'));
        if ($officeId) {
            $qb->where('a.id', $officeId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_funcao) {
                $btn = '<button class="btn btn-sm btn-primary" onclick="editFunction(\'' . url_to('functional_structure.edit_function', intval($row->id_funcao)) . '\')" title="Editar função"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteFunction(\'' . url_to('functional_structure.delete_function', intval($row->id_funcao)) . '\',\'' . $row->nome_funcao . '\')" title="Excluir função"><i class="fa fa-trash"></i></button>';
            } else {
                $btn = '<button class="btn btn-sm btn-primary disabled" title="Editar função"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir função"><i class="fa fa-trash"></i></button>';
            }
            $data[] = [
                $row->nome_cargo,
                $row->nome_funcao,
                $btn,
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function newFunction(): bool|string
    {
        return json_encode([
            'offices' => $this->getOffices($this->request->getGet('office_id'))
        ]);
    }

    public function editOffice($id): bool|string
    {
        $office = (new CompanyOfficeModel)->select('id, nome')->find($id);
        return json_encode($office);
    }

    public function editFunction($id): bool|string
    {
        $functions = (new CompanyFunctionModel)->select('id, id_cargo, nome')->find($id);
        $functions->offices = $this->getOffices($functions->id_cargo);
        return json_encode($functions);
    }

    private function getOffices($value): string
    {
        $rows = (new CompanyOfficeModel)->orderBy('nome')->findAll();
        $rows = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
        return form_dropdown('', $rows, $value);
    }

    /**
     * @throws ReflectionException
     */
    public function createOffice(): ResponseInterface
    {
        $data = new CompanyOffice($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CompanyOfficeModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Cargo criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createFunction(): ResponseInterface
    {
        $data = new CompanyFunction($this->request->getPost());
        $model = new CompanyFunctionModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Função criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateOffice($id): ResponseInterface
    {
        $data = new CompanyOffice($this->request->getRawInput());
        $model = new CompanyOfficeModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Cargo atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateFunction($id): ResponseInterface
    {
        $data = new CompanyFunction($this->request->getRawInput());
        $model = new CompanyFunctionModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Função atualizada com sucesso']);
    }

    public function deleteOffice($id): ResponseInterface
    {
        (new CompanyOfficeModel)->delete($id);
        return $this->response->setJSON(['message' => 'Cargo removido com sucesso']);
    }

    public function deleteFunction($id): ResponseInterface
    {
        (new CompanyFunctionModel)->delete($id);
        return $this->response->setJSON(['message' => 'Função removida com sucesso']);
    }
}
