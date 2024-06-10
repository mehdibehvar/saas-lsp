<?php
namespace App\Core\User\Services\Auth\Types;

class OTPSetting
{
    public bool $enable;
    public int $codeLen;

    public function __construct(bool $enable, int $codeLen)
    {
        $this->enable  = $enable;
        $this->codeLen = $codeLen;
    }
}
