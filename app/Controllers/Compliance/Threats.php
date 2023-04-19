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

    public function listMap(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_ameacas')
            ->select('id, nome, area, responsavel_risco, grau_severidade', false)
            ->select('referencia_gestao_riscos, gestao_riscos_aplicada, tipo')
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $row->area,
                $row->responsavel_risco,
                ComplianceThreatSeverityEnum::tryFrom($row->grau_severidade)->value ?? null,
                $row->referencia_gestao_riscos,
                $row->gestao_riscos_aplicada,
                $row->tipo,
                '<button class="btn btn-sm btn-primary" onclick="editMap(\'' . url_to('threats.edit_map', $row->id) . '\')" title="Editar mapa"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMap(\'' . url_to('threats.delete_map', $row->id) . ',' . $row->id . '\')" title="Excluir mapa"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listManagement(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_gestao_ameacas')
            ->select('fator_risco, resposta_risco, controles, id')
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->fator_risco,
                $row->resposta_risco,
                $row->controles,
                '<button class="btn btn-sm btn-primary" onclick="editManagement(\'' . url_to('threats.edit_management', $row->id) . '\')" title="Editar gestão"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteManagement(\'' . url_to('threats.delete_management', $row->id) . ',' . $row->id . '\')" title="Excluir gestão"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function listTreatment(): bool|string
    {
        $id = $this->request->getPost('id');

        $qb = db_connect()
            ->table('conformidade_tratamento_ameacas')
            ->select('acoes, necessita_investimento', false)
            ->select("FORMAT(valor_solicitado, 2, 'de_DE') AS valor_solicitado", false)
            ->select("FORMAT(valor_aprovado, 2, 'de_DE') AS valor_aprovado", false)
            ->select('detalhamento_investimentos_necessarios, responsavel_acao, data_prazo_acao, id', false)
            ->select("DATE_FORMAT(data_prazo_acao, '%d/%m/%Y') AS data_prazo_acao_de", false)
            ->where('id_empresa', session('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        $sql = $qb->getCompiledSelect();

        $output = (new DataTables)->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->acoes,
                AffirmationNegationEnum::tryFrom($row->necessita_investimento)?->label(),
                strlen($row->valor_solicitado) ? 'R$ ' . $row->valor_solicitado : null,
                strlen($row->valor_aprovado) ? 'R$ ' . $row->valor_aprovado : null,
                $row->detalhamento_investimentos_necessarios,
                $row->responsavel_acao,
                $row->data_prazo_acao_de,
                '<button class="btn btn-sm btn-primary" onclick="editTreatment(\'' . url_to('threats.edit_treatment', $row->id) . '\')" title="Editar tratamento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteTreatment(\'' . url_to('threats.delete_treatment', $row->id) . ',' . $row->id . '\')" title="Excluir tratamento"><i class="fa fa-trash"></i></button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    public function editMap($id): bool|string
    {
        $data = (new ComplianceThreatModel)->find($id);
        return json_encode($data);
    }

    public function editManagement($id): bool|string
    {
        $data = (new ComplianceThreatManagementModel)->find($id);
        return json_encode($data);
    }

    public function editTreatment($id): bool|string
    {
        $data = (new ComplianceThreatTreatmentModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function createMap(): ResponseInterface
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
    public function createManagement(): ResponseInterface
    {
        $data = new ComplianceThreatManagement($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceThreatManagementModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Gestão de ameaça criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function createTreatment(): ResponseInterface
    {
        $data = new ComplianceThreatTreatment($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new ComplianceThreatTreatmentModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de ameaça criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateMap($id): ResponseInterface
    {
        $data = new ComplianceThreat($this->request->getRawInput());
        if (!isset($data->gestao_riscos_aplicada)) {
            $data->gestao_riscos_aplicada = 0;
        }
        $model = new ComplianceThreatModel;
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
        $data = new ComplianceThreatManagement($this->request->getRawInput());
        $model = new ComplianceThreatManagementModel;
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
        $data = new ComplianceThreatTreatment($this->request->getRawInput());
        if (!isset($data->necessita_investimento)) {
            $data->necessita_investimento = 0;
        }
        $model = new ComplianceThreatTreatmentModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Plano de tratamento de vulnerabilidade atualizado com sucesso']);
    }

    public function deleteMap($id): ResponseInterface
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
