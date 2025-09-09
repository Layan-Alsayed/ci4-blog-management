<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Shield\Entities\User;

class UserModel extends Model
{
  protected $returnType = \App\Entities\User::class;


    protected $table            = 'users';
    protected $primaryKey       = 'id';

    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'username',
        'email',
        'status',
        'status_message',
        'active',
        'last_active',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}
