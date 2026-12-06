<?php

namespace App\Models;

use CodeIgniter\Model;

class ReferenceModel extends Model
{
    protected $table         = 'tbl_references';
    protected $primaryKey    = 'pk_reference_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'name', 'organization', 'designation', 'mobile_office',
        'mobile_home', 'email', 'address', 'relation',
    ];
}
