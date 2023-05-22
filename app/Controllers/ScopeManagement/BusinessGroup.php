<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Entities\CompanyGroup;
use App\Entities\CompanyUnit;
use App\Libraries\DataTables;
use App\Models\CompanyGroupModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class BusinessGroup extends BaseController
{
    public function index(): string
    {
        $groups = (new CompanyGroupModel)->orderBy('nome')->findAll();
        $groups = array_column($groups, 'nome', 'id');
        return view('scope_management/business_group', ['groups' => $groups]);
    }

    public function updateFilters(): bool|string
    {
        $data = ['groups' => $this->getGroups($this->request->getGet('id'))];
        return json_encode($data);
    }

    public function listGroups(): bool|string
    {
        $sql = db_connect()
            ->table('empresa_grupos')
            ->select('nome, id')
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-primary" onclick="editGroup(\'' . url_to('business_group.edit_group', $row->id) . '\')" title="Editar grupo"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteGroup(\'' . url_to('business_group.delete_group', $row->id) . '\',\'' . $row->nome . '\')" title="Excluir grupo"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="addUnit(\'' . url_to('business_group.new_unit', $row->id) . '\')" title="Nova unidade"><i class="fa fa-plus"></i> Unidade</button>
                 <button class="btn btn-sm btn-info" onclick="nextUnit(\'' . $row->id . '\', \'' . $row->nome . '\')" title="Ver unidades"><i class="fa fa-list"></i> Ver unidades</button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listUnits(): bool|string
    {
        $idGroup = $this->request->getPost('id_group');

        $qb = db_connect()
            ->table('empresa_grupos a')
            ->select('a.nome AS nome_grupo, b.nome AS nome_unidade, b.responsavel, b.id AS id_unidade')
            ->join('empresa_unidades b', 'b.id_grupo = a.id')
            ->where('a.id_empresa', session('empresa'));
        if ($idGroup) {
            $qb->where('a.id', $idGroup);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_unidade) {
                $btn = '<button class="btn btn-sm btn-primary" onclick="editUnit(\'' . url_to('business_group.edit_unit', $row->id_unidade) . '\')" title="Editar unidade"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteUnit(\'' . url_to('business_group.delete_unit', $row->id_unidade) . '\',\'' . $row->nome_unidade . '\')" title="Excluir unidade"><i class="fa fa-trash"></i></button>';
            } else {
                $btn = '<button class="btn btn-sm btn-primary disabled" title="Editar unidade"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-sm btn-danger disabled" title="Excluir unidade"><i class="fa fa-trash"></i></button>';
            }

            $data[] = [
                $row->nome_grupo,
                $row->nome_unidade,
                $row->responsavel,
                $btn,
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function newUnit(): bool|string
    {
        return json_encode([
            'groups' => $this->getGroups($this->request->getGet('group_id'))
        ]);
    }

    public function editGroup($id): bool|string
    {
        $group = (new CompanyGroupModel)->select('id, nome')->find($id);
        return json_encode($group);
    }

    public function editUnit($id): bool|string
    {
        $area = (new CompanyUnitModel)->select('id, id_grupo, nome')->find($id);
        $area->groups = [];//$this->getGroups($area->id_grupo);
        return json_encode($area);
    }

    private function getGroups($value): string
    {
        $rows = (new CompanyGroupModel)->orderBy('nome')->findAll();
        $rows = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
        return form_dropdown('', $rows, $value);
    }

    /**
     * @throws ReflectionException
     */
    public function createGroup(): ResponseInterface
    {
        $data = new CompanyGroup($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CompanyGroupModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Grupo criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createUnit(): ResponseInterface
    {
        $data = new CompanyUnit($this->request->getPost());
        $model = new CompanyUnitModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Unidade criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateGroup($id): ResponseInterface
    {
        $data = new CompanyGroup($this->request->getRawInput());
        $model = new CompanyGroupModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Grupo atualizado com sucesso']);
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

    public function deleteGroup($id): ResponseInterface
    {
        (new CompanyGroupModel)->delete($id);
        return $this->response->setJSON(['message' => 'Grupo removido com sucesso']);
    }

    public function deleteUnit($id): ResponseInterface
    {
        (new CompanyUnitModel)->delete($id);
        return $this->response->setJSON(['message' => 'Unidade removida com sucesso']);
    }
}
