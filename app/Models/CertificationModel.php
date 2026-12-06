<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificationModel extends Model
{
    protected $table         = 'tbl_certifications';
    protected $primaryKey    = 'pk_certification_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'location', 'institute', 'period'];
}
