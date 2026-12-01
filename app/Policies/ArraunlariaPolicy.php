<?php

namespace App\Policies;

use App\Models\Arraunlaria;
use App\Models\User;

class ArraunlariaPolicy
{
    /**
     * Arraunlari berriak administratzaileak bakarrik sor ditzake.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Arraunlariak administratzaileak bakarrik edita ditzake.
     */
    public function update(User $user, Arraunlaria $arraunlaria): bool
    {
        return $user->isAdmin();
    }

    /**
     * Arraunlariak administratzaileak bakarrik ezaba ditzake.
     */
    public function delete(User $user, Arraunlaria $arraunlaria): bool
    {
        return $user->isAdmin();
    }
}
