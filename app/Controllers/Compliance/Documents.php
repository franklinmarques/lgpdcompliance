<?php

namespace App\Controllers\Compliance;

use App\Controllers\BaseController;
use App\Entities\CompanyDepartment;
use App\Entities\CompanyUnit;
use App\Entities\Document;
use App\Enums\ActiveInactiveStatusEnum;
use App\Libraries\DataTables;
use App\Models\CommitteeTypeModel;
use App\Models\CompanyAreaModel;
use App\Models\CompanyDepartmentModel;
use App\Models\CompanyUnitModel;
use App\Models\DocumentModel;
use App\Models\DocumentTypeModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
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
        if ($typeId = $this->request->getPost('type_id')) {
            $qb->where('a.origem', $typeId);
        }
        $sql = $qb->getCompiledSelect();
        $dt = new DataTables;
        $output = $dt->query($sql);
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
        $types = array_column($dt->getResult(), 'tipo', 'id_tipo');
        asort($types);
        $output->types = form_dropdown('', ['' => 'Todos'] + $types, $typeId);
        return json_encode($output);
    }

    public function new(): false|string
    {
        $types = (new DocumentTypeModel)->orderBy('nome')->asArray()->findAll();
        $types = ['' => 'selecione...'] + array_column($types, 'nome', 'id');
        $committees = (new CommitteeTypeModel)->where('id_empresa', session('empresa'))
            ->orderBy('nome')->asArray()->findAll();
        $committees = ['' => 'selecione...'] + array_column($committees, 'nome', 'id');
        $units = (new CompanyUnitModel)->where('id_empresa', session('empresa'))
            ->orderBy('nome')->asArray()->findAll();
        $units = ['' => 'selecione...'] + array_column($units, 'nome', 'id');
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
        $types = (new DocumentTypeModel)->orderBy('nome')->asArray()->findAll();
        $types = ['' => 'selecione...'] + array_column($types, 'nome', 'id');
        $committees = (new CommitteeTypeModel)->where('id_empresa', session('empresa'))
            ->orderBy('nome')->asArray()->findAll();
        $committees = array_column($committees, 'nome', 'id');
        $units = (new CompanyUnitModel)->where('id_empresa', session('empresa'))
            ->orderBy('nome')->asArray()->findAll();
        $units = array_column($units, 'nome', 'id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $units ? $data->id_unidade : null)
            ->orderBy('nome')->asArray()->findAll();
        $departments = array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $departments ? $data->id_departamento : null)
            ->orderBy('nome')->asArray()->findAll();
        $areas = array_column($areas, 'nome', 'id');
        $data->types = form_dropdown('', $types, $data->id_tipo);
        $data->committees = form_dropdown('', ['' => 'selecione...'] + $committees, $data->id_comite);
        $data->units = form_dropdown('', ['' => 'selecione...'] + $units, $data->id_unidade);
        $data->departments = form_dropdown('', ['' => 'selecione...'] + $departments, $data->id_departamento);
        $data->areas = form_dropdown('', ['' => 'selecione...'] + $areas, $data->id_area);
        return json_encode($data);
    }

    public function filterStructures(): false|string
    {
        $unitId = $this->request->getGet('unit_id');
        $departmentId = $this->request->getGet('department_id');
        $areaId = $this->request->getGet('area_id');
        $departments = (new CompanyDepartmentModel)
            ->where('id_unidade', $unitId ?? null)
            ->orderBy('nome')->asArray()->findAll();
        $departments = array_column($departments, 'nome', 'id');
        $areas = (new CompanyAreaModel)
            ->where('id_departamento', $departments ? $departmentId : null)
            ->orderBy('nome')->asArray()->findAll();
        $areas = array_column($areas, 'nome', 'id');
        $data = [
            'departments' => form_dropdown('', ['' => 'selecione...'] + $departments, $departmentId),
            'areas' => form_dropdown('', ['' => 'selecione...'] + $areas, $areaId),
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