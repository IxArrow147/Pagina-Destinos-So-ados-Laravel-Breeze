<?php

namespace App\Policies;

use App\Models\Destino;
use App\Models\User;

class DestinoPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Destino $destino): bool { return true; }
    public function create(User $user): bool { return $user->role === 'admin'; }
    public function update(User $user, Destino $destino): bool { return $user->role === 'admin'; }
    public function delete(User $user, Destino $destino): bool { return $user->role === 'admin'; }
}