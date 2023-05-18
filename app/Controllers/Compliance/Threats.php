<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceThreat;
use App\Entities\ComplianceThreatManagement;
use App\Entities\ComplianceThreatTreatment;
use App\Enums\AffirmationNegationEnum;
use App\Enums\ComplianceThreatRiskResponseEnum;
use App\Enums\ComplianceThreatSeverityEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceThreatManagementModel;
use App\Models\ComplianceThreatModel;
use App\Models\ComplianceThreatTreatmentModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Threats extends BaseController
{
    public function index(): string
    {
        $model = (new ComplianceThreatModel)
            ->where('id_empresa', session('empresa'))
            ->orderBy('id')->findAll();
        $data = [
            'titles' => array_column($model, 'nome', 'id'),
            'severityDegrees' => ComplianceThreatSeverityEnum::labels(),
            'riskResponses' => ComplianceThreatRiskResponseEnum::labels(),
        ];
        return view('compliance/threats', $data);
    }

    public function list(): bool|string
    {
        $sql = db_connect()
            ->table('conformidade_ameacas')
            ->select('nome, area, responsavel_ameaca, grau_severidade', false)
            ->select('referencia_gestao_ameacas, gestao_ameacas_aplicada, tipo, id')
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->area,
                $row->responsavel_ameaca,
                ComplianceThreatSeverityEnum::tryFrom($row->grau_severidade)?->label(),
                $row->referencia_gestao_ameacas,
                AffirmationNegationEnum::tryFrom($row->gestao_ameacas_aplicada)?->label(),
                $row->tipo,
                '<button class="btn btn-sm btn-primary" onclick="editMap(\'' . url_to('threats.edit', $row->id) . '\')" title="Editar mapa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editManagement(\'' . url_to('threats.edit_management', $row->id) . '\')">Gestão</button>
                 <button class="btn btn-sm btn-primary" onclick="editTreatment(\'' . url_to('threats.edit_treatment', $row->id) . '\')">Tratamento</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMap(\'' . url_to('threats.delete', $row->id) . "','" . $row->id . '\')" title="Excluir mapa"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceThreatModel)->find($id);
        return json_encode($data);
    }

    public function editManagement($id): bool|string
    {
        $data = (new ComplianceThreatManagementModel)->find($id);
        if (empty($data)) {
            $data = ['id_ameaca' => $id];
        }
        return json_encode($data);
    }

    public function editTreatment($id): bool|string
    {
        $data = (new ComplianceThreatTreatmentModel)->find($id);
        if (empty($data)) {
            $data = ['id_ameaca' => $id];
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new ComplianceThreat($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceThreatModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Mapa de ameaça criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $data = new ComplianceThreat($this->request->getRawInput());
        if (!isset($data->gestao_riscos_aplicada)) {
            $data->gestao_riscos_aplicada = 0;
        }
        $model = new ComplianceThreatModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Mapa de ameaça atualizado com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveManagement(): ResponseInterface
    {
        $data = new ComplianceThreatManagement($this->request->getRawInput());
        $model = new ComplianceThreatManagementModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Gestão de ameaça salvo com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveTreatment(): ResponseInterface
    {
        $data = new ComplianceThreatTreatment($this->request->getRawInput());
        if (!isset($data->necessita_investimento)) {
            $data->necessita_investimento = 0;
        }
        $model = new ComplianceThreatTreatmentModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de ameaça salvo com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new ComplianceThreatModel)->delete($id);
        return $this->response->setJSON(['message' => 'Mapa de ameaça removido com sucesso']);
    }

    public function deleteManagement($id): ResponseInterface
    {
        (new ComplianceThreatManagementModel)->delete($id);
        return $this->response->setJSON(['message' => 'Gestão de ameaça removido com sucesso']);
    }

    public function deleteTreatment($id): ResponseInterface
    {
        (new ComplianceThreatTreatmentModel)->delete($id);
        return $this->response->setJSON(['message' => 'Plano de tratamento de ameaça removido com sucesso']);
    }
}
