<?php

namespace App\Controllers\Committees;

use App\Controllers\BaseController;
use App\Entities\CommitteeType;
use App\Libraries\DataTables;
use App\Models\CommitteeTypeModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Types extends BaseController
{
    public function index(): string
    {
        return view('committees/types');
    }

    public function list(): false|string
    {
        $sql = (new CommitteeTypeModel)->builder()
            ->select('nome, descricao, id')
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->descricao,
                '<button class="btn btn-sm btn-primary" onclick="editType(\'' . url_to('committee_types.edit', $row->id) . '\')" title="Editar tipo"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteType(\'' . url_to('committee_types.delete', $row->id) . "','" . $row->nome . '\')" title="Excluir tipo"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit($id): ResponseInterface|false|string
    {
        $data = (new CommitteeTypeModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Tipo de comitê não encontrado')->setStatusCode(400);
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new CommitteeType($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CommitteeTypeModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Tipo de comitê criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new CommitteeType($this->request->getRawInput());
        $model = new CommitteeTypeModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Tipo de comitê atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CommitteeTypeModel)->delete($id);
        return $this->response->setJSON(['message' => 'Tipo de comitê removido com sucesso']);
    }
}
