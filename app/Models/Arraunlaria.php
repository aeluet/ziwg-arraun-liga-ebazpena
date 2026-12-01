<?php

namespace App\Models;

use App\Enums\Aldea;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Arraunlaria extends Model
{
    protected $table = 'arraunlariak';

    protected $fillable = [
        'izena',
        'abizenak',
        'lizentzia',
        'jaiotze_data',
        'pisua',
        'aldea',
        'aktibo',
        'argazkia',
        'kategoria_id',
        'kluba_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jaiotze_data' => 'date',
            'pisua' => 'decimal:2',
            'aldea' => Aldea::class,
            'aktibo' => 'boolean',
        ];
    }

    /**
     * Arraunlariaren kategoria.
     *
     * @return BelongsTo<Kategoria, $this>
     */
    public function kategoria(): BelongsTo
    {
        return $this->belongsTo(Kategoria::class);
    }

    /**
     * Arraunlariaren kluba (null bada, librea da).
     *
     * @return BelongsTo<Kluba, $this>
     */
    public function kluba(): BelongsTo
    {
        return $this->belongsTo(Kluba::class);
    }
}
