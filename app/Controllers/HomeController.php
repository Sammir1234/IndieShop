<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Game;

final class HomeController
{
    public function index(): void
    {
        $games = (new Game())->latest();
        render_view('home/index', ['games' => $games]);
    }
}
