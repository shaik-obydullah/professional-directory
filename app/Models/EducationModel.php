<?php

namespace App\Models;

use CodeIgniter\Model;

class EducationModel extends Model
{
    protected $table         = 'tbl_educations';
    protected $primaryKey    = 'pk_education_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'certification_name', 'result', 'year', 'institute_name',
        'major', 'duration', 'achievement_name',
    ];
}
