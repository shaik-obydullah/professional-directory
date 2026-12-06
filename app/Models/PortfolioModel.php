<?php

namespace App\Models;

use CodeIgniter\Model;

class PortfolioModel extends Model
{
    protected $table         = 'tbl_portfolios';
    protected $primaryKey    = 'pk_portfolio_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['fk_user_id', 'name', 'link', 'description'];
}
