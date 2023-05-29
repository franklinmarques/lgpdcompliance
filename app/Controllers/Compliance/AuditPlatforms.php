<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\AuditPlatform;
use App\Libraries\DataTables;
use App\Models\AuditPlatformModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class AuditPlatforms extends BaseController
{
    public function index(): string
    {
        return view('compliance/audit_platforms');
    }

    public function list(): false|string
    {
        $qb = db_connect()
            ->table('plataforma_auditorias')
            ->select('cliente, nome_plataforma, link_acesso, usuario_acesso, senha_acesso, observacoes, id')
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
                $row->nome_plataforma,
                $row->link_acesso,
                $row->usuario_acesso,
                $row->senha_acesso,
                $row->observacoes,
                '<button class="btn btn-sm btn-primary" onclick="editPlatform(\'' . url_to('audit_platforms.edit', $row->id) . '\')" title="Editar plataforma de auditoria"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePlatform(\'' . url_to('audit_platforms.delete', $row->id) . ',' . $row->nome_plataforma . '\')" title="Excluir plataforma de auditoria"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $clients = array_column($querySearch, 'cliente', 'cliente');
        $output->clients = form_dropdown('', ['' => 'Todas'] + $clients, $client);
        return json_encode($output);
    }

    public function edit($id): false|string
    {
        $data = (new AuditPlatformModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new AuditPlatform($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new AuditPlatformModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plataforma de auditoria criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new AuditPlatform($this->request->getRawInput());
        $model = new AuditPlatformModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plataforma de auditoria atualizada com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new AuditPlatformModel)->delete($id);
        return $this->response->setJSON(['message' => 'Plataforma de auditoria removida com sucesso']);
    }
}
