<?php

namespace App\Models;

use CodeIgniter\Database\Exceptions\DataException;
use CodeIgniter\Model;

class AbstractModel extends Model
{
    /**
     * Generate ordered options for dropdown
     * @param string $text
     * @param string|null $empty
     * @param string|null $key
     * @return array
     */
    public function findOptions(string $text, ?string $empty = null, ?string $key = null): array
    {
        if (str_contains($text, ',')) {
            throw DataException::forFindColumnHaveMultipleColumns();
        }
        $resultSet = $this
            ->select($text)
            ->select($key = $key ?? $this->primaryKey)
            ->orderBy($text)
            ->doFindAll();
        return array_filter(['' => $empty] + array_column($resultSet, $text, $key));
    }
}
