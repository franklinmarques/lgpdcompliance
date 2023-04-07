<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceRightHolder;
use App\Libraries\DataTables;
use App\Models\ComplianceRightHolderModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class RightHolders extends BaseController
{
    public function index(): string
    {
        $model = (new ComplianceRightHolderModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('id')->findAll();
        $data = ['codes' => array_column($model, 'id', 'id')];
        return view('compliance/right_holders', $data);
    }

    public function listDescriptions(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_direitos_titulares')
            ->select('id, origem, data_hora, tipo, severidade, impacto')
            ->select('vazamento_dados, titular_dados,  validacao_autenticidade')
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->origem,
                $row->data_hora,
                $row->tipo,
                $row->severidade,
                $row->impacto,
                $row->vazamento_dados,
                $row->titular_dados,
                $row->validacao_autenticidade,
                '<button class="btn btn-sm btn-primary" onclick="editRightHolder(\'' . url_to('right_holders.edit', $row->id) . '\')" title="Editar descrição"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRightHolder(\'' . url_to('right_holders.delete', $row->id) . ',' . $row->id . '\')" title="Excluir descrição"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listHandlings(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_direitos_titulares')
            ->select('data_hora_tratamento, descricao_solicitacao')
            ->select('plano_acoes_solicitacao, plano_acoes_realizacoes, status_solicitacao, id')
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->data_hora_tratamento,
                $row->descricao_solicitacao,
                $row->plano_acoes_solicitacao,
                $row->plano_acoes_realizacoes,
                $row->status_solicitacao,
                '<button class="btn btn-sm btn-primary" onclick="editRightHolder(\'' . url_to('right_holders.edit', $row->id) . '\')" title="Editar tratamento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRightHolder(\'' . url_to('right_holders.delete', $row->id) . ',' . $row->id . '\')" title="Excluir tratamento"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceRightHolderModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new ComplianceRightHolder($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceRightHolderModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Solicitação criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new ComplianceRightHolder($this->request->getRawInput());
        $model = new ComplianceRightHolderModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Solicitação atualizada com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new ComplianceRightHolderModel)->delete($id);
        return $this->response->setJSON(['message' => 'Solicitação removida com sucesso']);
    }
}
