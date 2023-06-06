<?php

namespace App\Controllers\Committees;

use App\Controllers\BaseController;
use App\Entities\CommitteeMeeting;
use App\Enums\CommitteeTypeEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeMeetingModel;
use App\Models\CommitteeModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Meetings extends BaseController
{
    public function index(): string
    {
        $data = [
            'committees' => $this->getCommittes(),
            'committeeTypes' => CommitteeTypeEnum::labels(),
        ];
        return view('committees/meetings', $data);
    }

    private function getCommittes(): array
    {
        $committee = (new CommitteeModel)
            ->select('id, nome')
            ->where('id_empresa', session('empresa'))
            ->orderBy('nome')
            ->findAll();
        return array_column($committee, 'nome', 'id');
    }

    public function list(): bool|string
    {
        $qb = (new CommitteeMeetingModel)->setTable('comite_reunioes a')->builder()
            ->select('a.titulo, b.nome AS comite, a.data_hora, a.tipo_reuniao, a.id', false)
            ->select("DATE_FORMAT(a.data_hora, '%d/%m/%Y %H:%i') AS data_hora_de", false)
            ->join('comites b', 'b.id = a.id_comite')
            ->where('b.id_empresa', session('empresa'));
        if ($committeeId = $this->request->getPost('committee_id')) {
            $qb->where('a.id_comite', $committeeId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->comite,
                $row->data_hora_de,
                $row->tipo_reuniao,
                '<button class="btn btn-sm btn-primary" onclick="editMeeting(\'' . url_to('committee_meetings.edit', $row->id) . '\')" title="Editar reunião"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="editMinute(\'' . url_to('committee_meetings.edit_minute', $row->id) . '\')" title="Editar ata">Ata</button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMeeting(\'' . url_to('committee_meetings.delete', $row->id) . "','" . $row->titulo . '\')" title="Excluir reunião"><i class="fa fa-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="viewMinute(\'' . url_to('committee_meetings.view_minute', $row->id) . '\')" title="Ver ata">Ver ata</button>
                 <button class="btn btn-sm btn-primary" onclick="printMinute(\'' . url_to('committee_meetings.print_minute', $row->id) . '\')" title="Imprimir ata">Imprimir ata</button>',
            ];
        }
        $output->data = $data;
        $output->committees = form_dropdown('', ['' => 'Todos'] + $this->getCommittes(), $committeeId);
        return json_encode($output);
    }

    public function new(): bool|string
    {
        $data = ['id_comite' => form_dropdown('', ['' => 'selecione...'] + $this->getCommittes())];
        return json_encode($data);
    }

    public function edit($id): ResponseInterface|false|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Reunião de comitê não encontrada')->setStatusCode(400);
        }
        $data->dropdowns = [
            'id_comite' => form_dropdown('', ['' => 'selecione...'] + $this->getCommittes(), $data->id_comite),
        ];
        return json_encode($data);
    }

    public function editMinute($id): ResponseInterface|false|string
    {
        $data = (new CommitteeMeetingModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Reunião de comitê não encontrada')->setStatusCode(400);
        }
        return json_encode($data);
    }

    public function viewMinute($id): ResponseInterface|false|string
    {
        return $this->editMinute($id);
    }

    public function printMinute($id): ResponseInterface|false|string
    {
        return $this->editMinute($id);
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
        return $this->response->setJSON(['message' => 'Reunião de comitê criada com sucesso'])->setStatusCode(201);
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
        return $this->response->setJSON(['message' => 'Reunião de comitê atualizada com sucesso']);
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
        return $this->response->setJSON(['message' => 'Ata da reunião salva com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new CommitteeMeetingModel)->delete($id);
        return $this->response->setJSON(['message' => 'Reunião de comitê removida com sucesso']);
    }

    public function deleteMinute($id): ResponseInterface
    {
        (new CommitteeMeetingModel)->delete($id);
        return $this->response->setJSON(['message' => 'Ata da reunião removida com sucesso']);
    }
}
