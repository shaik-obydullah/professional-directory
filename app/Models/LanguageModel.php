<?php

namespace App\Models;

use CodeIgniter\Model;

class LanguageModel extends Model
{
    protected $table         = 'tbl_languages';
    protected $primaryKey    = 'pk_language_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'reading', 'writhing', 'speaking'];
}
