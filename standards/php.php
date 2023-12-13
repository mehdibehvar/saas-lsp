<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;

return function (ECSConfig $ecsConfig): void {
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/config.php');
};
