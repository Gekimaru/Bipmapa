<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;

final class PageController extends AppController
{
    public function about(): void
    {
        $this->render('about', [
            'sync' => (new SampleData())->syncStatus(),
            'pageTitle' => 'O projekcie',
            'active' => '/about',
            'sources' => [
                'Biuletyn Zamówień Publicznych (e-Zamówienia) - ogłoszenia',
                'OpenStreetMap - kafelki mapy i geokodowanie (Nominatim)',
            ],
        ]);
    }
}
