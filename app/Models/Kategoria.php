<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategoria extends Model
{
    protected $table = 'kategoriak';

    protected $fillable = ['izena'];

    /**
     * Kategoria honetako arraunlariak.
     *
     * @return HasMany<Arraunlaria, $this>
     */
    public function arraunlariak(): HasMany
    {
        return $this->hasMany(Arraunlaria::class);
    }
}
