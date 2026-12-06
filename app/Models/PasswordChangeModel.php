<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordChangeModel extends Model
{
    protected $table         = 'tbl_password_change_requests';
    protected $primaryKey    = 'pk_request_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'property', 'temporary_password', 'status', 'created_at', 'modified_at',
    ];
}
