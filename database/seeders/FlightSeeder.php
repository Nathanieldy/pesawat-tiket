<?php

namespace Database\Seeders;

use App\Models\Flight;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $flights = [
            ['Jakarta (Soekarno-Hatta)', 'Bali (I Gusti Ngurah Rai)', 'Garuda Indonesia', 850000],
            ['Bandung (Husein Sastranegara)', 'Surabaya (Juanda)', 'Citilink', 650000],
            ['Yogyakarta (YIA)', 'Medan (Kualanamu)', 'Lion Air', 780000],
            ['Makassar (Sultan Hasanuddin)', 'Lombok (Zainuddin Abdul Madjid)', 'AirAsia', 720000],
            ['Semarang (Achmad Yani)', 'Pontianak (Supadio)', 'Batik Air', 690000],
            ['Balikpapan (Sultan Aji Muhammad Sulaiman)', 'Manado (Sam Ratulangi)', 'Sriwijaya Air', 810000],
            ['Padang (Minangkabau)', 'Palembang (Sultan Mahmud Badaruddin II)', 'Garuda Indonesia', 730000],
            ['Pekanbaru (Sultan Syarif Kasim II)', 'Batam (Hang Nadim)', 'Lion Air', 620000],
            ['Banjarmasin (Syamsudin Noor)', 'Tarakan (Juwata)', 'Citilink', 760000],
            ['Kupang (El Tari)', 'Ambon (Pattimura)', 'Wings Air', 700000],
            ['Jayapura (Sentani)', 'Manokwari (Rendani)', 'Trigana Air', 950000],
            ['Denpasar (I Gusti Ngurah Rai)', 'Labuan Bajo (Komodo)', 'Super Air Jet', 670000],
        ];

        foreach ($flights as [$from, $to, $airline, $price]) {
            Flight::create([
                'airline' => $airline,
                'departure_city' => $from,
                'arrival_city' => $to,
                'departure_time' => now()->addDays(rand(2, 10))->setTime(rand(6, 15), 0),
                'arrival_time' => now()->addDays(rand(2, 10))->setTime(rand(8, 18), 30),
                'price' => $price,
            ]);
        }
    }
}