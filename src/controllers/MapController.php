<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;

final class MapController extends AppController
{
    public function index(): void
    {
        $data = new SampleData();

        $this->render('map', [
            'pageTitle' => 'Mapa zamówień publicznych',
            'active' => '/',
            'authorities' => $data->authorities(),
            'cpvList' => $data->cpvList(),
            'voivodeships' => $data->voivodeships(),
        ]);
    }
}
