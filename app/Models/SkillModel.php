<?php

namespace App\Models;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $table         = 'tbl_professional_skills';
    protected $primaryKey    = 'pk_skill_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'description'];
}
