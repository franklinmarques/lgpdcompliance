<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceVulnerability;
use App\Entities\ComplianceVulnerabilityManagement;
use App\Entities\ComplianceVulnerabilityTreatment;
use App\Enums\ComplianceVulnerabilityIdentificationTypesEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceVulnerabilityManagementModel;
use App\Models\ComplianceVulnerabilityModel;
use App\Models\ComplianceVulnerabilityTreatmentModel;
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
            ->select('titulo, data_hora_identificacao AS data1, data_hora_identificacao AS data2', false)
            ->select('data_hora_identificacao AS hora1, id, tipo_identificacao, origem_identificacao', false)
            ->select('classificacao_severidade, resposta_ao_risco, plano_acao_mapeado')
            ->select("YEAR(data_hora_identificacao) AS ano", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%d/%m/%Y') AS data", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%H:%i') AS hora", false)
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->ano,
                $row->data,
                $row->hora,
                $row->id,
                $row->tipo_identificacao,
                $row->origem_identificacao,
                $row->classificacao_severidade,
                $row->resposta_ao_risco,
                $row->plano_acao_mapeado,
                '<button class="btn btn-sm btn-primary" onclick="editMap(\'' . url_to('vulnerabilities.edit_map', $row->id) . '\')" title="Editar mapa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMap(\'' . url_to('vulnerabilities.delete_map', $row->id) . ',' . $row->id . '\')" title="Excluir mapa"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listManagement(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_gestao_vulnerabilidades')
            ->select('ano_identificacao, data_hora_tratativa AS data1, data_hora_tratativa AS hora1', false)
            ->select('responsavel_identificacao, descricao_falha_vulnerabilidade, correcao_tecnica_sugerida', false)
            ->select('correcao_tecnica_aplicada, responsavel_correcao, data_correcao_aplicada, id', false)
            ->select("DATE_FORMAT(data_hora_tratativa, '%d/%m/%Y') AS data", false)
            ->select("DATE_FORMAT(data_hora_tratativa, '%H:%i') AS hora", false)
            ->select("DATE_FORMAT(data_correcao_aplicada, '%d/%m/%Y') AS data_correcao_aplicada_de", false)
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->ano_identificacao,
                $row->data,
                $row->hora,
                $row->responsavel_identificacao,
                $row->descricao_falha_vulnerabilidade,
                $row->correcao_tecnica_sugerida,
                $row->correcao_tecnica_aplicada,
                $row->responsavel_correcao,
                $row->data_correcao_aplicada_de,
                '<button class="btn btn-sm btn-primary" onclick="editManagement(\'' . url_to('vulnerabilities.edit_management', $row->id) . '\')" title="Editar gestão"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteManagement(\'' . url_to('vulnerabilities.delete_management', $row->id) . ',' . $row->id . '\')" title="Excluir gestão"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listTreatment(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_tratamento_vulnerabilidades')
            ->select('data_hora_identificacao AS ano1, data_hora_identificacao AS data1, data_hora_identificacao AS hora1', false)
            ->select('tipo_identificacao, origem, classificacao_severidade, titulo_vulnerabilidade, resposta_ao_risco', false)
            ->select('plano_acao, data_execucao, relatório_plano_vulnerabilidade, id', false)
            ->select("YEAR(data_hora_identificacao) AS ano", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%d/%m/%Y') AS data", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%H:%i') AS hora", false)
            ->select("DATE_FORMAT(data_execucao, '%d/%m/%Y') AS data_execucao_de", false)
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
                $row->tipo_identificacao,
                $row->origem,
                $row->classificacao_severidade,
                $row->titulo_vulnerabilidade,
                $row->resposta_ao_risco,
                $row->plano_acao,
                $row->data_execucao_de,
                $row->relatório_plano_vulnerabilidade,
                '<button class="btn btn-sm btn-primary" onclick="editTreatment(\'' . url_to('vulnerabilities.edit_treatment', $row->id) . '\')" title="Editar tratamento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteTreatment(\'' . url_to('vulnerabilities.delete_treatment', $row->id) . ',' . $row->id . '\')" title="Excluir tratamento"><i class="fa fa-trash"></i></button>',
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

    public function editManagement($id): bool|string
    {
        $data = (new ComplianceVulnerabilityManagementModel)->find($id);
        return json_encode($data);
    }

    public function editTreatment($id): bool|string
    {
        $data = (new ComplianceVulnerabilityTreatmentModel)->find($id);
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
    public function createManagement(): ResponseInterface
    {
        $data = new ComplianceVulnerabilityManagement($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceVulnerabilityManagementModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Gestão de vulnerabilidade criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createtreatment(): ResponseInterface
    {
        $data = new ComplianceVulnerabilityTreatment($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceVulnerabilityTreatmentModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de vulnerabilidade criado com sucesso'])->setStatusCode(201);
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

    /**
     * @throws ReflectionException
     */
    public function updateManagement($id): ResponseInterface
    {
        $data = new ComplianceVulnerabilityManagement($this->request->getRawInput());
        $model = new ComplianceVulnerabilityManagementModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Gestão de vulnerabilidade atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function updateTreatment($id): ResponseInterface
    {
        $data = new ComplianceVulnerabilityTreatment($this->request->getRawInput());
        if (!isset($data->plano_acao)) {
            $data->plano_acao = 0;
        }
        $model = new ComplianceVulnerabilityTreatmentModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de vulnerabilidade atualizado com sucesso']);
    }

    public function deleteMap($id): ResponseInterface
    {
        (new ComplianceVulnerabilityModel)->delete($id);
        return $this->response->setJSON(['message' => 'Mapa de vulnerabilidade removido com sucesso']);
    }

    public function deleteManamgement($id): ResponseInterface
    {
        (new ComplianceVulnerabilityManagementModel)->delete($id);
        return $this->response->setJSON(['message' => 'Gestão de vulnerabilidade removido com sucesso']);
    }

    public function deleteTreatment($id): ResponseInterface
    {
        (new ComplianceVulnerabilityTreatmentModel)->delete($id);
        return $this->response->setJSON(['message' => 'Plano de tratamento de vulnerabilidade removido com sucesso']);
    }
}
