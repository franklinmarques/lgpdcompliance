<?php

namespace Config;

use App\Filters\AdministradorFilter;
use App\Filters\AuthFIlter;
use App\Filters\CandidatoExternoFilter;
use App\Filters\CandidatoFilter;
use App\Filters\ClienteFilter;
use App\Filters\EmpresaFilter;
use App\Filters\FuncionarioFilter;
use App\Filters\LevelAccessFilter;
use App\Filters\ModuleAccessFilter;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'          => AuthFIlter::class,
        'administrador' => [AuthFIlter::class, AdministradorFilter::class],
        'empresa'       => [AuthFIlter::class, EmpresaFilter::class],
        'funcionario'   => [AuthFIlter::class, FuncionarioFilter::class],
        'cliente'       => [AuthFIlter::class, ClienteFilter::class],
        'candidato'     => [AuthFIlter::class, CandidatoFilter::class],
        'candidato_externo'=> [AuthFIlter::class, CandidatoExternoFilter::class],
        'level'         => LevelAccessFilter::class,
        'module'        => ModuleAccessFilter::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don’t expect could bypass the filter.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [];
}
