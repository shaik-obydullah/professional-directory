<?php

namespace App\Models;

use CodeIgniter\Model;

class HobbyModel extends Model
{
    protected $table         = 'tbl_hobbies_and_interests';
    protected $primaryKey    = 'pk_interest_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'description'];
}
