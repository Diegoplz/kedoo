<?php
declare(strict_types=1);
namespace App\Core;

class Router{
    private array $routes=[];

    public function get(string $uri, string $action): void{
        $this-> routes['GET'][$uri]= $action;
    }

    public function post(string $uri, string $action): void{
        $this -> routes['POST'][$uri]= $action;
    }

    public function getRoutes(): array{
        return $this -> routes;
    }
}