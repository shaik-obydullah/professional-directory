<?php

namespace App\Models;

use CodeIgniter\Model;

class ResumeModel extends Model
{
    protected $table         = 'tbl_resumes';
    protected $primaryKey    = 'pk_resume_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['name'];
}
