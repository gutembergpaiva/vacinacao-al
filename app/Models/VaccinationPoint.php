<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaccinationPoint extends Model
{
    public $timestamps = false;

    protected $hidden = ['source_key'];

    protected $attributes = ['address' => null, 'phone' => null, 'phone_label' => null, 'source_url' => null, 'vaccines' => null];

    protected $fillable = ['name', 'address', 'city_id', 'vaccines', 'phone', 'phone_label'];

    protected function vaccines(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): array => $value === null ? [] : json_decode($value, true, flags: JSON_THROW_ON_ERROR),
            set: fn (array $value): string => json_encode($value, JSON_THROW_ON_ERROR),
        );
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
