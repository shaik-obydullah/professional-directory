<?php

namespace App\Models;

use CodeIgniter\Model;

class HonorModel extends Model
{
    protected $table         = 'tbl_honors_and_awards';
    protected $primaryKey    = 'pk_award_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'date'];
}
