<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;
use App\Http\NotFoundException;

final class AuthorityController extends AppController
{
    public function show(int $id): void
    {
        $data = new SampleData();
        $authority = $data->authority($id);
        if ($authority === null) {
            throw new NotFoundException('Nie znaleziono zamawiającego.');
        }

        $this->render('authority', [
            'pageTitle' => $authority['name'],
            'active' => '/notices',
            'authority' => $authority,
            'notices' => $data->noticesOf($id),
            'cpvShare' => $data->cpvShare(),
        ]);
    }
}
