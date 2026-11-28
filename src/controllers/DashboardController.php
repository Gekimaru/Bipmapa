<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;

final class DashboardController extends AppController
{
    public function index(): void
    {
        $data = new SampleData();

        // TODO (lab 9): only for the logged-in user; sample = first two authorities.
        $this->render('saved', [
            'pageTitle' => 'Zapisane',
            'active' => '/saved',
            'followed' => array_slice($data->authorities(), 0, 3),
            'savedViews' => $data->savedViews(),
            'user' => $data->currentUser(),
        ]);
    }
}
