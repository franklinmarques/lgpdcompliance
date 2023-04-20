<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceIncident;
use App\Entities\ComplianceIncidentDetail;
use App\Entities\ComplianceVulnerability;
use App\Entities\ComplianceVulnerabilityManagement;
use App\Entities\ComplianceVulnerabilityTreatment;
use App\Enums\ComplianceVulnerabilityIdentificationTypesEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceIncidentDetailModel;
use App\Models\ComplianceIncidentModel;
use App\Models\ComplianceVulnerabilityManagementModel;
use App\Models\ComplianceVulnerabilityModel;
use App\Models\ComplianceVulnerabilityTreatmentModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Incidents extends BaseController
{
    public function index(): string
    {
        return view('compliance/incidents');
    }

    public function list(): bool|string
    {
        $sql = db_connect()
            ->table('conformidade_incidentes')
            ->select('id, descricao, ano, data_hora, origem')
            ->select('departamento_responsavel, departamentos_afetados')
            ->select("DATE_FORMAT(data_hora, '%d/%m/%Y %H:%i') AS data_hora_de", false)
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->descricao,
                $row->ano,
                $row->data_hora_de,
                $row->origem,
                $row->departamento_responsavel,
                $row->departamentos_afetados,
                '<button class="btn btn-sm btn-primary" onclick="editIncident(\'' . url_to('incidents.edit', $row->id) . '\')" title="Editar incidente"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editDetails(\'' . url_to('incidents.edit_details', $row->id) . '\')" title="Editar detalhes">Detalhes</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteIncident(\'' . url_to('incidents.delete', $row->id) . "','" . $row->id . '\')" title="Excluir incidente"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceIncidentModel)->find($id);
        return json_encode($data);
    }

    public function editDetails($id): bool|string
    {
        $data = (new ComplianceIncidentDetailModel)->find($id);
        if (empty($data)) {
            $data = ['id_incidente' => $id];
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new ComplianceIncident($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceIncidentModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Incidente criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new ComplianceIncident($this->request->getRawInput());
        $model = new ComplianceIncidentModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Incidente atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveDetails(): ResponseInterface
    {
        $data = new ComplianceIncidentDetail($this->request->getRawInput());
        $model = new ComplianceIncidentDetailModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Detalhes do incidente salvo com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new ComplianceIncidentModel)->delete($id);
        return $this->response->setJSON(['message' => 'Incidente removido com sucesso']);
    }

    public function deleteDetails($id): ResponseInterface
    {
        (new ComplianceIncidentDetailModel)->delete($id);
        return $this->response->setJSON(['message' => 'Detalhes do incidente removido com sucesso']);
    }
}
