<?php

namespace App\Core\Notify\Utilities;


use App\Core\Notify\Strategies\Sms\KavenegarStrategy;
use App\Core\Notify\Strategies\Sms\SmsContext;
use App\Core\Notify\Strategies\Sms\SmsIrStrategy;

class SmsProviderUtility
{
    /**
     * Get the appropriate SMS context based on the provider configuration.
     *
     * @return SmsContext
     * @throws \Exception
     */
    public static function getSmsContext(): SmsContext
    {
        $provider = config('services.sms.provider');
        $strategy = match ($provider) {
            'sms.ir' => new SmsIrStrategy(),
            'kavenegar' => new KavenegarStrategy(),
            default => throw new \Exception('Strategy not found for this sms.'),
        };

        return new SmsContext($strategy);
    }
}
