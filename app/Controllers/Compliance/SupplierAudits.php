<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\AuditProvider;
use App\Enums\InternalExternalType1Enum;
use App\Enums\AuditQuizTypeEnum;
use App\Libraries\DataTables;
use App\Models\AuditProviderModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class SupplierAudits extends BaseController
{
    public function index(): string
    {
        $data = [
            'providerTypes' => ['' => 'selecione...'] + InternalExternalType1Enum::labels(),
            'quizTypes' => ['' => 'selecione...'] + AuditQuizTypeEnum::labels(),
        ];
        return view('compliance/supplier_audits', $data);
    }

    public function list(): false|string
    {
        $qb = db_connect()
            ->table('auditoria_fornecedores')
            ->select('fornecedor, data_envio, identificacao_auditoria, nome')
            ->select('telefone, email, tipo_fornecedor, tipo_questionario, id')
            ->select("DATE_FORMAT(data_envio, '%d/%m/%Y') AS data_envio_de", false)
            ->where('id_empresa', session('empresa'));
        $querySearch = $qb->orderBy('fornecedor')->get(reset: false)->getResultArray();
        if ($provider = $this->request->getPost('provider')) {
            $qb->where('fornecedor', $provider);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->fornecedor,
                $row->data_envio_de,
                $row->identificacao_auditoria,
                $row->nome,
                $row->telefone,
                $row->email,
                $row->tipo_fornecedor,
                $row->tipo_questionario,
                '<button class="btn btn-sm btn-primary" onclick="editAudit(\'' . url_to('supplier_audits.edit', $row->id) . '\')" title="Editar auditoria"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editDetails(\'' . $row->id . '\')" title="Detalhes">Detalhes</button>
                 <button class="btn btn-sm btn-primary" title="Questionário">Questionário</button>
                 <button class="btn btn-sm btn-primary" title="Imprimir">Imprimir</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAudit(\'' . url_to('supplier_audits.delete', $row->id) . ',' . $row->fornecedor . '\')" title="Excluir auditoria"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $providers = array_column($querySearch, 'fornecedor', 'fornecedor');
        $output->providers = form_dropdown('', ['' => 'Todas'] + $providers, $provider);
        return json_encode($output);
    }

    public function edit($id): false|string
    {
        $data = (new AuditProviderModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new AuditProvider($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new AuditProviderModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Auditoria criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new AuditProvider($this->request->getRawInput());
        $model = new AuditProviderModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Auditoria atualizada com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateDetails($id)
    {
        $data = new AuditProvider($this->request->getRawInput());
        $model = new AuditProviderModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Detalhes atualizados com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new AuditProviderModel)->delete($id);
        return $this->response->setJSON(['message' => 'Auditoria removida com sucesso']);
    }
}
