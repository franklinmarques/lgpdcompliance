<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceRightHolder;
use App\Enums\AffirmationNegationEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceRightHolderModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class RightHolders extends BaseController
{
    public function index(): string
    {
        return view('compliance/right_holders');
    }

    public function list(): bool|string
    {
        $qb = db_connect()
            ->table('conformidade_direitos_titulares')
            ->select('origem, status_solicitacao, data_hora, tipo, severidade, impacto')
            ->select('ocorreu_vazamento_dados, titular_dados, validacao_autenticidade, data_hora_tratamento')
            ->select('plano_acoes_solicitacao, plano_acoes_realizacoes, descricao_solicitacao, id')
            ->select("DATE_FORMAT(data_hora, '%d/%m/%Y %H:%i') AS data_hora_de", false)
            ->select("DATE_FORMAT(data_hora_tratamento, '%d/%m/%Y %H:%i') AS data_hora_tratamento_de", false)
            ->where('id_empresa', session('empresa'));
        if ($origin = $this->request->getPost('origin')) {
            $qb->where('origem', $origin);
        }
        $sql = $qb->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->origem,
                $row->status_solicitacao,
                $row->data_hora_de,
                $row->tipo,
                $row->severidade,
                $row->impacto,
                AffirmationNegationEnum::tryFrom($row->ocorreu_vazamento_dados)?->label(),
                $row->titular_dados,
                $row->validacao_autenticidade,
                $row->data_hora_tratamento_de,
                $row->plano_acoes_solicitacao,
                $row->plano_acoes_realizacoes,
                $row->descricao_solicitacao,
                '<button class="btn btn-sm btn-primary" onclick="editRightHolder(\'' . url_to('right_holders.edit', $row->id) . '\')" title="Editar descrição"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRightHolder(\'' . url_to('right_holders.delete', $row->id) . ',' . $row->id . '\')" title="Excluir descrição"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $origins = array_column($dt->getResult(), 'origem', 'origem');
        asort($origins);
        $output->origins = form_dropdown('', ['' => 'Todas'] + $origins, $origin);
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
        if (!isset($data->ocorreu_vazamento_dados)) {
            $data->ocorreu_vazamento_dados = null;
        }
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
