<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgressModel extends Model
{
    protected $table         = 'tbl_user_progresses';
    protected $primaryKey    = 'pk_progress_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'account_setting', 'basic_info', 'summary', 'portfolio',
        'education', 'employment_history', 'specialization', 'language',
        'hobbies_and_interest', 'reference',
    ];
}
