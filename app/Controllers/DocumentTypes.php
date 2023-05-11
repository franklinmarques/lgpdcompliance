<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Entities\DocumentType;
use App\Enums\DocumentTypeCategoryEnum;
use App\Libraries\DataTables;
use App\Models\DocumentTypeModel;

class DocumentTypes extends BaseController
{
    public function index() :string
    {
        $data = ['categories' => DocumentTypeCategoryEnum::labels()];
        return view('document_types', $data);
    }

    public function list()
    {
        $sql = (new DocumentTypeModel)
            ->builder()
            ->select('categoria, descricao, id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                DocumentTypeCategoryEnum::tryFrom($row->categoria)?->value,
                $row->descricao,
                '<button class="btn btn-sm btn-primary" onclick="editDocumentType(\'' . url_to('document_types.edit', (int)$row->id) . '\')" title="Editar tipo de documento"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDocumentType(\'' . url_to('document_types.delete', (int)$row->id) . '\',\'' . $row->id . '\')" title="Excluir tipo de documento"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function edit($id)
    {
        $data = (new DocumentTypeModel)->find($id);
        return json_encode($data);
    }
    
    public function create()
    {
        $data = new DocumentType($this->request->getRawInput());
        $model = new DocumentTypeModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Tipo de documento cadastrado com sucesso'])->setStatusCode(201);
    }
    
    public function update($id)
    {
        $data = new DocumentType($this->request->getRawInput());
        $model = new DocumentTypeModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Tipo de documento atualizado com sucesso']);
    }
    
    public function delete($id)
    {
        (new DocumentTypeModel)->delete($id);
        return $this->response->setJSON(['message' => 'Tipo de documento removido com sucesso']);
    }
}
