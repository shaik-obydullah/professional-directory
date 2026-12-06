<?php

namespace App\Models;

use CodeIgniter\Model;

class MembershipModel extends Model
{
    protected $table         = 'tbl_memberships';
    protected $primaryKey    = 'pk_membership_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'institute', 'expiry_date'];
}
