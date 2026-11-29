<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cities = $this->readData('cities');
        $points = $this->readData('vaccination-points');

        DB::transaction(function () use ($cities, $points): void {
            DB::table('cities')->upsert($cities, ['id'], ['id']);
            DB::table('vaccination_points')->upsert(
                $points,
                ['source_key'],
                ['source_key'],
            );

            foreach ($points as $point) {
                $record = DB::table('vaccination_points')->where('source_key', $point['source_key']);
                (clone $record)->whereNull('address')->update(['address' => $point['address']]);
                $record->whereNull('phone')->update([
                    'phone' => $point['phone'],
                    'phone_label' => $point['phone_label'],
                ]);
            }
        });
    }

    private function readData(string $dataset): array
    {
        return json_decode(
            file_get_contents(database_path("data/{$dataset}.json")),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }
}
