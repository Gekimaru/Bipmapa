<?php

declare(strict_types=1);

namespace App\Data;

/**
 * TEMPORARY in-memory data (labs 2-6). Replaced by repositories + PostgreSQL in labs 7-8.
 * Controllers are the only callers; views never touch this class.
 */
final class SampleData
{
    /** @return array<string,string> slug => label */
    public function voivodeships(): array
    {
        return [
            'dolnoslaskie' => 'Dolnośląskie', 'kujawsko-pomorskie' => 'Kujawsko-Pomorskie',
            'lubelskie' => 'Lubelskie', 'lubuskie' => 'Lubuskie', 'lodzkie' => 'Łódzkie',
            'malopolskie' => 'Małopolskie', 'mazowieckie' => 'Mazowieckie', 'opolskie' => 'Opolskie',
            'podkarpackie' => 'Podkarpackie', 'podlaskie' => 'Podlaskie', 'pomorskie' => 'Pomorskie',
            'slaskie' => 'Śląskie', 'swietokrzyskie' => 'Świętokrzyskie',
            'warminsko-mazurskie' => 'Warmińsko-Mazurskie', 'wielkopolskie' => 'Wielkopolskie',
            'zachodniopomorskie' => 'Zachodniopomorskie',
        ];
    }

    /** @return list<array{id:int,code:string,name:string}> */
    public function cpvList(): array
    {
        return [
            ['id' => 1, 'code' => '45000000-7', 'name' => 'Roboty budowlane'],
            ['id' => 2, 'code' => '72000000-5', 'name' => 'Usługi informatyczne'],
            ['id' => 3, 'code' => '33000000-0', 'name' => 'Sprzęt medyczny'],
            ['id' => 4, 'code' => '34000000-7', 'name' => 'Sprzęt transportowy'],
            ['id' => 5, 'code' => '90000000-7', 'name' => 'Usługi komunalne i środowiskowe'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public function authorities(): array
    {
        return [
            ['id' => 1, 'nip' => '675-000-12-34', 'regon' => '351554553', 'address' => 'pl. Wszystkich Świętych 3-4, 31-004 Kraków', 'powiat' => 'm. Kraków', 'orgType' => 'Samorząd terytorialny', 'description' => 'Gmina miejska realizująca zadania własne z zakresu infrastruktury, transportu i oświaty.', 'total' => 142, 'active' => 37, 'resolved' => 105, 'budget' => '128,4 mln', 'name' => 'Gmina Miejska Kraków', 'city' => 'Kraków', 'voivodeship' => 'Małopolskie',
                'type' => 'Gmina', 'lat' => 50.0614, 'lng' => 19.9366, 'precision' => 'dokładna',
                'website' => 'https://www.bip.krakow.pl', 'followers' => 128],
            ['id' => 2, 'nip' => '525-001-12-66', 'regon' => '000001258', 'address' => 'Krakowskie Przedmieście 26/28, 00-927 Warszawa', 'powiat' => 'm. st. Warszawa', 'orgType' => 'Uczelnia publiczna', 'description' => 'Największa uczelnia w Polsce, zamawia głównie usługi IT, dostawy i roboty remontowe.', 'total' => 68, 'active' => 12, 'resolved' => 56, 'budget' => '41,2 mln', 'name' => 'Uniwersytet Warszawski', 'city' => 'Warszawa', 'voivodeship' => 'Mazowieckie',
                'type' => 'Uczelnia', 'lat' => 52.2400, 'lng' => 21.0170, 'precision' => 'dokładna',
                'website' => 'https://www.uw.edu.pl', 'followers' => 54],
            ['id' => 3, 'nip' => '583-000-45-10', 'regon' => '000288100', 'address' => 'ul. Smoluchowskiego 17, 80-214 Gdańsk', 'powiat' => 'm. Gdańsk', 'orgType' => 'Jednostka ochrony zdrowia', 'description' => 'Szpital wojewódzki; zamówienia na sprzęt medyczny i materiały opatrunkowe.', 'total' => 54, 'active' => 9, 'resolved' => 45, 'budget' => '22,8 mln', 'name' => 'Szpital Wojewódzki w Gdańsku', 'city' => 'Gdańsk', 'voivodeship' => 'Pomorskie',
                'type' => 'Szpital', 'lat' => 54.3520, 'lng' => 18.6466, 'precision' => 'przybliżona',
                'website' => 'https://www.example.org/szpital', 'followers' => 17],
            ['id' => 4, 'nip' => '896-000-19-65', 'regon' => '023073413', 'address' => 'pl. Nowy Targ 1-8, 50-141 Wrocław', 'powiat' => 'm. Wrocław', 'orgType' => 'Samorząd terytorialny', 'description' => 'Urząd miasta; roboty budowlane, odbiór odpadów i usługi komunalne.', 'total' => 89, 'active' => 21, 'resolved' => 68, 'budget' => '76,0 mln', 'name' => 'Urząd Miasta Wrocławia', 'city' => 'Wrocław', 'voivodeship' => 'Dolnośląskie',
                'type' => 'Gmina', 'lat' => 51.1079, 'lng' => 17.0385, 'precision' => 'dokładna',
                'website' => 'https://www.bip.um.wroc.pl', 'followers' => 96],
        ];
    }

    /** @return array<string,mixed>|null */
    public function authority(int $id): ?array
    {
        foreach ($this->authorities() as $authority) {
            if ($authority['id'] === $id) {
                return $authority;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> */
    public function notices(): array
    {
        $rows = [
            [1, 1, 'Remont ulicy Długiej wraz z infrastrukturą', 'Ogłoszenie o zamówieniu', 'Roboty budowlane', '2026-11-20', '2026-12-18', 'Roboty budowlane'],
            [2, 1, 'Dostawa autobusów elektrycznych', 'Ogłoszenie o zamówieniu', 'Sprzęt transportowy', '2026-11-18', '2026-12-30', 'Dostawy'],
            [3, 2, 'Rozbudowa systemu rekrutacyjnego uczelni', 'Ogłoszenie o zamówieniu', 'Usługi informatyczne', '2026-11-15', '2026-12-10', 'Usługi'],
            [4, 2, 'Modernizacja sieci kampusowej', 'Wynik postępowania', 'Usługi informatyczne', '2026-11-02', '', 'Usługi'],
            [5, 3, 'Zakup aparatu USG dla oddziału kardiologii', 'Ogłoszenie o zamówieniu', 'Sprzęt medyczny', '2026-11-22', '2026-12-05', 'Dostawy'],
            [6, 3, 'Dostawa materiałów opatrunkowych', 'Wynik postępowania', 'Sprzęt medyczny', '2026-10-29', '', 'Dostawy'],
            [7, 4, 'Odbiór odpadów komunalnych w 2027 roku', 'Ogłoszenie o zamówieniu', 'Usługi komunalne i środowiskowe', '2026-11-24', '2027-01-08', 'Usługi'],
            [8, 4, 'Budowa żłobka przy ul. Słonecznej', 'Ogłoszenie o zamówieniu', 'Roboty budowlane', '2026-11-12', '2026-12-22', 'Roboty budowlane'],
        ];

        $values = [1 => 18450000, 2 => 42800000, 3 => 2130000, 4 => 890000, 5 => 350000, 6 => 120000, 7 => 14200000, 8 => 12350000];
        $notices = [];
        foreach ($rows as [$id, $authorityId, $title, $type, $cpv, $published, $deadline, $orderType]) {
            $authority = $this->authority($authorityId);
            $notices[] = [
                'id' => $id,
                'authorityId' => $authorityId,
                'authorityName' => $authority['name'] ?? '',
                'city' => $authority['city'] ?? '',
                'title' => $title,
                'type' => $type,
                'cpv' => $cpv,
                'orderType' => $orderType,
                'publishedAt' => $published,
                'deadline' => $deadline,
                'bzpNumber' => sprintf('2026/BZP 00%06d/01', 100000 + $id),
                'value' => $values[$id] ?? 0,
                'status' => $type === 'Wynik postępowania' ? 'result' : 'active',
                'description' => 'Przykładowy opis ogłoszenia nr ' . $id . '. Pełna treść zostanie pobrana z BZP.',
            ];
        }
        return $notices;
    }

    /** @return array<string,mixed>|null */
    public function notice(int $id): ?array
    {
        foreach ($this->notices() as $notice) {
            if ($notice['id'] === $id) {
                return $notice;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> */
    public function noticesOf(int $authorityId): array
    {
        return array_values(array_filter(
            $this->notices(),
            static fn (array $n): bool => $n['authorityId'] === $authorityId,
        ));
    }

    /** @return list<array<string,mixed>> */
    public function savedViews(): array
    {
        return [
            ['name' => 'Drogi - Małopolska', 'saved' => '2026-11-14', 'voivodeship' => 'Małopolskie', 'cpv' => '45233120-6 (Roboty drogowe)', 'offers' => 18],
            ['name' => 'Informatyka i oprogramowanie', 'saved' => '2026-11-10', 'voivodeship' => 'Mazowieckie', 'cpv' => '72000000-5 (Usługi IT)', 'offers' => 42],
            ['name' => 'Ochrona zdrowia i szpitale', 'saved' => '2026-11-03', 'voivodeship' => 'Pomorskie', 'cpv' => '33100000-0 (Urządzenia medyczne)', 'offers' => 11],
        ];
    }

    /** @return array<string,mixed> */
    public function currentUser(): array
    {
        return ['name' => 'Jan Kowalski', 'email' => 'jan.kowalski@example.com', 'role' => 'Zarejestrowany użytkownik',
            'viewsUsed' => 3, 'viewsLimit' => 10, 'followedUsed' => 2, 'followedLimit' => 50];
    }

    /** @return list<array{label:string,percent:int}> */
    public function cpvShare(): array
    {
        return [
            ['label' => 'Roboty budowlane', 'percent' => 62],
            ['label' => 'Usługi techniczne', 'percent' => 24],
            ['label' => 'Dostawy wyposażenia', 'percent' => 14],
        ];
    }

    /** @return array<string,mixed> */
    public function syncStatus(): array
    {
        return ['updatedAt' => '2026-11-26 03:45', 'notices' => 489120, 'authorities' => 14830];
    }

    /** @return array<string,mixed> */
    public function adminStats(): array
    {
        return [
            'imports' => [
                ['date' => '2026-11-26 03:00', 'fetched' => 412, 'added' => 37, 'status' => 'OK'],
                ['date' => '2026-11-25 03:00', 'fetched' => 398, 'added' => 29, 'status' => 'OK'],
                ['date' => '2026-11-24 03:00', 'fetched' => 0, 'added' => 0, 'status' => 'Błąd'],
            ],
            'geocodingQueue' => [
                ['authority' => 'Szpital Wojewódzki w Gdańsku', 'reason' => 'Lokalizacja przybliżona'],
                ['authority' => 'Gmina Przykładowo', 'reason' => 'Zgłoszenie użytkownika'],
            ],
            'counts' => ['today' => 1428, 'authorities' => 18940, 'toGeocode' => 34, 'approx' => 412, 'reports' => 2],
            'events' => [
                ['time' => '03:28:12', 'job' => 'ImportBZPJob', 'level' => 'Sukces', 'text' => 'Zakończono parsowanie 1 428 ogłoszeń.'],
                ['time' => '03:15:00', 'job' => 'GeocodingCron', 'level' => 'Info', 'text' => 'Zgeokodowano 120 nowych podmiotów (94 dokładne, 26 przybliżone).'],
            ],
        ];
    }
}
