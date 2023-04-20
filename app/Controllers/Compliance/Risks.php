<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\ComplianceRisk;
use App\Entities\ComplianceRiskDetail;
use App\Enums\ComplianceRiskPriorityRankingEnum;
use App\Enums\ComplianceRiskStatusEnum;
use App\Libraries\DataTables;
use App\Models\ComplianceRiskDetailModel;
use App\Models\ComplianceRiskModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Risks extends BaseController
{
    public function index(): string
    {
        $data = [
            'priorityRatings' => ComplianceRiskPriorityRankingEnum::labels(),
            'riskStatuses' => ComplianceRiskStatusEnum::labels(),
        ];
        return view('compliance/risks', $data);
    }

    public function list(): bool|string
    {
        $sql = db_connect()
            ->table('conformidade_riscos')
            ->select('id, titulo, ano, data_hora')
            ->select("DATE_FORMAT(data_hora, '%H:%i') AS hora", false)
            ->select('identidade_risco, identidade_ameaca')
            ->select("DATE_FORMAT(data_hora, '%d/%m/%Y') AS data", false)
            ->where('id_empresa', session('empresa'))
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->titulo,
                $row->ano,
                $row->data,
                $row->hora,
                $row->identidade_risco,
                $row->identidade_ameaca,
                '<button class="btn btn-sm btn-primary" onclick="editRisk(\'' . url_to('risks.edit', $row->id) . '\')" title="Editar incidente"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editDetails(\'' . url_to('risks.edit_details', $row->id) . '\')" title="Editar detalhes">Detalhes</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteRisk(\'' . url_to('risks.delete', $row->id) . "','" . $row->id . '\')" title="Excluir incidente"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new ComplianceRiskModel)->find($id);
        return json_encode($data);
    }

    public function editDetails($id): bool|string
    {
        $data = (new ComplianceRiskDetailModel)->find($id);
        if (empty($data)) {
            $data = ['id_risco' => $id];
        }
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new ComplianceRisk($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceRiskModel;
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
        $data = new ComplianceRisk($this->request->getRawInput());
        $model = new ComplianceRiskModel;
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
        $data = new ComplianceRiskDetail($this->request->getRawInput());
        if (!isset($data->plano_acao_automatizado)) {
            $data->plano_acao_automatizado = 0;
        }
        $model = new ComplianceRiskDetailModel;
        if (!$model->save($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Detalhes do incidente salvo com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new ComplianceRiskModel)->delete($id);
        return $this->response->setJSON(['message' => 'Incidente removido com sucesso']);
    }

    public function deleteDetails($id): ResponseInterface
    {
        (new ComplianceRiskDetailModel)->delete($id);
        return $this->response->setJSON(['message' => 'Detalhes do incidente removido com sucesso']);
    }
}
