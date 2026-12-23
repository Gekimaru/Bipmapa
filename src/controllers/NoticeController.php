<?php

declare(strict_types=1);

namespace App\Controller;

use App\Data\SampleData;
use App\Http\BadRequestException;
use App\Http\NotFoundException;

final class NoticeController extends AppController
{
    private const PER_PAGE = 4;
    private const MAX_QUERY_LENGTH = 100;

    /** GET /notices?q=&type=&page= */
    public function index(): void
    {
        $query = $this->readQuery();
        $page = $this->readPage();

        $type = $this->readType();
        $notices = (new SampleData())->notices();
        $counts = [
            'all' => count($notices),
            'announcements' => count(array_filter($notices, static fn (array $n): bool => $n['status'] === 'active')),
            'results' => count(array_filter($notices, static fn (array $n): bool => $n['status'] === 'result')),
        ];
        if ($type !== 'all') {
            $wanted = $type === 'results' ? 'result' : 'active';
            $notices = array_values(array_filter($notices, static fn (array $n): bool => $n['status'] === $wanted));
        }
        if ($query !== '') {
            $notices = array_values(array_filter(
                $notices,
                static fn (array $n): bool => mb_stripos($n['title'] . ' ' . $n['authorityName'], $query) !== false,
            ));
        }

        $total = count($notices);
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));
        if ($page > $lastPage) {
            throw new NotFoundException('Nie ma takiej strony wyników.');
        }

        $this->render('notices', [
            'pageTitle' => 'Lista przetargów',
            'active' => '/notices',
            'notices' => array_slice($notices, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            'query' => $query,
            'page' => $page,
            'lastPage' => $lastPage,
            'total' => $total,
            'type' => $type,
            'counts' => $counts,
        ]);
    }

    public function show(int $id): void
    {
        $data = new SampleData();
        $notice = $data->notice($id);
        if ($notice === null) {
            throw new NotFoundException('Nie znaleziono ogłoszenia.');
        }

        $this->render('notice', [
            'pageTitle' => $notice['title'],
            'active' => '/notices',
            'notice' => $notice,
            'authority' => $data->authority($notice['authorityId']),
        ]);
    }

    private function readQuery(): string
    {
        $raw = $this->request->query('q', '');
        if (!is_string($raw)) {
            throw new BadRequestException('Parametr q musi być tekstem.');
        }
        $query = trim($raw);
        if (mb_strlen($query) > self::MAX_QUERY_LENGTH) {
            throw new BadRequestException('Parametr q może mieć maksymalnie ' . self::MAX_QUERY_LENGTH . ' znaków.');
        }
        return $query;
    }

    private function readType(): string
    {
        $type = $this->request->query('type', 'all');
        if (!is_string($type) || !in_array($type, ['all', 'announcements', 'results'], true)) {
            throw new BadRequestException('Parametr type musi mieć wartość all, announcements lub results.');
        }
        return $type;
    }

        private function readPage(): int
        {
        $raw = $this->request->query('page', '1');
        if (!is_string($raw) || !ctype_digit($raw) || strlen($raw) > 6 || (int) $raw < 1) {
            throw new BadRequestException('Parametr page musi być dodatnią liczbą całkowitą.');
        }
        return (int) $raw;
    }
}
