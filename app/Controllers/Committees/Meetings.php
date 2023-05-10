<?php

namespace App\Controllers\Committees;

use App\Controllers\BaseController;
use App\Entities\CommitteeMeeting;
use App\Enums\CommitteeTypeEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeMeetingModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Meetings extends BaseController
{
    public function index(): string
    {
        $data = ['committeeTypes' => CommitteeTypeEnum::labels()];
        return view('committees/meetings', $data);
    }

    public function list(): bool|string
    {
        $qb = (new CommitteeMeetingModel)->builder()
            ->select('titulo, tipo_comite, data_hora, tipo_reuniao, id')
            ->select("DATE_FORMAT(data_hora, '%d/%m/%Y %H:%i') AS data_hora_de", false)
            ->where('id_empresa', session('empresa'));
        if ($committeeType = $this->request->getPost('committee_type')) {
            $qb->where('tipo_comite', $committeeType);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->tipo_comite,
                $row->data_hora_de,
                $row->tipo_reuniao,
                '<button class="btn btn-sm btn-primary" onclick="editMeeting(\'' . url_to('committee_meetings.edit', $row->id) . '\')" title="Editar reunião"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editMinute(\'' . url_to('committee_meetings.edit_minute', $row->id) . '\')" title="Editar ata">Ata</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMeeting(\'' . url_to('committee_meetings.delete', $row->id) . ',' . $row->id . '\')" title="Excluir reunião"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="viewMinute(\'' . url_to('committee_meetings.view_minute', $row->id) . '\')" title="Ver ata">Ver ata</button>
                 <button class="btn btn-sm btn-primary" onclick="printMinute(\'' . url_to('committee_meetings.print_minute', $row->id) . '\')" title="Imprimir ata">Imprimir ata</button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit($id): bool|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        return json_encode($data);
    }

    public function editMinute($id): bool|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        return json_encode($data);
    }

    public function viewMinute($id): bool|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        return json_encode($data);
    }

    public function printMinute($id): bool|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new CommitteeMeeting($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new CommitteeMeetingModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Reunião criada com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new CommitteeMeeting($this->request->getRawInput());
        $model = new CommitteeMeetingModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Reunião atualizada com sucesso']);
    }

    /**
     * @throws ReflectionException
     */
    public function saveMinute($id)
    {
        $data = ($model = new CommitteeMeetingModel)->find($id);
        $data->fill($this->request->getRawInput());
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Ata salva com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CommitteeMeetingModel)->delete($id);
        return $this->response->setJSON(['message' => 'Reunião removida com sucesso']);
    }

    public function deleteMinute($id): ResponseInterface
    {
        (new CommitteeMeetingModel)->delete($id);
        return $this->response->setJSON(['message' => 'Ata removida com sucesso']);
    }
}
