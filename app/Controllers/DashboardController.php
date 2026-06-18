<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Incident;

final class DashboardController
{
    public function index(): void
    {
        view('dashboard/index', [
            'title' => 'Panel',
            'stats' => Incident::stats(),
            'recentIncidents' => Incident::recent(),
        ]);
    }
}
