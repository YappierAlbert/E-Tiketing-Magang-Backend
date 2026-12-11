<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        return view(
            'users.edit',
            compact(
                'user',
                'roles'
            )
        );
    }
}
