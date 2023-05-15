<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Entities\Library;
use App\Libraries\DataTables;
use App\Models\LibraryCategoryModel;
use App\Models\LibraryModel;
use App\Models\LibraryTypeModel;

class Libraries extends BaseController
{
    public function index() :string
    {
        return view('libraries');
    }

    public function list()
    {
        $sql = db_connect()
            ->table('biblioteca a')
            ->select('a.titulo, b.nome AS categoria, a.id', false)
            ->join('biblioteca_categorias b', 'b.id = a.id_categoria', 'left')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->titulo,
                $row->categoria,
                '<button class="btn btn-sm btn-primary" onclick="editLibrary(\'' . url_to('libraries.edit', (int)$row->id) . '\')" title="Editar biblioteca"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteLibraary(\'' . url_to('libraries.delete', (int)$row->id) . '\',\'' . $row->id . '\')" title="Excluir bibioteca"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return json_encode($output);
    }

    public function new()
    {
        $data = [
            'id_categoria' => form_dropdown('', self::getCategories(), ''),
            'id_tipo' => form_dropdown('', self::getTypes(), ''),
        ];
        return json_encode($data);
    }

    public function edit($id)
    {
        $data = (new LibraryModel)->find($id);
        $data->dropdowns = [
            'id_categoria' => form_dropdown('', self::getCategories(), $data->id_categoria),
            'id_tipo' => form_dropdown('', self::getTypes(), $data->id_tipo),
        ];
        return json_encode($data);
    }

    private static function getCategories(): array
    {
        $categories = (new LibraryCategoryModel)->orderBy('nome')->findAll();
        return ['' => 'selecione...'] + array_column($categories, 'nome', 'id');
    }

    private static function getTypes(): array
    {
        $types = (new LibraryTypeModel)->orderBy('nome')->findAll();
        return ['' => 'selecione...'] + array_column($types, 'nome', 'id');
    }
    
    public function create()
    {
        $data = new Library($this->request->getPost());
        $model = new LibraryModel;
        if (!$model->insert($data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Biblioteca cadastrada com sucesso'])->setStatusCode(201);
    }
    
    public function update($id)
    {
        $data = new Library($this->request->getRawInput());
        // print_r($data);exit;
        $model = new LibraryModel;
        if (!$model->update($id, $data)) {
            return $this->response->setJSON($model->errors())->setStatusCode(422);
        }
        return $this->response->setJSON(['message' => 'Biblioteca atualizada com sucesso']);
    }
    
    public function delete($id)
    {
        (new LibraryModel)->delete($id);
        return $this->response->setJSON(['message' => 'Biblioteca removida com sucesso']);
    }
}
