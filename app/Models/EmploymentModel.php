<?php

namespace App\Models;

use CodeIgniter\Model;

class EmploymentModel extends Model
{
    protected $table         = 'tbl_employments';
    protected $primaryKey    = 'pk_employment_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'start_date', 'end_date', 'total_experience',
        'company_name', 'designation', 'responsibilities',
    ];
}
