<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    
    // Field yang boleh diisi (sudah ditambahkan kolom profil baru)
    protected $allowedFields    = [
        'username', 
        'password', 
        'role',
        'nama',
        'email',
        'no_hp',
        'foto_profile'
    ];
}