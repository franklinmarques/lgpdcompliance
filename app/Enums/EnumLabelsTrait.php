<?php

namespace App\Enums;

trait EnumLabelsTrait
{
    public function label($gender = ''): string
    {
        return '';
    }

    public static function dropdown(bool $large = true): array
    {
        return self::labels([null => $large ? 'selecione...' : '...']);
    }

    public static function search(?string $gender = null): array
    {
        return self::labels([null => $gender == 'F' ? 'Todas' : 'Todos']);
    }

    public static function labels($gender = '', array $data = []): array
    {
        foreach (self::cases() as $enum) {
            $data[$enum->value] = $enum->label($gender) ?: $enum->value;
        }
        return $data;
    }
}
