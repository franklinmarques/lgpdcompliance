<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceVulnerability;
use App\Entities\ComplianceVulnerabilityManagement;
use App\Entities\ComplianceVulnerabilityTreatment;
use App\Enums\AffirmationNegationEnum;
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

    public function list(): bool|string
    {
        $qb = db_connect()
            ->table('conformidade_vulnerabilidades')
            ->select('titulo, data_hora_identificacao AS data1, data_hora_identificacao AS data2', false)
            ->select('data_hora_identificacao AS hora1, id, tipo_identificacao, origem_identificacao', false)
            ->select('classificacao_severidade, resposta_ao_risco, plano_acao_mapeado')
            ->select("YEAR(data_hora_identificacao) AS ano", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%d/%m/%Y') AS data", false)
            ->select("DATE_FORMAT(data_hora_identificacao, '%H:%i') AS hora", false)
            ->where('id_empresa', session('empresa'));
        if ($vulnerabilityId = $this->request->getPost('vulnerability_id')) {
            $qb->where('id', $vulnerabilityId);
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
                AffirmationNegationEnum::tryFrom($row->plano_acao_mapeado)?->label(),
                '<button class="btn btn-sm btn-primary" onclick="editMap(\'' . url_to('vulnerabilities.edit', $row->id) . '\')" title="Editar mapa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editManagement(\'' . url_to('vulnerabilities.edit_management', $row->id) . '\')">Gestão</button>
                 <button class="btn btn-sm btn-primary" onclick="editTreatment(\'' . url_to('vulnerabilities.edit_treatment', $row->id) . '\')">Tratamento</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMap(\'' . url_to('vulnerabilities.delete', $row->id) . "','" . $row->id . '\')" title="Excluir mapa"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        $vulnerabilities = (new ComplianceVulnerabilityModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('id')->findAll();
        $vulnerabilities = ['' => 'Todas'] + array_column($vulnerabilities, 'titulo', 'id');
        $output->vulnerabilities = form_dropdown('', $vulnerabilities, $vulnerabilityId);
        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceVulnerabilityModel)->find($id);
        return json_encode($data);
    }

    public function editManagement($id): bool|string
    {
        $data = (new ComplianceVulnerabilityManagementModel)->find($id);
        if (empty($data)) {
            $data = ['id_vulnerabilidade' => $id];
        }
        return json_encode($data);
    }

    public function editTreatment($id): bool|string
    {
        $data = (new ComplianceVulnerabilityTreatmentModel)->find($id);
        if (empty($data)) {
            $data = ['id_vulnerabilidade' => $id];
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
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
    public function update($id): ResponseInterface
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
    public function saveManagement(): ResponseInterface
    {
        $data = new ComplianceVulnerabilityManagement($this->request->getRawInput());
        $model = new ComplianceVulnerabilityManagementModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Gestão de vulnerabilidade salvo com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveTreatment(): ResponseInterface
    {
        $data = new ComplianceVulnerabilityTreatment($this->request->getRawInput());
        if (!isset($data->plano_acao)) {
            $data->plano_acao = 0;
        }
        $model = new ComplianceVulnerabilityTreatmentModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de vulnerabilidade salvo com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new ComplianceVulnerabilityModel)->delete($id);
        return $this->response->setJSON(['message' => 'Mapa de vulnerabilidade removido com sucesso']);
    }

    public function deleteManagement($id): ResponseInterface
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
