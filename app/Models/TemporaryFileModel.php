<?php

namespace App\Models;

use App\Entities\TemporaryFile;
use CodeIgniter\Model;
use JetBrains\PhpStorm\ArrayShape;

class TemporaryFileModel extends Model
{
    protected $table = 'arquivos_temp';
    protected $returnType = TemporaryFile::class;
    protected $beforeDelete = ['unlink'];

    public function unlink(#[ArrayShape(['id' => 'int', 'purge' => 'bool'])] array $data = []): array
    {
        if ($arquivoTemp = $this->find($data['id'])) {
            unlink($arquivoTemp->arquivo);
        }
        return $data;
    }
}
