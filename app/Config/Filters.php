<?php namespace Config;
use App\Filters\AuthFilter;
use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig {
    public array $aliases = [
        'csrf'     => \CodeIgniter\Filters\CSRF::class,
        'toolbar'  => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot' => \CodeIgniter\Filters\Honeypot::class,
        'auth'     => AuthFilter::class,
    ];
    public array $globals = [
        'before' => ['csrf' => ['except' => ['locate/submit']]],
        'after'  => [],
    ];
    public array $methods = [];
    public array $filters = [];
}
