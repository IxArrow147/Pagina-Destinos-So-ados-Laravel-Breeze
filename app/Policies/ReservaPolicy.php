<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;

class ReservaPolicy
{
    public function viewAny(User $user): bool { return $user->role === 'admin'; }
    public function view(User $user, Reserva $reserva): bool { return $user->role === 'admin'; }
    public function create(User $user): bool { return $user->role === 'admin'; }
    public function update(User $user, Reserva $reserva): bool { return $user->role === 'admin'; }
    public function delete(User $user, Reserva $reserva): bool { return $user->role === 'admin'; }
}