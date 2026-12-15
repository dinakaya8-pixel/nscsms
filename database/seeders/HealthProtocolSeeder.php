<?php

namespace Database\Seeders;

use App\Models\HealthProtocol;
use Illuminate\Database\Seeder;

class HealthProtocolSeeder extends Seeder
{
    public function run(): void
    {
        if (HealthProtocol::query()->exists()) {
            return;
        }

        $protocols = [
            [
                'title' => 'Health Office Visit',
                'icon' => 'medical',
                'items' => [
                    'Visit the Safety and Health Office for a routine examination or consultation.',
                    'Check with the office about clinic availability and any visit arrangements.',
                ],
            ],
            [
                'title' => 'Minor Health Support',
                'icon' => 'shield',
                'items' => [
                    'Speak with the school health professional about minor treatment and health concerns.',
                    'Follow the guidance provided by the health professional.',
                ],
            ],
        ];

        foreach ($protocols as $protocolOrder => $protocolData) {
            $protocol = HealthProtocol::query()->create([
                'title' => $protocolData['title'],
                'icon' => $protocolData['icon'],
                'sort_order' => $protocolOrder,
            ]);

            foreach ($protocolData['items'] as $itemOrder => $detail) {
                $protocol->items()->create([
                    'detail' => $detail,
                    'sort_order' => $itemOrder,
                ]);
            }
        }
    }
}
