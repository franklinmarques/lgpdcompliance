<?php

namespace App\Controllers\Organization;

use App\Controllers\BaseController;
use App\Entities\CompanyFunction;
use App\Entities\CompanyOffice;
use App\Libraries\DataTables;
use App\Models\CompanyFunctionModel;
use App\Models\CompanyOfficeModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Functions extends BaseController
{
    public function index(): string
    {
        return view('organization/functions');
    }

    public function list(): bool|string
    {
        $sql = db_connect()
            ->table('empresa_cargos a')
            ->select('a.nome AS office, a.id AS office_id', false)
            ->select('b.nome AS function, b.id AS function_id', false)
            ->join('empresa_funcoes b', 'b.id_cargo = a.id', 'left')
            ->where('a.id_empresa', session('empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $btnOffice = '<button class="btn btn-sm btn-primary" onclick="editOffice(\'' . url_to('organization_functions.edit_office', intval($row->office_id)) . '\')" title="Editar cargo"><i class="fa fa-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteOffice(\'' . url_to('organization_functions.delete_office', intval($row->office_id)) . '\',\'' . $row->office . '\')" title="Excluir cargo"><i class="fa fa-trash"></i></button>
                          <button class="btn btn-sm btn-primary" onclick="addFunction(\'' . url_to('organization_functions.new_function', intval($row->office_id)) . '\')" title="Nova função"><i class="fa fa-plus"></i> Função</button>';
            if ($row->function_id) {
                $btnFunction = '<button class="btn btn-sm btn-primary" onclick="editFunction(\'' . url_to('organization_functions.edit_function', intval($row->function_id)) . '\')" title="Editar função"><i class="fa fa-pencil"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="deleteFunction(\'' . url_to('organization_functions.delete_function', intval($row->function_id)) . '\',\'' . $row->function . '\')" title="Excluir função"><i class="fa fa-trash"></i></button>';
            } else {
                $btnFunction = '<button class="btn btn-sm btn-primary disabled" title="Editar função"><i class="fa fa-pencil"></i></button>
                                <button class="btn btn-sm btn-danger disabled" title="Excluir função"><i class="fa fa-trash"></i></button>';
            }
            $data[] = [
                $row->office,
                $btnOffice,
                $row->function,
                $btnFunction,
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function newFunction($id): ResponseInterface|false|string
    {
        $office = (new CompanyOfficeModel)->find($id);
        if (empty($office)) {
            return $this->response->setJSON('Cargo de origem não encontrado')->setStatusCode(400);
        }
        $data = [
            'id_cargo' => $office->id,
            'nome_cargo' => $office->nome,
        ];
        return json_encode($data);
    }

    public function editOffice($id): ResponseInterface|false|string
    {
        $office = (new CompanyOfficeModel)->find($id);
        if (empty($office)) {
            return $this->response->setJSON('Cargo não encontrado')->setStatusCode(400);
        }
        return json_encode($office);
    }

    public function editFunction($id): ResponseInterface|false|string
    {
        $function = (new CompanyFunctionModel)->find($id);
        if (empty($function)) {
            return $this->response->setJSON('Função não encontrada')->setStatusCode(400);
        }
        $function->nome_cargo = $function->office->nome;
        return json_encode($function);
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
