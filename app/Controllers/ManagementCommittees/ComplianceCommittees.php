<?php

namespace App\Controllers\ManagementCommittees;

use App\Controllers\BaseController;
use App\Entities\CommiteeCompliance;
use App\Enums\CommiteeTypeEnum;
use App\Libraries\DataTables;
use App\Models\CommiteeComplianceModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class ComplianceCommittees extends BaseController
{
    public function index(): string
    {
        $data = ['types' => CommiteeTypeEnum::labels()];
        return view('management_committees/compliance_committees', $data);
    }

    public function list(): bool|string
    {
        $qb = (new CommiteeComplianceModel)->builder()
            ->select('titulo, tipo, data_hora, classificacao, id')
            ->select("DATE_FORMAT(data_hora, '%d/%m/%Y %H:%i') AS data_hora_de", false)
            ->where('id_empresa', session('empresa'));
        if ($type = $this->request->getPost('type')) {
            $qb->where('tipo', $type);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->tipo,
                $row->data_hora_de,
                $row->classificacao,
                '<button class="btn btn-sm btn-primary" onclick="editMeeting(\'' . url_to('compliance_committees.edit_meeting', $row->id) . '\')" title="Editar reunião"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editSchedule(\'' . url_to('compliance_committees.edit_schedule', $row->id) . '\')" title="Editar pauta">Pauta</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMeeting(\'' . url_to('compliance_committees.delete_meeting', $row->id) . ',' . $row->id . '\')" title="Excluir reunião"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="viewSchedule(\'' . url_to('compliance_committees.view_schedule', $row->id) . '\')" title="Ver pauta">Ver pauta</button>
                 <button class="btn btn-sm btn-primary" onclick="printSchedule(\'' . url_to('compliance_committees.print_schedule', $row->id) . '\')" title="Imprimir pauta">Imprimir pauta</button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function editMeeting($id): bool|string
    {
        $data = (new CommiteeComplianceModel)->find($id);
        return json_encode($data);
    }

    public function editSchedule($id): bool|string
    {
        $data = (new CommiteeComplianceModel)->find($id);
        return json_encode($data);
    }

    public function viewSchedule($id): bool|string
    {
        $data = (new CommiteeComplianceModel)->find($id);
        return json_encode($data);
    }

    public function printSchedule($id): bool|string
    {
        $data = (new CommiteeComplianceModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function createMeeting(): ResponseInterface
    {
        $data = new CommiteeCompliance($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CommiteeComplianceModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Reunião criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function updateMeeting($id)
    {
        $data = new CommiteeCompliance($this->request->getRawInput());
        $model = new CommiteeComplianceModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Reunião atualizada com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveSchedule($id)
    {
        $data = ($model = new CommiteeComplianceModel)->find($id);
        $data->fill($this->request->getRawInput());
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Pauta salva com sucesso']);
    }

    public function deleteMeeting($id): ResponseInterface
    {
        (new CommiteeComplianceModel)->delete($id);
        return $this->response->setJSON(['message' => 'Reunião removida com sucesso']);
    }

    public function deleteScheduke($id): ResponseInterface
    {
        (new CommiteeComplianceModel)->delete($id);
        return $this->response->setJSON(['message' => 'Pauta removida com sucesso']);
    }
}
