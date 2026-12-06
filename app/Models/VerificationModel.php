<?php

namespace App\Models;

use CodeIgniter\Model;

class VerificationModel extends Model
{
    protected $table         = 'tbl_verifications';
    protected $primaryKey    = 'pk_verification_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'fk_user_id', 'verification_property', 'pin_code', 'status', 'created_at', 'modified_at',
    ];
}
