<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kluba extends Model
{
    protected $table = 'klubak';

    protected $fillable = ['izena', 'herria'];

    /**
     * Klub honetako arraunlariak.
     *
     * @return HasMany<Arraunlaria, $this>
     */
    public function arraunlariak(): HasMany
    {
        return $this->hasMany(Arraunlaria::class);
    }
}
