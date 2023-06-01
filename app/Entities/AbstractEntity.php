<?php

namespace App\Entities;

use App\Entities\Casts\StringJsonCast;
use CodeIgniter\Entity\Cast\ArrayCast;
use CodeIgniter\Entity\Cast\BooleanCast;
use CodeIgniter\Entity\Cast\CastInterface;
use CodeIgniter\Entity\Cast\CSVCast;
use CodeIgniter\Entity\Cast\DatetimeCast;
use CodeIgniter\Entity\Cast\FloatCast;
use CodeIgniter\Entity\Cast\IntBoolCast;
use CodeIgniter\Entity\Cast\IntegerCast;
use CodeIgniter\Entity\Cast\JsonCast;
use CodeIgniter\Entity\Cast\ObjectCast;
use CodeIgniter\Entity\Cast\StringCast;
use CodeIgniter\Entity\Cast\TimestampCast;
use CodeIgniter\Entity\Cast\URICast;
use CodeIgniter\Entity\Entity;
use CodeIgniter\Entity\Exceptions\CastException;

abstract class AbstractEntity extends Entity
{
    /**
     * Default convert handlers
     *
     * @var array<string, string>
     */
    private array $defaultCastHandlers = [
        'array' => ArrayCast::class,
        'bool' => BooleanCast::class,
        'boolean' => BooleanCast::class,
        'csv' => CSVCast::class,
        'datetime' => DatetimeCast::class,
        'double' => FloatCast::class,
        'float' => FloatCast::class,
        'int' => IntegerCast::class,
        'integer' => IntegerCast::class,
        'int-bool' => IntBoolCast::class,
        'json' => JsonCast::class,
        'object' => ObjectCast::class,
        'string' => StringCast::class,
        'timestamp' => TimestampCast::class,
        'uri' => URICast::class,
        'string-json' => StringJsonCast::class,
    ];

    protected function castAs($value, string $attribute, string $method = 'get')
    {
        if (empty($this->casts[$attribute])) {
            return $value;
        }

        $type = $this->casts[$attribute];

        $isNullable = false;

        if (str_starts_with($type, '?')) {
            $isNullable = true;
            if ($this->isNullableTrimmedEmptyString($value)) {
                return null;
            }
            $type = substr($type, 1);
        }

        // In order not to create a separate handler for the
        // json-array type, we transform the required one.
        $type = $type === 'json-array' ? 'json[array]' : $type;

        if (!in_array($method, ['get', 'set'], true)) {
            throw CastException::forInvalidMethod($method);
        }

        $params = [];

        // Attempt to retrieve additional parameters if specified
        // type[param, param2,param3]
        if (preg_match('/^(.+)\[(.+)\]$/', $type, $matches)) {
            $type = $matches[1];
            $params = array_map('trim', explode(',', $matches[2]));
        }

        if ($isNullable) {
            $params[] = 'nullable';
        }

        $type = trim($type, '[]');

        $handlers = array_merge($this->defaultCastHandlers, $this->castHandlers);

        if (empty($handlers[$type])) {
            return $value;
        }

        if (!is_subclass_of($handlers[$type], CastInterface::class)) {
            throw CastException::forInvalidInterface($handlers[$type]);
        }

        return $handlers[$type]::$method($value, $params);
    }

    private function isNullableTrimmedEmptyString($value): bool
    {
        return is_scalar($value) and trim($value) === '';
    }
}
