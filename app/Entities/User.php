<?php

namespace App\Entities;

use CodeIgniter\Shield\Entities\User as ShieldUser;

class User extends ShieldUser
{
    protected $attributes = [
        'email'     => null,
        'username'  => null,
        'active'    => null,
        // add other fields if needed
    ];

    protected $datamap = [
        'email'    => 'email',
        'username' => 'username',
        'active'   => 'active',
    ];

    // Optional if you want to define getters manually:
    public function getEmail(): string
    {
        return $this->attributes['email'];
    }
}
