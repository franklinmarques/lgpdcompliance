<?php

namespace App\Enums;

enum UserSplashScreenTypeEnum: int
{
    use EnumLabelsTrait;

    case IMAGEM_PADRAO = 1;
    case IMAGEM_PERSONALIZADA = 3;
    case VIDEO_PADRAO = 2;
    case VIDEO_PERSONALIZADO = 4;

    public function label(): string
    {
        return match ($this) {
            self::IMAGEM_PADRAO => 'Imagem padrão',
            self::IMAGEM_PERSONALIZADA => 'Imagem personalizada',
            self::VIDEO_PADRAO => 'Vídeo padrão',
            self::VIDEO_PERSONALIZADO => 'Vídeo personalizado',
        };
    }
}
