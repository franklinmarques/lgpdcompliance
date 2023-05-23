<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\AuditRequester;
use App\Libraries\DataTables;
use App\Models\AuditRequesterModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class ReceivedAudits extends BaseController
{
    public function index(): string
    {
        return view('compliance/received_audits');
    }

    public function list(): false|string
    {
        $qb = db_connect()
            ->table('auditoria_requisitantes')
            ->select('cliente, data_requisicao, data_resposta, identificacao_auditoria, nome, telefone')
            ->select('email, privacidade_respondente, seguranca_respondente, outras_areas_respondente, id')
            ->select("DATE_FORMAT(data_requisicao, '%d/%m/%Y') AS data_requisicao_de", false)
            ->select("DATE_FORMAT(data_resposta, '%d/%m/%Y') AS data_resposta_de", false)
            ->where('id_empresa', session('empresa'));
        $querySearch = $qb->orderBy('cliente')->get(reset: false)->getResultArray();
        if ($client = $this->request->getPost('client')) {
            $qb->where('cliente', $client);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->cliente,
                $row->data_requisicao_de,
                $row->data_resposta_de,
                $row->identificacao_auditoria,
                $row->nome,
                $row->telefone,
                $row->email,
                $row->privacidade_respondente,
                $row->seguranca_respondente,
                $row->outras_areas_respondente,
                '<button class="btn btn-sm btn-primary" onclick="editAudit(\'' . url_to('received_audits.edit', $row->id) . '\')" title="Editar auditoria"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editDetails(\'' . $row->id . '\')" title="Detalhes">Detalhes</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAudit(\'' . url_to('received_audits.delete', $row->id) . ',' . $row->cliente . '\')" title="Excluir auditoria"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $clients = array_column($querySearch, 'cliente', 'cliente');
        $output->clients = form_dropdown('', ['' => 'Todas'] + $clients, $client);
        return json_encode($output);   
    }

    public function edit($id): false|string
    {
        $data = (new AuditRequesterModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new AuditRequester($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new AuditRequesterModel;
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
        $data = new AuditRequester($this->request->getRawInput());
        $model = new AuditRequesterModel;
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
        $data = new AuditRequester($this->request->getRawInput());
        if (!isset($data->resposta_via_plataforma)) {
            $data->resposta_via_plataforma = null;
        }
        $model = new AuditRequesterModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Detalhes atualizados com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new AuditRequesterModel)->delete($id);
        return $this->response->setJSON(['message' => 'Auditoria removida com sucesso']);
    }
}
