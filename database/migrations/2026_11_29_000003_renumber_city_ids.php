<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->renumber($this->legacyIds());
    }

    public function down(): void
    {
        $this->renumber(array_flip($this->legacyIds()));
    }

    private function legacyIds(): array
    {
        return json_decode(
            file_get_contents(database_path('data/legacy-city-ids.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    private function renumber(array $ids): void
    {
        DB::transaction(function () use ($ids): void {
            $cities = DB::table('cities')->orderBy('id')->get();
            $nextId = max($ids) + 1;
            // Temporary rows keep the foreign key valid even when IDs overlap.
            $temporaryId = max($cities->max('id') ?? 0, $nextId + $cities->count()) + 1;
            $moves = [];

            foreach ($cities as $city) {
                $targetId = $ids[$city->id] ?? $nextId++;
                $this->moveCity($city->id, $temporaryId);
                $moves[$temporaryId] = $targetId;
                $temporaryId++;
            }

            foreach ($moves as $temporary => $target) {
                $this->moveCity($temporary, $target);
            }
        });
    }

    private function moveCity(int $from, int $to): void
    {
        $city = (array) DB::table('cities')->where('id', $from)->first();
        $city['id'] = $to;
        DB::table('cities')->insert($city);
        DB::table('vaccination_points')->where('city_id', $from)->update(['city_id' => $to]);
        DB::table('cities')->where('id', $from)->delete();
    }
};
