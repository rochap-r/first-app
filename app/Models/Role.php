<?php

namespace App\Models;

use App\Models\User;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'guard_name',
    ];

    public function relUsers()
    {
        return $this->belongsToMany(User::class);
    }
}
