<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Recaptcha extends BaseConfig
{
    public string $siteKey   = '';
    public string $secretKey = '';
    public bool $enabled     = true;
}
