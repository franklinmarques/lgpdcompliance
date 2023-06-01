<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\Document;
use App\Enums\ActiveInactiveStatusEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeTypeModel;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyUnitModel;
use App\Models\DocumentModel;
use App\Models\DocumentTypeModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Documents extends BaseController
{

    public function index(): string
    {
        $data = ['statuses' => ['' => 'selecione...'] + ActiveInactiveStatusEnum::labels()];
        return view('compliance/documents', $data);
    }

    public function list(): false|string
    {
        $qb = db_connect()
            ->table('documentos a')
            ->select('a.nome, b.nome AS tipo, a.status, a.versao, a.data_publicacao', false)
            ->select("c.nome AS comite, CONCAT(c.nome, '/', d.nome) AS departamento_area, a.id", false)
            ->select("DATE_FORMAT(a.data_publicacao, '%d/%m/%Y') AS data_publicacao_de, a.id_tipo", false)
            ->join('documento_tipos b', 'b.id = a.id_tipo')
            ->join('empresa_departamentos c', 'c.id = a.id_departamento', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->where('a.id_empresa', session('empresa'));
        $querySearch = $qb->orderBy('tipo')->get(reset: false)->getResultArray();
        if ($typeId = $this->request->getPost('type')) {
            $qb->where('a.id_tipo', $typeId);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->tipo,
                ActiveInactiveStatusEnum::tryFrom($row->status)?->label(),
                $row->versao,
                $row->data_publicacao_de,
                $row->comite,
                $row->departamento_area,
                '<button class="btn btn-sm btn-primary" onclick="editDocument(\'' . url_to('documents.edit', intval($row->id)) . '\')" title="Editar documento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDocument(\'' . url_to('documents.delete', intval($row->id)) . '\',\'' . $row->nome . '\')" title="Excluir documento"><i class="fa fa-trash"></i></button>'
            ];
        }
        $output->data = $data;
        $types = array_column($querySearch, 'tipo', 'id_tipo');
        $output->types = form_dropdown('', ['' => 'Todos'] + $types, $typeId);
        return json_encode($output);
    }

    public function new(): false|string
    {
        $types = (new DocumentTypeModel)->findOptions('nome', 'selecione...');
        $company = ['id_empresa' => session('empresa')];
        $committees = (new CommitteeTypeModel)->where($company)->findOptions('nome', 'selecione...');
        $units = (new CompanyUnitModel)->where($company)->findOptions('nome', 'selecione...');
        $data = [
            'types' => form_dropdown('', $types),
            'committees' => form_dropdown('', $committees),
            'units' => form_dropdown('', $units),
        ];
        return json_encode($data);
    }

    public function edit($id): ResponseInterface|false|string
    {
        $data = (new DocumentModel)->find($id);
        if (empty($data)) {
            return $this->response->setJSON('Documento não encontrado')->setStatusCode(400);
        }
        $optTypes = (new DocumentTypeModel)->findOptions('nome', 'selecione...');
        $company = ['id_empresa' => session('empresa')];
        $optCommittees = (new CommitteeTypeModel)->where($company)->findOptions('nome', 'selecione...');
        $optUnits = (new CompanyUnitModel)->where($company)->findOptions('nome', 'selecione...');
        if ($data->id_unidade and array_key_exists($data->id_unidade, $optUnits)) {
            $optDepartments = (new CompanyDepartmentModel)
                ->where('id_unidade', $data->id_unidade)
                ->findOptions('nome', 'selecione...');
        } else {
            $optDepartments = ['' => 'selecione...'];
        }
        if ($data->id_departamento and array_key_exists($data->id_departamento, $optDepartments)) {
            $optAreas = (new CompanyAreaModel)
                ->where('id_departamento', $data->id_departamento)
                ->findOptions('nome', 'selecione...');
        } else {
            $optAreas = ['' => 'selecione...'];
        }
        $data->types = form_dropdown('', $optTypes, $data->id_tipo);
        $data->committees = form_dropdown('', $optCommittees, $data->id_comite);
        $data->units = form_dropdown('', $optUnits, $data->id_unidade);
        $data->departments = form_dropdown('', $optDepartments, $data->id_departamento);
        $data->areas = form_dropdown('', $optAreas, $data->id_area);
        return json_encode($data);
    }

    public function filterStructures(): false|string
    {
        $unitId = $this->request->getGet('unit_id');
        $departmentId = $this->request->getGet('department_id');
        $areaId = $this->request->getGet('area_id');
        $optDepartments = (new CompanyDepartmentModel)
            ->where('id_unidade', $unitId ?: null)
            ->findOptions('nome', 'selecione...');
        if ($departmentId and array_key_exists($departmentId, $optDepartments)) {
            $optAreas = (new CompanyAreaModel)
                ->where('id_departamento', $departmentId)
                ->findOptions('nome', 'selecione...');
        } else {
            $optAreas = ['' => 'selecione...'];
        }
        $data = [
            'departments' => form_dropdown('', $optDepartments, $departmentId),
            'areas' => form_dropdown('', $optAreas, $areaId),
        ];
        return json_encode($data);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $data = new Document($this->request->getPost());
        $data->id_empresa = session('empresa');
        $model = new DocumentModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Documento criado com sucesso'])->setStatusCode(201);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id)
    {
        $data = new Document($this->request->getRawInput());
        $model = new DocumentModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Documento atualizado com sucesso']);
    }

    public function delete($id): ResponseInterface
    {
        (new DocumentModel)->delete($id);
        return $this->response->setJSON(['message' => 'Docuemnto removido com sucesso']);
    }
}