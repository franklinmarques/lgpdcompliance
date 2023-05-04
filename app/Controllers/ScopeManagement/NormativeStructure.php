<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyRequirement;
use App\Entities\CompanyStandard;
use App\Libraries\DataTables;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyRequirementModel;
use App\Models\CompanyStandardModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class NormativeStructure extends BaseController
{
    public function index(): string
    {
        $departments = (new CompanyDepartmentModel)->orderBy('nome')->findAll();
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $data = [
            'departments' => ['' => 'selecione...'] + array_column($departments, 'nome', 'id'),
            'standards' => ['' => 'selecione...'] + array_column($standards, 'nome', 'id'),
        ];
        return view('scope_management/normative_structure', $data);
    }

    public function listStandards(): bool|string
    {
        $qb = db_connect()
            ->table('empresa_normas a')
            ->select('a.nome, a.descricao, a.classificacao_obrigatoria')
            ->select('a.norma_legislativa, a.id, c.nome AS requisito, c.id AS id_requisito')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento_responsavel', 'left')
            ->join('empresa_requisitos c', 'c.id_norma = a.id', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($standardId = $this->request->getPost('standard_id')) {
            $qb->where('a.id', $standardId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $btnStandards = '<button class="btn btn-sm btn-primary" onclick="editStandard(\'' . url_to('normative_structure.edit_standard', intval($row->id)) . '\')" title="Editar norma"><i class="fa fa-pencil"></i></button>
                             <button class="btn btn-sm btn-danger" onclick="deleteStandard(\'' . url_to('normative_structure.delete_standard', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir norma"><i class="fa fa-trash"></i></button>
                             <button class="btn btn-sm btn-primary" onclick="addRequirement(\'' . intval($row->id) . '\')" title="Novo requisito"><i class="fa fa-plus"></i> Requisito</button>';
            if ($row->id_requisito) {
                $btnRequirements = '<button class="btn btn-sm btn-primary" onclick="editRequirement(\'' . url_to('normative_structure.edit_requirement', intval($row->id_requisito)) . '\')" title="Editar requisito"><i class="fa fa-pencil"></i></button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteRequirement(\'' . url_to('normative_structure.delete_requirement', intval($row->id_requisito)) . '\',\'' . $row->requisito . '\')" title="Excluir requisito"><i class="fa fa-trash"></i></button>';
            } else {
                $btnRequirements = '<button class="btn btn-sm btn-primary disabled" title="Editar requisito"><i class="fa fa-pencil"></i></button>
                                    <button class="btn btn-sm btn-danger disabled" title="Excluir requisito"><i class="fa fa-trash"></i></button>';
            }

            $data[] = [
                $row->nome,
                $row->descricao,
                $row->classificacao_obrigatoria,
                $row->norma_legislativa,
                $btnStandards,
                $row->requisito,
                $btnRequirements,
            ];
        }
        $output->data = $data;
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = ['' => 'Todas'] + array_column($standards, 'nome', 'id');
        $output->standards = form_dropdown('', $standards, $standardId);
        return json_encode($output);
    }

    public function listRequirements(): bool|string
    {
        $qb = db_connect()
            ->table('empresa_requisitos a')
            ->select('b.nome AS norma, a.nome, a.numero, a.classificacao_obrigatoria')
            ->select('a.controle_aplicavel, a.registro_aplicavel, a.detalhes, a.id')
            ->join('empresa_normas b', 'b.id = a.id_norma')
            ->where('b.id_empresa', session('empresa'));
        if ($standardId = $this->request->getPost('standard_id')) {
            $qb->where('b.id', $standardId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $btnStandards = '<button class="btn btn-sm btn-primary" onclick="editRequirement(\'' . url_to('normative_structure.edit_requirement', intval($row->id)) . '\')" title="Editar requisito"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRequirement(\'' . url_to('normative_structure.delete_requirement', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir requisito"><i class="fa fa-trash"></i></button>';
            $btnRequirements = '<button class="btn btn-sm btn-primary" onclick="editRequirement(\'' . url_to('normative_structure.edit_requirement', intval($row->id)) . '\')" title="Editar requisito"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRequirement(\'' . url_to('normative_structure.delete_requirement', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir requisito"><i class="fa fa-trash"></i></button>';
            $data[] = [
                $row->norma,
                $row->nome,
                $row->numero,
                $row->classificacao_obrigatoria,
                $row->controle_aplicavel,
                $row->registro_aplicavel,
                $row->detalhes,
                '<button class="btn btn-sm btn-primary" onclick="editRequirement(\'' . url_to('normative_structure.edit_requirement', intval($row->id)) . '\')" title="Editar requisito"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRequirement(\'' . url_to('normative_structure.delete_requirement', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir requisito"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function newRequirement(): false|string
    {
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = ['' => 'selecione...'] + array_column($standards, 'nome', 'id');
        return json_encode([
            'standards' => form_dropdown('', $standards, $this->request->getGet('standard_id')),
        ]);
    }

    public function editStandard($id): bool|string
    {
        $data = (new CompanyStandardModel)->find($id);
        return json_encode($data);
    }

    public function editRequirement($id): bool|string
    {
        $data = (new CompanyRequirementModel)->find($id);
        $standards = (new CompanyStandardModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')->findAll();
        $standards = ['' => 'selecione...'] + array_column($standards, 'nome', 'id');
        $data->standards = form_dropdown('', $standards, $id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function createStandard(): ResponseInterface
    {
        $data = new CompanyStandard($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CompanyStandardModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Norma criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createRequirement(): ResponseInterface
    {
        $data = new CompanyRequirement($this->request->getPost());
        $model = new CompanyRequirementModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Requisito criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateStandard($id): ResponseInterface
    {
        $data = new CompanyStandard($this->request->getRawInput());
        if (!isset($data->classificacao_obrigatoria)) {
            $data->classificacao_obrigatoria = 0;
        }
        if (!isset($data->norma_legislativa)) {
            $data->norma_legislativa = 0;
        }
        $model = new CompanyStandardModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Norma atualizada com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateRequirement($id): ResponseInterface
    {
        $data = new CompanyRequirement($this->request->getRawInput());
        if (!isset($data->classificacao_obrigatoria)) {
            $data->classificacao_obrigatoria = 0;
        }
        if (!isset($data->controle_aplicavel)) {
            $data->controle_aplicavel = 0;
        }
        if (!isset($data->registro_aplicavel)) {
            $data->registro_aplicavel = 0;
        }
        $model = new CompanyRequirementModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Requisito atualizado com sucesso']);
    }

    public function deleteStandard($id): ResponseInterface
    {
        (new CompanyStandardModel)->delete($id);
        return $this->response->setJSON(['message' => 'Norma removida com sucesso']);
    }

    public function deleteRequirement($id): ResponseInterface
    {
        (new CompanyRequirementModel)->delete($id);
        return $this->response->setJSON(['message' => 'Requisito removida com sucesso']);
    }
}
