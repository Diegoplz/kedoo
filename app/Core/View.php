<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data);

        $file = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($file)) {
            die("La vista {$view} no existe.");
        }

        require $file;
    }
}