<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data);

        $content = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($content)) {
            die("La vista {$view} no existe.");
        }

        require __DIR__ . '/../Views/layouts/app.php';
    }
}