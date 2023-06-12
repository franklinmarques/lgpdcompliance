<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceRightHolder;
use App\Enums\AffirmationNegationEnum;
use App\Enums\ComplianceRightHolderImpactEnum;
use App\Enums\ComplianceRightHolderPriorityEnum;
use App\Enums\ComplianceRightHolderStatusEnum;
use App\Enums\InternalExternalType2Enum;
use App\Libraries\DataTables;
use App\Models\ComplianceRightHolderModel;
use App\Models\ComplianceRightHolderTypeModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class RightHolders extends BaseController
{
    public function index(): string
    {
        $data = [
            'priorities' => ['' => 'selecione...'] + ComplianceRightHolderPriorityEnum::labels(),
            'impacts' => ['' => 'selecione...'] + ComplianceRightHolderImpactEnum::labels(),
            'origins' => ['' => 'selecione...'] + InternalExternalType2Enum::labels(),
            'statuses' => ['' => 'selecione...'] + ComplianceRightHolderStatusEnum::labels(),
        ];
        return view('compliance/right_holders', $data);
    }

    public function list(): bool|string
    {
        $qb = db_connect()
            ->table('conformidade_direitos_titulares a')
            ->select('a.id, a.origem, a.data_hora, b.descricao AS tipo, a.status_solicitacao, a.severidade, a.impacto')
            ->select('a.ocorreu_vazamento_dados, a.titular_dados, a.validacao_autenticidade, a.data_hora_tratamento')
            ->select('a.plano_acoes_solicitacao, a.plano_acoes_realizacoes, a.descricao_solicitacao')
            ->select("DATE_FORMAT(a.data_hora, '%d/%m/%Y<br>%H:%i') AS data_hora_de", false)
            ->select("DATE_FORMAT(a.data_hora_tratamento, '%d/%m/%Y<br>%H:%i') AS data_hora_tratamento_de", false)
            ->join('conformidade_tipo_solicitacao_titulares b', 'b.id = a.id_tipo', 'left')
            ->where('a.id_empresa', session('empresa'));
        if ($origin = $this->request->getPost('origin')) {
            $qb->where('a.origem', $origin);
        }
        $sql = $qb->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->origem,
                $row->data_hora_de,
                $row->tipo,
                ComplianceRightHolderStatusEnum::tryFrom($row->status_solicitacao)?->label(),
                ComplianceRightHolderPriorityEnum::tryFrom($row->severidade)?->label(),
                ComplianceRightHolderImpactEnum::tryFrom($row->impacto)?->label(),
                AffirmationNegationEnum::tryFrom($row->ocorreu_vazamento_dados)?->label(),
                $row->titular_dados,
                $row->validacao_autenticidade,
                $row->data_hora_tratamento_de,
                $row->plano_acoes_solicitacao,
                $row->plano_acoes_realizacoes,
                $row->descricao_solicitacao,
                '<button class="btn btn-sm btn-primary" onclick="editRightHolder(\'' . url_to('right_holders.edit', $row->id) . '\')" title="Editar descrição"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRightHolder(\'' . url_to('right_holders.delete', $row->id) . "','" . $row->id . '\')" title="Excluir descrição"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $origins = array_column($dt->getResult(), 'origem', 'origem');
        asort($origins);
        $output->origins = form_dropdown('', ['' => 'Todas'] + $origins, $origin);
        return json_encode($output);
    }

    public function new(): false|string
    {
        $types = (new ComplianceRightHolderTypeModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('descricao')
            ->findAll();
        $types = ['' => 'selecione...'] + array_column($types, 'descricao', 'id');
        $data = [
            'types' => form_dropdown('', $types)
        ];
        return json_encode($data);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceRightHolderModel)->find($id);
        $types = (new ComplianceRightHolderTypeModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('descricao')
            ->findAll();
        $types = ['' => 'selecione...'] + array_column($types, 'descricao', 'id');
        $data->types = form_dropdown('', $types, $data->id_tipo);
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
