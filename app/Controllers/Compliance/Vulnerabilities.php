<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceVulnerability;
use App\Enums\ComplianceVulnerabilityIdentificationTypesEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceVulnerabilityModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Vulnerabilities extends BaseController
{
    public function index(): string
    {
        $model = (new ComplianceVulnerabilityModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('id')->findAll();
        $data = [
            'codes' => array_column($model, 'id', 'id'),
            'identificationTypes' => ComplianceVulnerabilityIdentificationTypesEnum::labels(),
        ];
        return view('compliance/vulnerabilities', $data);
    }

    public function listMap(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_vulnerabilidades')
            ->select('YEAR(data_hora_identificacao) AS ano, DATE(data_hora_identificacao) AS data', false)
            ->select('TIME(data_hora_identificacao) AS hora, id, tipo_identificacao, origem_identificacao', false)
            ->select('classificacao_severidade, titulo, resposta_ao_risco, plano_acao_mapeado')
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->ano,
                $row->data,
                $row->hora,
                $row->id,
                $row->tipo_identificacao,
                $row->origem_identificacao,
                $row->classificacao_severidade,
                $row->titulo,
                $row->resposta_ao_risco,
                $row->plano_acao_mapeado,
                '<button class="btn btn-sm btn-primary" onclick="editMap(\'' . url_to('vulnerabilities.edit_map', $row->id) . '\')" title="Editar mapa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMap(\'' . url_to('vulnerabilities.delete_map', $row->id) . ',' . $row->id . '\')" title="Excluir mapa"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function editMap($id): bool|string
    {
        $data = (new ComplianceVulnerabilityModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function createMap(): ResponseInterface
    {
        $data = new ComplianceVulnerability($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceVulnerabilityModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Mapa de vulnerabilidade criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateMap($id): ResponseInterface
    {
        $data = new ComplianceVulnerability($this->request->getRawInput());
        if (!isset($data->plano_acao_mapeado)) {
            $data->plano_acao_mapeado = 0;
        }
        $model = new ComplianceVulnerabilityModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Mapa de vulnerabilidade atualizado com sucesso']);
    }

    public function deleteMap($id): ResponseInterface
    {
        (new ComplianceVulnerabilityModel)->delete($id);
        return $this->response->setJSON(['message' => 'Mapa de vulnerabilidade removido com sucesso']);
    }
}
