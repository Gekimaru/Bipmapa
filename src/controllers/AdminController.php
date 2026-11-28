<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;

final class AdminController extends AppController
{
    public function index(): void
    {
        // TODO (lab 9): require ADMIN role (401/403).
        $stats = (new SampleData())->adminStats();

        $this->render('admin', [
            'pageTitle' => 'Panel administratora',
            'active' => '/admin',
            'counts' => $stats['counts'],
            'events' => $stats['events'],
            'imports' => $stats['imports'],
            'geocodingQueue' => $stats['geocodingQueue'],
        ]);
    }
}
